<?php
error_reporting(0);
// @Kr3pto on telegram

$to = "email@email.com"; // your results email here

$saveonhost = 0; // save a copy of results on host // 1 for enable and 0 for disable

$ExitLink = "https://www.canada.ca/en/revenue-agency.html";


// some blockers

$One_Time_Access = 0; //1 for enable and 0 for disable

$internal_antibot = 0;

$enable_killbot = 0; // this one uses killbot.org blocker // 1 to enable and 0 to disable
$killbot_key = ''; // external blocker api key u get from here after u topup your balance https://killbot.org/developer [ required if killbot.org is enabled ]

$external_antibot = 0; // this one uses antibot.pw blocker // 1 to enable and 0 to disable
$apikey = ''; // external blocker api key u get from here after u topup your balance https://antibot.pw/dashboard/developers [ required if antibot.pw is enabled ]

$mobile_lock = 0; // 1 to enable and 0 to disable
$CA_lock = 1;  //1 for enable and 0 for disable

$telegram_delivery = 1; //1 for enable and 0 for disable
$bot_token = '8794042693:AAH6jR4CjWHH2vVvy2s_5FdRAF20hcKGQFc'; // 1123123123:xxxxxxxxxxxxxxxxxxxxxxxxxxx
$chat_id = '7507967722'; // ur chat id from @getmyid_bot

//recaptcha v2 settings
$enable_captcha = 1; // 1 for enable and 0 for disable
$site_key = '6Lc8rNktAAAAAB7qYcFKbDIOIeVxRvZvGFBXhclI';
$secret_key = '6Lc8rNktAAAAAPHplvkcPwThvBLswvfoY8TeRI6p';

?>