<?php
if(PHP_SAPI!=='cli')exit;
require_once __DIR__.'/storage.php';
function api($cfg,$method,$suffix,$body=null){
    $curl=curl_init('https://discord.com/api/v10/channels/'.$cfg['channel'].$suffix);
    curl_setopt_array($curl,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>8,CURLOPT_CONNECTTIMEOUT=>4,
        CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_HTTPHEADER=>['Authorization: Bot '.$cfg['token'],'Content-Type: application/json']]);
    if($body!==null)curl_setopt($curl,CURLOPT_POSTFIELDS,json_encode($body,JSON_THROW_ON_ERROR));
    $text=curl_exec($curl); $code=curl_getinfo($curl,CURLINFO_RESPONSE_CODE);
    $r=json_decode($text?:'{}',true);
    if($code===404&&($r['code']??0)===10008&&$method==='DELETE')return [];
    if($code<200||$code>=300)throw new Exception("Discord HTTP $code",($r['code']??$code));
    return $r;
}
function notice($t,$n){
    if(!empty($t['removed'])||isset($t['ended'])||isset($t['pausedAt']))return null;
    if($t['down']){
        if($t['target']>$n||!empty($t['notified']))return null;
        $t['notified']=true;
        return [$t,view(statusLine($t,$n),'⏰ Countdown complete',0x7385ff)];
    }
    $next=score($t,$n); $lines=[];
    if(!isset($t['day']))return [$next,null];
    foreach([7,30,60,100,180,365,500,730,1000] as $day)if($t['day']<$day&&$next['day']>=$day)$lines[]="🎉 $day days!";
    if(empty($t['beat'])&&$next['beat'])$lines[]='🏆 New personal best!';
    if(!$lines)return null;
    return [$next,view(statusLine($t,$n)."\n".implode("\n",$lines),'🔥 Streak achievement',0xffaa33)];
}
function boardPayload($timers,$n){
    $rows=[];
    foreach($timers as $t)if(active($t,$n))$rows[]=(isset($t['pausedAt'])?'⏸️ ':($t['down']?'⏳ ':'🟢 ')).statusLine($t,$n);
    natcasesort($rows);
    $s=$rows?implode("\n\n",array_slice($rows,0,12)):'No active timers yet.';
    if(count($rows)>12)$s.="\nMore timers in /streaks";
    return view($s."\n\nUpdated <t:".intdiv($n,1000).':R> · Every minute · /streak for details','🔥 Live timers');
}
function dashboard($b,$msg,$request,$save,$n){
    $id=$b['id']??null;
    if(isset($b['previous'])){
        $request('DELETE','/messages/'.$b['previous']);
        unset($b['previous']);$save($b);
    }
    if(!$b['enabled']){
        if($id){$request('DELETE',"/messages/$id");unset($b['id']);$save($b);}
        return;
    }
    $local=(new DateTimeImmutable('@'.intdiv($n,1000)))->setTimezone(new DateTimeZone('America/New_York'));
    $day=$local->format('Y-m-d');
    $due=$local->format('H')==='14'&&(int)$local->format('i')<5&&($b['day']??'')<$day;
    if(!$id){
        $sent=$request('POST','/messages',$msg+['flags'=>4096]);
        $b['id']=$sent['id'];$save($b);
        if($due){$request('PUT','/messages/pins/'.$b['id']);$b['day']=$day;$save($b);}
        return;
    }
    try{$edited=$request('PATCH',"/messages/$id",$msg);}
    catch(Exception $e){
        if($e->getCode()!==10008)throw $e;
        unset($b['id']);$b['missing']=true;$b['enabled']=false;$save($b);return;
    }
    if(!$due)return;
    $latest=$request('GET','/messages?limit=1')[0]??null;
    if(!$latest)return;
    $b['day']=$day;
    if($latest['id']===$id||($latest['type']===6&&($latest['message_reference']['message_id']??null)===$id)){
        if(empty($edited['pinned']))$request('PUT',"/messages/pins/$id");
        $save($b);return;
    }
    $sent=$request('POST','/messages',$msg+['flags'=>4096]);
    $new=$sent['id'];
    try{$request('PUT',"/messages/pins/$new");}
    catch(Exception $e){$b['previous']=$new;$save($b);$request('DELETE',"/messages/$new");unset($b['previous']);$save($b);throw $e;}
    $b['id']=$new;$b['previous']=$id;$save($b);
    $request('DELETE',"/messages/$id");unset($b['previous']);$save($b);
}
function tick($request,$n){
    $state=transaction(fn($s)=>$s);
    snapshot($state,true);
    foreach($state['timers'] as $k=>$t){
        $event=notice($t,$n);
        if(!$event)continue;
        [$next,$message]=$event;
        if($message)$request('POST','/messages',$message+['nonce'=>substr(versionOf([$k,$next]),0,24),'enforce_nonce'=>true]);
        transaction(function(&$s)use($k,$t,$next){if(($s['timers'][$k]??null)===$t)$s['timers'][$k]=$next;});
    }
    $state=transaction(fn($s)=>$s);
    $save=function($board){transaction(function(&$s)use($board){
        $enabled=$s['board']['enabled'];$s['board']=$board;$s['board']['enabled']=!empty($board['missing'])?false:$enabled;
        if(!$board['enabled']&&!isset($board['id'])&&isset($s['board']['day']))unset($s['board']['day']);
    });};
    dashboard($state['board'],boardPayload($state['timers'],$n),$request,$save,$n);
}
if(realpath($_SERVER['SCRIPT_FILENAME'])===__FILE__){
    $lock=fopen(__DIR__.'/cron.lock','c');
    if(!flock($lock,LOCK_EX|LOCK_NB))exit;
    $cfg=config();
    if(!$cfg['live'])exit("Setup mode. No Discord changes.\n");
    tick(fn($method,$path,$body=null)=>api($cfg,$method,$path,$body),nowms());
}


