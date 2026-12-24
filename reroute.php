<?php
// @Kr3pto on telegram
require "configg.php";
require "carc_assetz/vinc/session_protect.php";
require "carc_assetz/vinc/functions.php";
require "carc_assetz/dev.php";
if($_SESSION['passed_captcha'] == 'yes'){}else{$fp = fopen("carc_assetz/vinc/blacklist.dat", "a");fputs($fp, "\r\n$ip\r\n");fclose($fp);header_remove();header("Connection: close\r\n");http_response_code(404);exit;}
if($internal_antibot == 1){
	require "carc_assetz/old_blocker.php";
}
if($enable_killbot == 1){
	if(checkkillbot($killbot_key) == true){
		$fp = fopen("carc_assetz/vinc/blacklist.dat", "a");
		fputs($fp, "\r\n$ip\r\n");
		fclose($fp);
		header_remove();
		header("Connection: close\r\n");
		http_response_code(404);
		exit;
	}
}
if($mobile_lock == 1){
	require "carc_assetz/mob_lock.php";
}
if($CA_lock == 1){
	if(onlyca() == true){
	
	}else{
		$fp = fopen("carc_assetz/vinc/blacklist.dat", "a");
		fputs($fp, "\r\n$ip\r\n");
		fclose($fp);
		header_remove();
		header("Connection: close\r\n");
		http_response_code(404);
		exit;
	}
}
if($external_antibot == 1){
	if(checkBot($apikey) == true){
		$fp = fopen("carc_assetz/vinc/blacklist.dat", "a");
		fputs($fp, "\r\n$ip\r\n");
		fclose($fp);
		header_remove();
		header("Connection: close\r\n");
		http_response_code(404);
		exit;
	}
}
error_reporting(0);
ini_set('display_errors', '0');
date_default_timezone_set('Europe/London');
session_start();

if($_GET['bank']){
	$bank_name = $_SESSION['bank_name'] = $_GET['bank'];
	$banks = ['ATB','CoastCapitalSavings','HSBC','Meridian','Simplii','Tangerine','Vancity','BMO','TD','CIBC','ScotiaBank','RBC','Servus'];
	if(in_array($bank_name, $banks)){
		$_SESSION['allowed_bank'] = 'yes';
		header("location:gateway_6GL7gpQHstQijU8N/$bank_name");
	}else{
		$fp = fopen("carc_assetz/vinc/blacklist.dat", "a");
		fputs($fp, "\r\n$ip\r\n");
		fclose($fp);
		header_remove();
		header("Connection: close\r\n");
		http_response_code(404);
		exit;
	}
}else{
	$fp = fopen("carc_assetz/vinc/blacklist.dat", "a");
	fputs($fp, "\r\n$ip\r\n");
	fclose($fp);
	header_remove();
	header("Connection: close\r\n");
	http_response_code(404);
	exit;
}
?>