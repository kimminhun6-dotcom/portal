<?php
include 'configg.php';
if(!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){header('location:index.php');exit;}
if(isset($_POST['response'])){
  $r=$_POST['response'];
  $ctx=stream_context_create(['http'=>['header'=>"Content-type: application/x-www-form-urlencoded\r\n",'method'=>'POST','content'=>http_build_query(['secret'=>$secret_key,'response'=>$r])]]);
  $k=json_decode(@file_get_contents('https://www.google.com/recaptcha/api/siteverify',false,$ctx),true);
  header('Content-type: application/json');
  if(!empty($k['success'])){session_start();$_SESSION['passed_captcha']='yes';echo json_encode(['success'=>'true','redirect'=>'index.php']);}
  else{echo json_encode(['success'=>'false','redirect'=>'index.php']);}
}
?>