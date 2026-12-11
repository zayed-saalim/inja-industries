<?php
header('Content-Type: application/json');
function out($c,$ok){http_response_code($c);echo json_encode(['ok'=>$ok]);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST')out(405,false);
if(!empty($_POST['website']))out(400,false);
$d=[];foreach(['name','company','phone','email','product','quantity','message'] as $k){$v=$_POST[$k]??'';if(!is_string($v)||strlen($v)>3000)out(422,false);$d[$k]=trim($v);}
if(!$d['name']||!$d['phone']||!$d['message']||($d['email']&&!filter_var($d['email'],FILTER_VALIDATE_EMAIL)))out(422,false);
$body='';foreach($d as $k=>$v)$body.="$k: $v\n";
$h="From: website@injabd.com\r\nContent-Type: text/plain; charset=UTF-8";
if($d['email'])$h.="\r\nReply-To: ".$d['email'];
$ok=mail('injaindustries@gmail.com','Wholesale inquiry from injabd.com',$body,$h);out($ok?200:500,$ok);
