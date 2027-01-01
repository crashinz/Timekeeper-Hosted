<?php
require_once __DIR__.'/core.php';
function config(){
    $cfg=require __DIR__.'/config.php';
    foreach(['server','channel','app'] as $k)if(!preg_match('/^\d{17,20}$/D',$cfg[$k]))throw new Exception("Configure $k");
    if(!preg_match('/^[0-9a-f]{64}$/iD',$cfg['public_key']))throw new Exception('Configure public key');
    return $cfg;
}
function signatureOK($raw,$ts,$sig,$key){
    return ctype_digit($ts)&&abs(time()-(int)$ts)<=300&&strlen($sig)===128&&ctype_xdigit($sig)
        &&sodium_crypto_sign_verify_detached(hex2bin($sig),$ts.$raw,hex2bin($key));
}
function decodeFile($f){return json_decode(file_get_contents($f),true,512,JSON_THROW_ON_ERROR);}
function atomic($path,$value){
    $raw=json_encode($value,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    if(file_put_contents($path.'.tmp',$raw)!==strlen($raw)||!rename($path.'.tmp',$path))throw new Exception('Storage error');
}
function snapshot($s,$daily=false){
    $dir=__DIR__.'/backups';
    if(!is_dir($dir)&&!mkdir($dir,0700))throw new Exception('Create backup directory');
    $prefix=$dir.'/'.($daily?'daily-':'change-');
    $path=$prefix.($daily?gmdate('Y-m-d'):nowms().'-'.bin2hex(random_bytes(4))).'.json';
    if(!file_exists($path))atomic($path,['timers'=>$s['timers'],'board'=>$s['board']]);
    foreach(array_slice(array_reverse(glob($prefix.'*.json')),$daily?14:30) as $file)unlink($file);
}
function transaction($fn){
    $lock=fopen(__DIR__.'/data.lock','c');
    if(!$lock||!flock($lock,LOCK_EX))throw new Exception('Storage unavailable');
    try {
        $path=__DIR__.'/state.json';
        if(!file_exists($path))throw new Exception('Import state first');
        $s=decodeFile($path); $before=$s;
        $result=$fn($s);
        if($before['timers']!==$s['timers'])snapshot($before);
        if($before!==$s)atomic($path,$s);
        return $result;
    }finally{fclose($lock);}
}
function interaction($i,$cfg){
    if($i['application_id']!==$cfg['app'])throw new Exception('Unexpected application');
    if($i['type']===1)return ['type'=>1];
    if(!$cfg['live'])return $i['type']===4?['type'=>8,'data'=>['choices'=>[]]]:quiet('StreakBot is in setup mode.');
    $response=transaction(function(&$s)use($i,$cfg){
        $n=nowms();$id=$i['id'];
        foreach($s['seen']??[] as $k=>$until)if($until<$n)unset($s['seen'][$k]);
        if(isset($s['seen'][$id]))return quiet('Already handled.');
        $out=respond($s,$i,$cfg,$n);
        if($i['type']!==4)$s['seen'][$id]=$n+600000;
        if($i['type']===3&&preg_match('/^(yes|no):/',$i['data']['custom_id']??'')){
            $out['type']=7; unset($out['data']['flags']);
            $out['data']+=['components'=>[],'content'=>null];
        }
        return $out;
    });
    if(isset($response['calendar'])){
        $calendar=$response['calendar'];
        unset($response['calendar']);
        if(empty($i['token']))return $response;
        if($response['type']===7)$response['data']['attachments']=[];
        try{
            [$message,$bytes,$filename]=calendarUpload($response,$calendar);
            return deliverAttachment($i,$message,$bytes,$filename,'image/png',$response);
        }catch(Throwable $e){return $response;}
    }
    if(!isset($response['csv']))return $response;
    $csv=$response['csv'];unset($response['csv']);
    return deliverAttachment($i,$response,$csv,'streaks.csv','text/csv');
}
function calendarUpload($message,$calendar){
    require_once __DIR__.'/calendar.php';
    $png=calendarPng($calendar['months'],$calendar['theme'],$calendar['quarter']);
    $filename='calendar-'.($calendar['startMonth']??($calendar['year'].'-q'.($calendar['quarter']+1))).'.png';
    $embed=&$message['data']['embeds'][0];
    $embed['description']=$calendar['summary'];
    $embed['image']=['url'=>'attachment://'.$filename];
    return [$message,$png,$filename];
}
function deliverAttachment($i,$response,$bytes,$filename,$mime,$fallback=null){
    // Send the attachment only to Discord as part of the interaction response.
    $response['data']['attachments']=[['id'=>0,'filename'=>$filename]];
    $payload=['payload_json'=>json_encode($response,JSON_THROW_ON_ERROR),
        'files[0]'=>new CURLStringFile($bytes,$filename,$mime)];
    $url='https://discord.com/api/v10/interactions/'.rawurlencode($i['id']).'/'.rawurlencode($i['token']).'/callback';
    $ch=curl_init($url);
    curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POSTFIELDS=>$payload,CURLOPT_TIMEOUT_MS=>2300,CURLOPT_CONNECTTIMEOUT_MS=>1300]);
    curl_exec($ch);
    $code=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
    if($code<200||$code>=300)return $fallback??quiet('CSV delivery failed. Check Attach Files permission or try one streak.');
    http_response_code(202);
    exit;
}
