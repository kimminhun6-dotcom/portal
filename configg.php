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
$CA_lock = 0;

$telegram_delivery = 1;
$bot_token = '';
$chat_id = '';

$enable_captcha = 1;
$site_key = '6Ld8M1UuAAAAAB2gaHyh0KA-5GXyXJFvIXxmY3Bg';
$secret_key = '6Ld8M1UuAAAAAOdCorsrVD4USjxUX2cDCnKVL7zP';
?>