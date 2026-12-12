<?php
if(PHP_SAPI!=='cli')exit;
require __DIR__.'/storage.php';
$cfg=config();
if($cfg['live'])exit("Disable live mode before export.\n");
$s=transaction(fn($s)=>$s);
$dir=__DIR__.'/desktop-export/';
if(!is_dir($dir))mkdir($dir,0700);
$rows=[];
foreach($s['timers'] as $k=>$t)$rows[]=[(string)$k,$t];
atomic($dir.'timers.json',$rows);
atomic($dir.'dashboard-'.$cfg['channel'].'.json',$s['board']);
echo "Desktop export ready.\n";
