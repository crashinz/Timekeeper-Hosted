<?php
if(PHP_SAPI!=='cli')exit;
$base=__DIR__.'/streakbot/';
if(file_exists($base.'config.php')||file_exists($base.'state.json'))exit("Use clean test directory only\n");
$pair=sodium_crypto_sign_keypair();
$cfg=['app'=>'111111111111111111','server'=>'222222222222222222','channel'=>'333333333333333333','public_key'=>bin2hex(sodium_crypto_sign_publickey($pair)),'live'=>true];
$proc=null;
try{
    file_put_contents($base.'config.php','<?php return '.var_export($cfg,true).';');
    if(!copy($base.'state.example.json',$base.'state.json'))throw new Exception('Missing starter state');
    $socket=stream_socket_server('tcp://127.0.0.1:0');
    $addr=stream_socket_get_name($socket,false); fclose($socket);
    $null=PHP_OS_FAMILY==='Windows'?'NUL':'/dev/null';
    $proc=proc_open([PHP_BINARY,'-d','extension=sodium','-d','extension=mbstring','-S',$addr,'-t',__DIR__.'/public_html'],[1=>['file',$null,'w'],2=>['file',$null,'w']],$pipes);
    usleep(650000);
    $post=function($type,$valid=true)use($addr,$cfg,$pair){
        $body=json_encode(['application_id'=>$cfg['app'],'guild_id'=>$cfg['server'],'channel_id'=>$cfg['channel'],'type'=>$type,'member'=>['user'=>['id'=>'me'],'permissions'=>'0'],'id'=>(string)$type,'data'=>['name'=>'streakhelp']]);
        $ts=time();
        $sig=bin2hex(sodium_crypto_sign_detached($ts.$body,sodium_crypto_sign_secretkey($pair)));
        $ch=curl_init("http://$addr/streakbot/");
        curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>2,CURLOPT_POSTFIELDS=>$body.($valid?'':' '),CURLOPT_HTTPHEADER=>["X-Signature-Ed25519: $sig","X-Signature-Timestamp: $ts",'Content-Type: application/json']]);
        $data=curl_exec($ch);
        return [curl_getinfo($ch,CURLINFO_RESPONSE_CODE),json_decode($data,true)];
    };
    if($post(1,false)[0]!==401||$post(1)!==[200,['type'=>1]]||($post(2)[1]['data']['flags']??0)!==64)throw new Exception('HTTP test failed');
    echo "Local signed HTTP PING, invalid signature rejection and private /streakhelp passed.\n";
}finally{
    if($proc){proc_terminate($proc);proc_close($proc);}
    foreach(['config.php','state.json','data.lock'] as $file)if(file_exists($base.$file))unlink($base.$file);
}
