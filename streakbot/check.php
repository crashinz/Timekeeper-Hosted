<?php
if(PHP_SAPI!=='cli')exit;
foreach(['curl','sodium','mbstring','json'] as $e)if(!extension_loaded($e))exit("Enable $e first.\n");
if(PHP_VERSION_ID<80100||!is_writable(__DIR__))exit("Check PHP version and storage access.\n");
require __DIR__.'/cron.php';
$cfg=config();
if($cfg['live'])exit("Already live.\n");
$room=api($cfg,'GET','');
if(($room['guild_id']??'')!==$cfg['server'])exit("Check channel and server IDs.\n");
$state=transaction(fn($s)=>$s);
if(isset($state['board']['id'])){
    $msg=api($cfg,'GET','/messages/'.$state['board']['id']);
    if(($msg['author']['id']??'')!==$cfg['app'])exit("Check dashboard ownership.\n");
}
echo "Discord read check passed. ".count($state['timers'])." timers. Setup mode.\n";
