<?php
require "configg.php";
require "carc_assetz/vinc/session_protect.php";
require "carc_assetz/vinc/functions.php";
if($_SESSION['passed_captcha'] != 'yes'){http_response_code(404);exit;}
if($CA_lock == 1){ if(!onlyca()){http_response_code(404);exit;} }
$banks = ['ATB','CoastCapitalSavings','Meridian','Simplii','Tangerine','Vancity','BMO','TD','CIBC','ScotiaBank','RBC','Servus'];
$b = $_GET['bank'] ?? '';
if(in_array($b,$banks,true)){
  $_SESSION['bank_name']=$b; $_SESSION['allowed_bank']='yes';
  header("location:gateway_6GL7gpQHstQijU8N/$b/");
}else{ http_response_code(404); exit; }
?>