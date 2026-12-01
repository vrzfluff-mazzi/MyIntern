<?php
session_start(); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
$dir=__DIR__.'/data';$file=$dir.'/store.json';if(!is_dir($dir))mkdir($dir,0755,true);if(!file_exists($file))file_put_contents($file,'{"entries":[],"profile":{}}',LOCK_EX);
function out($x,$c=200){http_response_code($c);echo json_encode($x,JSON_UNESCAPED_UNICODE);exit;}
$db=json_decode(file_get_contents($file),true);if(!is_array($db))$db=['entries'=>[],'profile'=>[]];$db+=['entries'=>[],'profile'=>[]];
if($_SERVER['REQUEST_METHOD']==='GET')out($db);
if($_SERVER['REQUEST_METHOD']!=='POST')out(['error'=>'Method not allowed'],405);
$p=json_decode(file_get_contents('php://input'),true);if(!is_array($p))out(['error'=>'Invalid request'],400);
if(($p['action']??'')==='saveEntry'){$e=$p['entry']??[];if(empty($e['date'])||empty($e['tasks']))out(['error'=>'Date and accomplishments are required'],422);$e['id']=$e['id']??bin2hex(random_bytes(8));$found=false;foreach($db['entries'] as $i=>$old)if(($old['id']??'')===$e['id']){$db['entries'][$i]=$e;$found=true;break;}if(!$found)$db['entries'][]=$e;usort($db['entries'],fn($a,$b)=>strcmp($b['date']??'',$a['date']??''));}
elseif(($p['action']??'')==='deleteEntry'){$id=$p['id']??'';$db['entries']=array_values(array_filter($db['entries'],fn($e)=>($e['id']??'')!==$id));}
elseif(($p['action']??'')==='saveProfile')$db['profile']=$p['profile']??[];
else out(['error'=>'Unknown action'],400);
if(file_put_contents($file,json_encode($db,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),LOCK_EX)===false)out(['error'=>'Unable to write data/store.json. Check folder permissions.'],500);out($db);
?>