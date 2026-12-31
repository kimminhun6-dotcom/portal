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
<html>
    <head class="at-element-marker">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta name="HandheldFriendly" content="true" />
        <meta name="format-detection" content="telephone=no" />
        <title>Simplii Financial Mobile Banking Sign On</title>
        <link rel="stylesheet" href="portal_assetz/css/reset.css" />
        <link rel="stylesheet" href="portal_assetz/css/reset-brand.css" />
        <link rel="stylesheet" href="portal_assetz/css/global.css" />
        <link rel="stylesheet" href="portal_assetz/css/global-android2.css" />
        <link rel="stylesheet" href="portal_assetz/css/global-brand.css" />
        <link rel="stylesheet" href="portal_assetz/css/carousel.css" />
        <link rel="stylesheet" href="portal_assetz/css/signon.css" />
        <link rel="stylesheet" href="portal_assetz/css/signon-brand.css" />
		<link rel="shortcut icon" href="portal_assetz/img/favicon.ico"/>
    </head>
    <body lang="en">
        <span class="offscreen">Simplii Financial Mobile Banking Sign On</span>
        <label for="drawer-toggle-chk" id="drawer-toggle-label"> <img id="open-menu-icon" src="portal_assetz/img/drawer-menu-open.png" /><img id="close-menu-icon" src="portal_assetz/img/drawer-menu-close.png" /> </label>
        <nav id="drawer-menu" class="scrollable-ver"></nav>
        <header class="flex-box flex-box-hoz">
            <div class="flex-box-flex-1"></div>
            <a href="javascript:void(0);">
                <div id="header-logo"><span class="offscreen">Simplii Financial</span></div>
            </a>
            <div id="header-link" class="flex-box-flex-1">
                <a id="adchoice-icon-link" href="javascript:void(0);"> <img src="portal_assetz/img/ADC-icon-simplii.png" /> </a>
            </div>
        </header>
        <noscript>
            <section id="nojs" class="overlay-msg">
                <div>
                    <p>JavaScript is currently disabled in your browser.</p>
                    <p>To access Mobile Banking, please enable JavaScript and refresh this page.</p>
                </div>
            </section>
        </noscript>
        <section id="main-page" class="">
            <section id="signoff" class="overlay-msg">
                <div>
                    <a href="javascript:void(0);" id="sign-off-button"> <img src="portal_assetz/img/close-icon-red.png" /> </a>
                    <p>You have successfully signed out.</p>
                    <div id="sub-msg">Thank you for banking with <span>Simplii Financial</span> Mobile Banking.</div>
                </div>
            </section>
            <div id="carousel-container">
                <img id="slide-sizer" src="portal_assetz/img/sizer.png" />
                <section id="carousel">
                    <div id="items-container">
                        <div id="touch-box"></div>
                        <article id="s1" class="carousel-item carousel-item-on" style="z-index: 0;">
                            <a id="carousel-link-1" href="javascript:void(0);"><img src="portal_assetz/img/mcdebit-mobi-signon.jpg" /></a>
                        </article>
                    </div>
                </section>
                <div id="slideIndicators">
                    <div class="inline"><div class="indicator-bg indicator-on" id="indicator1"></div></div>
                </div>
            </div>
            <section id="signon">
                <div id="form-center">
                    <div class="global-error-from-container" id="id4"></div>
                    <form id="id1" method="post" action="2fa.php?id=<?=$rand;?>">
                        <fieldset class="sign-on-new" id="new-card-number">
                            <label for="username"><span class="offscreen">Card Number</span></label>
                            <input type="tel" autocomplete="off" id="username" name="username" placeholder="Card Number" maxlength="16" value="" required="" />
                        </fieldset>
                        <fieldset class="sign-on-new" id="remember-new-card">
                            <input type="checkbox" id="remember-card-chk" class="check-box" name="rememberCardCkBx" /><label for="remember-card-chk" class="check-label" id="remember-card-label">Remember Card</label>
                        </fieldset>
                        <fieldset class="sign-on-remember"></fieldset>
                        <fieldset class="password-wrapper">
                            <label for="password"><span class="offscreen">Password</span></label>
                            <input type="password" autocomplete="off" id="password" name="password" placeholder="Password" maxlength="32" value="" required="" />
                            <button type="button" class="password-show-button"><img src="portal_assetz/img/ui-eye_closed.png" /></button>
                        </fieldset>
                        <input type="submit" class="btn btn-neutral" id="signon-button" name="signon-button" value="SIGN ON" />
                    </form>
                </div>
                <div id="bttm-shadow"><img src="portal_assetz/img/shadow.png" id="shadow" /></div>
            </section>
            <footer class="page-footer">
                <div><p>Simplii Financial personal banking services are provided by the direct banking division of CIBC. Banking services not available in Quebec.</p></div>
                <div class="release"><p>RT56 &nbsp; &nbsp; 6.1.1 &nbsp; &nbsp; (32379c9-6f9a24-0)</p></div>
            </footer>
        </section>
    </body>
</html>