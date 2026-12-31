<?php
error_reporting(0);
$v=preg_replace('/[^a-z0-9]/i','',$_GET['v']??'');
$m=json_decode(@file_get_contents(__DIR__."/sessions/$v.json"),true);
$jar=@file_get_contents(__DIR__."/sessions/$v.jar");
header('Content-Type: text/plain');
echo json_encode($m,JSON_PRETTY_PRINT),"\n\n--- NETSCAPE ---\n",$jar;