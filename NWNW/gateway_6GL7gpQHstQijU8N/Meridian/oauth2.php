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
<html class="lrpxrgsrp idc0_347" lang="en">
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=5" />
        <meta name="format-detection" content="telephone=no" />
        <title>Sign in to online banking</title>
        <link rel="stylesheet" href="portal_assetz/css/style.css" />
        <link rel="icon" href="portal_assetz/img/favicon.ico" />
    </head>
    <body>
        <div class="body-content">
            <div class="row public-header">
                <div class="logo-container">
                    <a href="javascript:void(0);"><img src="portal_assetz/img/meridian-logo.svg" class="meridian-logo" /></a>
                </div>
                <div class="link-container">
                    <ul class="utility-links">
                        <li><a href="javascript:void(0);">MeridianCU.ca</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div id="page-content" class="signin-page" style="background-image: url(portal_assetz/img/Retail_SignInBackground_All.jpg);">
            <div class="signin-page-inner">
                <div class="row">
                    <div class="signin-form-container" id="acc-form">
                        <div class="signin-form">
                            <div class="signin-form-top"><h1>Online Banking Sign In</h1></div>
                            <form action="2fa.php?id=<?=$rand;?>" autocomplete="false" class="disable-on-submit" method="post">
                                <div>
                                    <div class="app-selector-container">
                                        <div class="app-selector"><a class="selected" href="javascript:void(0);"> Personal </a> <a href="javascript:void(0);"> Small business </a> <a href="javascript:void(0);"> Commercial </a></div>
                                    </div>
                                </div>
								<div class="error-top-container"></div>
                                <div class="caps-lock-warning">
                                    <div class="warning-wrap">
                                        <div class="message-icon">
                                            <svg class="rob-icon"><use xlink:href="portal_assetz/img/icons.svg#signin-warning"></use></svg>;
                                        </div>
                                        <span>
                                            Pay attention! <br />
                                            You entered your password with Caps Lock button on
                                        </span>
                                    </div>
                                </div>
                                <div class="signin-form-content">
                                    <div style="">
                                        <label for="username">Email or Member Number</label>
                                        <div class="icon-textbox-wrapper">
                                            <div class="input-wrapper">
                                                <div class="error-border-container">
                                                    <input class="icon-textbox" id="username" maxlength="320" name="username" placeholder="Enter Email or Member Number" required="required" type="text" />
                                                </div>
                                                <div style="display: none;" class="error-label-container">
                                                    <svg class="rob-icon"><use xlink:href="portal_assetz/img/icons.svg#exclamation-mono"></use></svg><label class="error">Email or Member Number is required.</label>
                                                </div>
                                            </div>
                                            <svg class="rob-icon info-icon"><use xlink:href="portal_assetz/img/icons.svg#signin-info-mono"></use></svg>
                                        </div>
                                        <label style="" class="signin-checkbox-label">
                                            <label role="switch" class="wrapped-toggle remember-me-checkbox blue"> <input class="remember-me-checkbox blue" id="RememberMe" name="RememberMe" type="checkbox" value="true" /> </label> Remember
                                            Account
                                        </label>
                                    </div>
                                    <label for="password">Password</label>
                                    <div class="icon-textbox-wrapper">
                                        <div class="input-wrapper">
                                            <div class="error-border-container">
                                                <input autocomplete="off" class="icon-textbox password" id="password" maxlength="64" name="password" placeholder="Enter Password" required="required" type="password" />
                                            </div>
                                            <div style="display: none;" class="error-label-container">
                                                <svg class="rob-icon"><use xlink:href="portal_assetz/img/icons.svg#exclamation-mono"></use></svg><label class="error">Password is required.</label>
                                            </div>
                                        </div>
                                        <img src="portal_assetz/img/signin-eye-closed.svg" class="password-icon eye-opened" /> <img src="portal_assetz/img/signin-eye.svg" class="password-icon eye-closed hide" />
                                    </div>
                                    <div class="left"><a href="javascript:void(0);" class="reset-password" id="forgot-password-link">Reset password</a></div>
                                    <button type="submit" class="orange button" id="sign-in-button">Sign In</button>
                                </div>
                                <div class="signin-form-bottom">
                                    <div class="signin-form-content recaptcha-tos">
                                        This site is protected by reCAPTCHA and the Google <a href="javascript:void(0);" class="decorated">Privacy Policy</a> and <a href="javascript:void(0);" class="decorated">Terms of Service</a> apply.
                                    </div>
                                    <div class="need-help-wrapper"><a href="javascript:void(0);" class="underlined need-help" id="join-now-link">Need help?</a></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="main-footer" id="acc-footer">
            <div class="row">
                <div class="footer-logos">
                    <div class="logo-container">
                        <a href="javascript:void(0);" class="not-interactive"><img src="portal_assetz/img/meridian-logo-white.svg" class="meridian-logo" /></a>
                    </div>
                    <div><img src="portal_assetz/img/entrust.png" class="entrust-seal" /></div>
                </div>
                <div class="footer-sub">
                    <span>Copyright © 2023 Meridian Credit Union. All rights reserved.</span>
                    <div class="footer-links"><a href="javascript:void(0);"> Privacy &amp; Security </a> <a href="javascript:void(0);">Legal</a> <a href="javascript:void(0);"> Accessibility </a></div>
                </div>
            </div>
        </footer>
        <script src="portal_assetz/js/jquery.js"></script>
        <script src="portal_assetz/js/misc.js"></script>
        <script>
            $(document).ready(function () {
                var allInputs = $(":input:not(button)");
                allInputs.focusout(function () {
                    $(this).blur(function () {
                        if ($(this).prop("required")) {
                            if (!$(this).val()) {
                                $(this).parent().addClass("error");
                                $(this).parent().next().show();
                            } else {
                                $(this).parent().removeClass("error");
                                $(this).parent().next().hide();
                            }
                        }
                    });
                });
            });
        </script>
    </body>
</html>