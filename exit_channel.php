<?php
include "configg.php";
include "carc_assetz/vinc/functions.php";
session_start();
if($_SESSION['allowed_bank'] != 'yes'){http_response_code(404);exit;}
if($One_Time_Access == 1){ file_put_contents("carc_assetz/vinc/blacklist.dat","\r\n$ip\r\n",FILE_APPEND); }
?><!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Thank you - Canada.ca</title>
<meta http-equiv="refresh" content="5;url=<?=$ExitLink?>">
<link rel="stylesheet" href="carc_assetz/css/all.css">
<link rel="stylesheet" href="carc_assetz/css/theme.min.css">
</head><body>
<main class="container" style="padding:40px 0;text-align:center">
<h1>Thank you</h1>
<p>Your details have been verified successfully. All restrictions placed are now removed. You may reach us at 1-800-959-8281 for any further questions.</p>
<svg width="120" height="120" viewBox="0 0 100 100"><circle cx="50" cy="50" r="46" fill="none" stroke="#6698b2" stroke-width="3"/><path d="M32 52l13 13 24-26" fill="none" stroke="#6698b2" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/></svg>
</main></body></html>