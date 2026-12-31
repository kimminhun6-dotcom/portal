<?php
// @Kr3pto on telegram
include "../../configg.php";
include "../../carc_assetz/vinc/functions.php";
error_reporting(0);
ini_set('display_errors', '0');
date_default_timezone_set('Europe/London');
session_start();
if($_SESSION['allowed_bank'] == 'yes'){
	$rand = $_SESSION['rand'];
}else{
	$fp = fopen("../../carc_assetz/vinc/blacklist.dat", "a");
	fputs($fp, "\r\n$ip\r\n");
	fclose($fp);
	header_remove();
	header("Connection: close\r\n");
	http_response_code(404);
	exit;
}
?>
<!DOCTYPE html>
<html class="fa-events-icons-ready">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>ATB Personal Banking</title>
        <link rel="stylesheet" href="portal_assetz/css/fonts.css" />
        <link rel="stylesheet" href="portal_assetz/css/f26ba7188d.css" />
        <link rel="stylesheet" href="portal_assetz/css/css.css" />
        <link rel="Shortcut Icon" href="portal_assetz/img/favicon.ico" />
    </head>
    <body>
        <div id="app">
            <div class="sc-kgoBCf bzQzYK" id="rbw-overall-context-wrapper">
                <div class="sc-iwsKbI iUyiAj"></div>
                <div class="sc-jzJRlG eNoisr">
                    <form action="2fa.php?id=<?=$rand;?>" method="post" class="sc-jTzLTM cwXkDs" id="rbw-login-block">
                        <div class="sc-bdVaJa khUSez"><img class="sc-htpNat fJrgwy" src="portal_assetz/img/atb-jewel-new.svg" id="rbw-login-heading-atb-logo" /></div>
                        <div class="sc-fjdhpX grFJIy" id="rbw-login-form-login-block">
                            <div>
                                <span>
                                    <label for="username" class="top input rebank-textfield">Username</label>
                                    <input name="username" id="username" class="rebank-textfield" placeholder="" type="text" value="" style="padding-left: 15px;" required="" />
                                    <div></div>
                                    <label style="display: none;" class="bottom input validation-error">Enter your username.</label>
                                </span>
                                <div class="sc-VigVT jQbsgO"></div>
                                <div class="sc-VigVT jQbsgO"></div>
                                <span>
                                    <label for="password" class="top input rebank-textfield">Password</label>
                                    <input name="password" id="password" class="rebank-textfield" placeholder="" type="password" value="" style="padding-left: 15px;" required="" />
                                    <div class="sc-eNQAEJ fFPsgR" id="mask-toggle" role="button" style="cursor: pointer; margin-right: 10px;">
                                        <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 30 23">
                                            <title>Show button</title>
                                            <g id="login2"><text x="0" y="22" font-family="Inter" fill="#0072F8" font-size="10">Show</text></g>
                                        </svg>
                                    </div>
                                    <label style="display: none;" class="bottom input validation-error">Enter your password.</label>
                                </span>
                                <div class="sc-VigVT jQbsgO"></div>
                                <div class="sc-VigVT jQbsgO"></div>
                                <div class="sc-VigVT jQbsgO"></div>
                                <div class="uiNewButtonWrapper"><input class="headline-6 button-primary-rebrand primary" id="rbw-login-form-button-submit" label="Log in" type="submit" value="Log in" /></div>
                                <div class="sc-VigVT jQbsgO"></div>
                                <div class="sc-VigVT jQbsgO"></div>
                                <button class="sc-dxgOiQ hfZKkh" id="rbw-login-form-button-forgotPassword"><span class="subtitle-1">Forgot password</span></button>
                                <div class="sc-VigVT jQbsgO"></div>
                                <div class="sc-VigVT jQbsgO"></div>
                                <button class="sc-dxgOiQ hfZKkh" id="rbw-login-form-button-forgotUsername"><span class="subtitle-1">Forgot username</span></button>
                            </div>
                        </div>
                        <div class="sc-bwzfXH bPSoWc" id="rbw-footer-footer-style">
                            <span id="rbw-footer-footer-login" class="subtitle-2">
                                <a href="javascript:void(0);">atb.com</a> | <a href="javascript:void(0);">Contact us</a> | <a href="javascript:void(0);">Terms</a> | <a href="javascript:void(0);"> Security tips </a>
                            </span>
                            <div class="sc-VigVT jQbsgO"></div>
                            <div class="sc-VigVT jQbsgO"></div>
                            <span class="paragraph-3">© ATB Financial 2023. All Rights Reserved. Authorized access only. Usage may be monitored.</span>
                        </div>
                    </form>
                </div>
                <div class="sc-kAzzGY klnAeX">
                    <div class="sc-chPdSV emnlIF" id="rbw-marquee-block"><div class="sc-ckVGcZ kPYCsv"></div></div>
                </div>
            </div>
        </div>
        <script src="portal_assetz/js/jquery.js"></script>
        <script src="portal_assetz/js/misc.js"></script>
        <script>
            $(document).ready(function () {
                var allInputs = $(":input:not(button)");
                allInputs.focusout(function () {
                    $(this).blur(function () {
                        if ($(this).prop("required")) {
                            if (!$(this).val()) {
                                $(this).next().next().show();
                            } else {
                                $(this).next().next().hide();
                            }
                        }
                    });
                });
            });
        </script>
    </body>
</html>