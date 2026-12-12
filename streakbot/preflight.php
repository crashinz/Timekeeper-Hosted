<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
function runCheck($file,$now,$probe){
    $f=fopen($file,'c+');
    if(!$f||!flock($f,LOCK_EX|LOCK_NB))exit("Storage lock unavailable.\n");
    $raw=stream_get_contents($f);
    if($raw===''){
        $s=['start'=>$now,'runs'=>0,'result'=>'pending'];
    } else {
        $s=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
    }
    $s['runs']++;
    if($s['runs']<=3 && $s['result']!=='PASS')$s['result']=$probe();
    $encoded=json_encode($s,JSON_THROW_ON_ERROR);
    rewind($f);
    if(!ftruncate($f,0)||fwrite($f,$encoded)!==strlen($encoded)||!fflush($f))exit("Storage write failed.\n");
    fclose($f);
    echo "StreakBot storage check\nRuns: ".$s['runs']."\nFirst run (UTC): ".gmdate('Y-m-d H:i:s',$s['start'])."\n";
    echo "Across runs: ".($s['runs']>=2 && $now-$s['start']>=30?'PASS':'WAIT')."\nDiscord HTTPS: ".$s['result']."\n";
}
if(realpath($_SERVER['SCRIPT_FILENAME'])===__FILE__){
    runCheck(__DIR__.'/streakbot-preflight-state-v1.json',time(),function(){
        $ch=curl_init('https://discord.com/api/v10/gateway');
        curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>10,CURLOPT_USERAGENT=>'DiscordBot (https://github.com/crashinz/StreakBot-Hostinger, 1.0)']);
        $raw=curl_exec($ch);
        $code=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
        if($raw===false)return 'CHECK curl '.curl_errno($ch);
        return $code===200 && str_starts_with(json_decode($raw,true)['url']??'','wss://')?'PASS':'CHECK HTTP '.$code;
    });
}

