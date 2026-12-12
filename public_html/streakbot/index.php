<?php
ini_set('display_errors','0');
header('Content-Type: application/json');
header('Cache-Control: no-store');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
try{
    require dirname(__DIR__,2).'/streakbot/storage.php';
    $cfg=config();
    $body=file_get_contents('php://input');
    if(!signatureOK($body,$_SERVER['HTTP_X_SIGNATURE_TIMESTAMP']??'',$_SERVER['HTTP_X_SIGNATURE_ED25519']??'',$cfg['public_key'])){
        http_response_code(401);exit;
    }
    echo json_encode(interaction(json_decode($body,true,512,JSON_THROW_ON_ERROR),$cfg),JSON_THROW_ON_ERROR);
}catch(Throwable $e){http_response_code(500);error_log('StreakBot request failed at line '.$e->getLine());}
