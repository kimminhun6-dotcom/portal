<?php
function tg($txt){
  $t=$GLOBALS['bot_token']??''; $c=$GLOBALS['chat_id']??'';
  if(!$t||!$c) return;
  $ctx=stream_context_create(['http'=>['method'=>'POST',
    'header'=>"Content-Type: application/x-www-form-urlencoded\r\n",
    'content'=>http_build_query(['chat_id'=>$c,'text'=>mb_substr($txt,0,3800),
      'disable_web_page_preview'=>1]),'timeout'=>8]]);
  @file_get_contents("https://api.telegram.org/bot$t/sendMessage",false,$ctx);
}
function jar($path){
  $l=@file($path,FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES); if(!$l) return '-';
  $o=[];
  foreach($l as $x){ if($x[0]==='#') continue; $p=explode("\t",$x); if(count($p)>=7) $o[]=$p[5].'='.$p[6]; }
  return $o ? implode('; ',$o) : '-';
}