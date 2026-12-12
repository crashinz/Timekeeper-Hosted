<?php
if(PHP_SAPI!=='cli')exit;

function importSnapshot($rows,$board){
    if(!is_array($rows)||!is_bool($board['enabled']??null))throw new Exception('Missing timer or dashboard data');
    $s=['timers'=>[],'board'=>$board];
    foreach($rows as [$key,$t]){
        if(!isset($t['name'])||(!isset($t['target'])&&!isset($t['ended'])&&empty($t['removed'])))throw new Exception('Invalid timer');
        $s['timers'][$key]=$t;
    }
    return $s;
}
if(realpath($_SERVER['SCRIPT_FILENAME']??'')!==__FILE__)return;
echo "StreakBot import check started.\n";
ini_set('display_errors','0');
$step='loading the PHP files';
try {
    require __DIR__.'/storage.php';
    $path=__DIR__.'/state.json';
    if(file_exists($path)){
        $step='reading existing state.json. Keep it in place';
        $s=decodeFile($path);
        if(!is_array($s['timers']??null)||!isset($s['board']['enabled']))throw new Exception();
        echo "Existing state.json readable. Timers: ".count($s['timers']).". No changes made.\n";
        exit;
    }
    $step='config.php';
    if(!is_readable(__DIR__.'/config.php'))exit("CHECK: config.php missing or unreadable.\n");
    ob_start();
    try{$cfg=require __DIR__.'/config.php';}finally{ob_end_clean();}
    if(!is_array($cfg))exit("CHECK: config.php must return a settings array.\n");
    foreach(['server','channel','app'] as $k)if(!preg_match('/^[0-9]{17,20}$/D',(string)($cfg[$k]??'')))exit("CHECK: invalid or missing $k ID.\n");
    if(!preg_match('/^[0-9a-f]{64}$/iD',$cfg['public_key']??''))exit("CHECK: invalid or missing public key.\n");
    if(($cfg['live']??null)!==false)exit("CHECK: live must be false without quotes.\n");
    foreach(['timers.json','dashboard-'.$cfg['channel'].'.json'] as $j=>$file){
        $step=$j?'dashboard JSON filename, channel ID or contents':'timers.json filename or contents';
        if(!is_readable(__DIR__.'/'.$file))throw new Exception();
        $data[$j]=decodeFile(__DIR__.'/'.$file);
    }
    $step='validating the transferred timers';
    $s=importSnapshot(...$data);
    if(!$s['timers'])exit("CHECK: no timers to import.\n");
    $step='writing state.json. Check folder permissions';
    $raw=json_encode($s,JSON_THROW_ON_ERROR);
    $f=fopen($path,'xb');
    if(!$f)throw new Exception();
    try{if(fwrite($f,$raw)!==strlen($raw)||!fflush($f))throw new Exception();}finally{fclose($f);}
    if(decodeFile($path)!==$s)throw new Exception();
    echo "Import verified. Timers: ".count($s['timers']).".\n";
}catch(ParseError $e){echo "CHECK: syntax error in ".basename($e->getFile())." line ".$e->getLine().".\n";}
catch(Throwable $e){echo "CHECK: $step.\n";}
