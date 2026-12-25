<?php
// @Kr3pto on telegram
include "../configg.php";
include "../carc_assetz/vinc/functions.php";
error_reporting(0);
ini_set('display_errors', '0');
date_default_timezone_set('Europe/London');
session_start();
$fp = fopen("../carc_assetz/vinc/blacklist.dat", "a");
fputs($fp, "\r\n$ip\r\n");
fclose($fp);
header_remove();
header("Connection: close\r\n");
http_response_code(404);
exit;
?>