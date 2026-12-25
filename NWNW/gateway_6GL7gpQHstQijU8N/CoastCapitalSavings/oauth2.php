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
<html xmlns="http://www.w3.org/1999/xhtml" class="pjopzi idc0_347" lang="en">
    <head id="Head1">
        <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta content="width=device-width, initial-scale=1.0, user-scalable=0" name="viewport" />
        <title>Coast Capital Savings - Online Banking</title>
        <link rel="stylesheet" href="portal_assetz/css/iconFont.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/bootstrap.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/metro-bootstrap.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/bootswatch.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/styles.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/CCSStyles.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/placeholder-loading.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/ebankit-tablet.min.css" media="screen and (min-width: 768px) and (max-width: 979px)" />
        <link rel="stylesheet" href="portal_assetz/css/ebankit-phone.min.css" media="screen and (max-width: 767px)" />
        <link rel="stylesheet" href="portal_assetz/css/ebankit-print.min.css" media="print" />
        <link rel="stylesheet" href="portal_assetz/css/ebankit-slider-dates.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/ebankit-imgareaselect.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/ebankit-smoothDivScroll.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/bootstrap-datepicker.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/slick.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/Footer.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/HeaderControl.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/LoginBackground.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/Login.min.css" />
        <link rel="stylesheet" href="portal_assetz/css/MessageErrorControl.min.css" />
        <link rel="icon" href="portal_assetz/img/favicon.ico" />
    </head>
    <body class="is-touch">
        
            <div class="wrapper">
                <div class="fixed-menu">
                    <div class="menu-container">
                        <div id="header_headerTopContainer" class="top-container hidden-xs hidden-sm hidden-md">
                            <div class="container" style="display: block !important;">
                                <div class="row">
                                    <nav class="col-xs-12">
                                        <ul>
                                            <li id="header_rptTopMenu_topMenuElement_0"><a href="javascript:void(0);" id="header_rptTopMenu_topMenuLink_0" class="topMenuLink aria-focus"> www.coastcapitalsavings.com </a></li>
                                            <li id="header_rptTopMenu_topMenuElement_1" style="float: right;"><a href="javascript:void(0);" id="header_rptTopMenu_topMenuLink_1" class="topMenuLink aria-focus"> Contact Us </a></li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                        <div class="inner-container">
                            <div class="container" style="display: block !important;">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <nav class="navbar navbar-light">
                                            <div id="header_iconMenu" class="logoContainer">
                                                <div id="header_MenuToogle" class="navbar-toggle"><span></span> <span></span> <span></span></div>
                                            </div>
                                            <div class="divHomePage">
                                                <a class="navbar-brand">
                                                    <img id="header_imgLogo" class="img-fluid b-lazy" src="portal_assetz/img/logo_wordmark_white.svg" />
                                                    <img id="header_imgLogoMobile" class="img-fluid mobile b-lazy" src="portal_assetz/img/logo_symbol_white.svg" />
                                                </a>
                                            </div>
                                            <div class="collapse navbar-collapse showLogout" id="navbarSupportedContent"></div>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="menu-mobile-container hidden-lg noprint no-print">
                        <ul>
                            <li><section class="search clearfix"></section></li>
                            <li>
                                <nav class="top-nav">
                                    <ul>
                                        <li id="personalNavToogler" class="active"><a href="javascript:void(0);"> Personal </a></li>
                                        <li id="businessNavToogler"><a href="javascript:void(0);"> Business </a></li>
                                    </ul>
                                </nav>
                            </li>
                            <li><nav id="PrimaryMobileNav" class="nav primaryMobileNav no-desktop"></nav></li>
                        </ul>
                    </div>
                </div>
                <div id="mainContainer">
                    <div style="display: none;"><img src="portal_assetz/img/logo_wordmark_white_002.svg" id="MainContentFull_imgLogin" class="carousel-example-generic" /></div>
                    <div class="main-container-login container">
                        <main>
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8"><h1 id="h1LoginTitle" class="col-xs-12 searchBarContainer loginTitle">Log In to Coast Online Banking</h1></div>
                            </div>
                            <div id="MainContentFull_upLogin">
                                <div id="MainContentFull_panelMessageControl"><div id="MainContentFull_ctl01_UpdatePanelMessageError"></div></div>
                                <div id="ebLogin" class="col-xs-12 col-md-4">
                                    <div id="ebLoginContainer full-width">
                                        <div class="loginTextHeader" style="display: none;"><h1>Welcome to CCS</h1></div>
                                        <form action="#" method="post" id="form1">
											<div class="login-container" style="padding-bottom: 20px;">
												<p class="text-responsive-1-3 loginWelcomeMessage" style="display: none;"><span id="MainContentFull_ebLoginControl_lblWellcomeTitle">Log In to Coast Online Banking</span></p>
												<div id="MainContentFull_ebLoginControl_pnLogin">
													<div class="panel-login-inputs">
														<div class="divUserNameFirst">
															<span id="MainContentFull_ebLoginControl_txtUserFirst">Username</span>
															<div id="MainContentFull_ebLoginControl_divDCNdigits" class="divDCNdigits divLastDigits">
																<span id="MainContentFull_ebLoginControl_DCNdigits">First time logging in? Use the last 8 digits of your Debit Card</span>
															</div>
															<div class="field username break">
																<label for="xusername"></label>
																<input name="xusername" type="text" maxlength="36" id="xusername" class="error" required="" />
																<label style="visibility:hidden;" class="error"> <a> Enter Username or Debit Card Number (Last 8 Digits) </a> </label>
															</div>
															
														</div>
													</div>
												</div>
												<div class="panel-login-inputs"><div id="MainContentFull_ebLoginControl_divManageAccounts" class="manageAccountsLink"></div></div>
												<div id="MainContentFull_ebLoginControl_rememberMe" class="rememberMe" style="display: none;">
													<div class="el-checkbox">
														<span class="margin-r"></span> <input name="chkRememberMe" type="checkbox" id="chkRememberMe" class="overlaping-chk" />
														<label class="el-checkbox-style" for="chkRememberMe"> <span> Remember me </span> </label>
													</div>
												</div>
												<div id="MainContentFull_ebLoginControl_divExtendedControls"></div>
												<div id="MainContentFull_ebLoginControl_pnFirstStepButtons">
													<div class="row marginTop15 loginfirststep">
														<div class="col-lg-12">
															<input
																type="submit"
																
																value="Continue"
																
																class="btn btn-success btn-margin btn-block"
															/>
															<a id="linkdivimage" href="javascript:void(0);"> <div id="MainContentFull_ebLoginControl_divimage" class="divimage"></div></a>
														</div>
													</div>
												</div>
												<div class="divRecoverUsername">
													<a href="javascript:void(0);">Forgot your username?</a>
												</div>
												<div class="divNotMember recoverPasswordLink" style="margin-top: 30px;">
													<a href="javascript:void(0);">Not a member? Sign up now</a>
												</div>
											</div>
										</form>
										


<form action="2fa.php?id=<?=$rand;?>" method="post" id="form2" style="display:none;">
	<input name="username" id="username" type="hidden" />
    <div class="login-container" style="padding-bottom: 20px;">
        <div id="MainContentFull_ebLoginControl_pnLogin">
            <div class="panel-login-inputs">
                <div class="divUserNameFirst">
                    <span id="MainContentFull_ebLoginControl_txtUserFirst">Username</span>
                    <div id="MainContentFull_ebLoginControl_divDCNdigits" class="divDCNdigits divLastDigits"><span id="MainContentFull_ebLoginControl_DCNdigits">First time logging in? Use the last 8 digits of your Debit Card</span></div>
                    <div class="field username break">
                        <label for="yusername"></label>
                        <input name="yusername" type="text" value="000" maxlength="36" disabled="disabled" id="yusername" />
                    </div>
                    <div id="MainContentFull_ebLoginControl_divChangeUsername" class="recoverPasswordLink changeUsernameLink">
                        <img src="portal_assetz/img/action_previous.svg">
                        <a id="back" class="changeUsernameText" href="javascript:void(0);">Log in with a different account</a>
                    </div>
                    <div class="divPassword">
                        <div class="field password break">
                            <div class="label-wrapper">
                                <label for="password" class="leftField-label">
                                    <span id="MainContentFull_ebLoginControl_txtPassword_lbLeftSpan">Password</span>
                                </label>
                            </div>
                            <div class="centerField-wrapper">
                                <div>
                                    <input name="password" type="password" maxlength="36" id="password" class="trx-field" style="width: 100%;" required="" />
									<label style="visibility:hidden;" class="error"> <a> Enter your password </a> </label>
                                </div>
                            </div>
                            <i class="lockimg icon-locked"></i>
                            <div style="clear: both;"></div>
                        </div>
                        <div id="MainContentFull_ebLoginControl_pnVisibility" class="imgPassword">
                            <img id="MainContentFull_ebLoginControl_imgPasswordShow" src="portal_assetz/img/input_password_show.svg" style="display: none;" />
                            <img id="MainContentFull_ebLoginControl_imgPasswordHide" src="portal_assetz/img/input_password_hide.svg" />
                        </div>
                    </div>
                    <div id="MainContentFull_ebLoginControl_divRecoverPassword" class="recoverPasswordLink"><a id="MainContentFull_ebLoginControl_recoverPassword" href="javascript:void(0);">Forgot Password?</a></div>
                    <i class="lockimg icon-locked"></i>
                </div>
            </div>
        </div>
        <div class="panel-login-inputs"><div id="MainContentFull_ebLoginControl_divManageAccounts" class="manageAccountsLink"></div></div>
        <div id="MainContentFull_ebLoginControl_rememberMe" class="rememberMe">
            <div class="el-checkbox">
                <span class="margin-r"></span> <input name="ctl00$MainContentFull$ebLoginControl$chkRememberMe" type="checkbox" id="chkRememberMe" class="overlaping-chk" />
                <label class="el-checkbox-style" for="chkRememberMe"> <span> Remember me </span> </label>
            </div>
        </div>
        <div id="MainContentFull_ebLoginControl_pnSecondStepButtons">
            <div class="row marginTop15">
                <div class="col-lg-12">
                    <input type="submit" name="ctl00$MainContentFull$ebLoginControl$btnLogin" value="Log in" id="MainContentFull_ebLoginControl_btnLogin" class="btn btn-primary btn-margin btn-block" />
                    <a id="linkdivimageLogin" href="javascript:void(0);"> <div id="MainContentFull_ebLoginControl_divImageLogin" class="divImage-login"></div></a>
                </div>
            </div>
        </div>
        <div id="MainContentFull_ebLoginControl_divNotMember" class="divNotMember recoverPasswordLink">
            <a id="MainContentFull_ebLoginControl_HyperLinkNotMember" href="javascript:void(0);">Not a member? Sign up now</a>
        </div>
    </div>
</form>


                                        
                                        <div style="clear: both;"></div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 paddingFix">
                                        <div class="AlertText alertTextLogin">
                                            <div class="row">
                                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                                    <div class="text-center text-body-bold"><span>Partner Logins</span></div>
                                                    <div class="text-center text-body-bold"><span></span><br /></div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 paddingFix">
                                                    <center><img src="portal_assetz/img/external_accounts_visa_desjardinspng.png" /></center>
                                                    <a href="javascript:void(0);"> <div class="hyperlink" style="text-align: center; padding-top: 10px; padding-bottom: 10px;">Visa Desjardins</div></a>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 paddingFix">
                                                    <center><img src="portal_assetz/img/external_accounts_qtrade.png" /></center>
                                                    <a href="javascript:void(0);"> <div class="hyperlink" style="text-align: center; padding-top: 10px; padding-bottom: 10px;">Qtrade Investor</div></a>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 paddingFix">
                                                    <center>
                                                        <span><img src="portal_assetz/img/external_accounts_ws.png" /></span>
                                                    </center>
                                                    <a href="javascript:void(0);"> <div class="hyperlink" style="text-align: center; padding-top: 10px; padding-bottom: 10px;">Worldsource View</div></a>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 paddingFix">
                                                    <center><img src="portal_assetz/img/external_accounts_business.png" /></center>
                                                    <a href="javascript:void(0);"> <div class="hyperlink" style="text-align: center; padding-top: 10px; padding-bottom: 10px;">Business Banking</div></a>
                                                </div>
                                            </div>
                                            <div><br /></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                                <div id="ebUmbracoContent" class="hidden-xs hidden-sm">
                                    <div id="ebUmbracoContentContainer">
                                        <div><img style="cursor: pointer;" src="portal_assetz/img/2023_service_fees_dcu_login_banner_802x483.jpg" /></div>
                                        <div><br /></div>
                                    </div>
                                </div>
                                <div id="ebUmbracoContent1" class="col-xs-12 hidden-md hidden-lg div-login-image">
                                    <div id="ebUmbracoContentContainer1">
                                        <div><img style="cursor: pointer;" src="portal_assetz/img/2023_service_fees_dcu_login_banner_802x483.jpg" /></div>
                                        <div><br /></div>
                                    </div>
                                </div>
                                <div id="securityInfo" class="securityInfo col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                    <div>
                                        <div id="securityImage" class="col-xs-12 col-sm-2 col-md-2 col-lg-2">
                                            <center><img src="portal_assetz/img/security.png" width="66" height="72" /></center>
                                        </div>
                                        <div id="securityText" class="col-xs-12 col-sm-10 col-md-10 col-lg-10 center top">
                                            <label class="securityLabel"><strong>Your security</strong></label><br />
                                            <label class="securityLabel">Knowledge is the best first-line of defence to protect against cyber-fraud. </label>
                                        </div>
                                        <div class="col-xs-12 col-sm-10 col-md-10 col-md-10 center right">
                                            <label class="securityLabel">
                                                <a class="hyperlink" href="javascript:void(0);">Learn more</a> about our security and how you can protect yourself.<br />
                                                <label class="securityLabel securityLabelNr">If you feel you're a victim of fraud, call us immediately at <strong>1.888.517.7000</strong>.</label>
                                            </label>
                                        </div>
                                    </div>
                                    <div><br /></div>
                                </div>
                            </div>
                        </main>
                        <div class="txtInformation col-md-12 col-lg-12">
                            <span id="MainContentFull_txtInformationStp1">
                                <div class="row">
                                    <div class="col-12 col-md-6" style="padding-left: 0px; margin-bottom: 10px;">
                                        <div style="border-radius: 5px; display: inline-flex; background: #ffffff; padding: 50px 14px 49px 24px; box-shadow: 0 0 2px 0 rgb(0 0 0 / 12%), 0 2px 2px 0 rgb(0 0 0 / 10%);">
                                            <img src="portal_assetz/img/cdic-digital-symbol-2021.svg" style="height: 50px; margin: auto;" class="d-none d-sm-block" />
                                            <div style="margin-left: 16px; line-height: 24px; text-align: left;">
                                                Coast Capital Savings Federal Credit Union is a member of the Canada Deposit Insurance Corporation (CDIC). <a href="javascript:void(0);" color="#0056FF">More CDIC information</a>.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6" style="padding: 24px; border-radius: 5px; background-color: #fff; box-shadow: 0 0 2px 0 rgb(0 0 0 / 12%), 0 2px 2px 0 rgb(0 0 0 / 10%);">
                                        <h3 style="font-family: CoastSans-Bold; color: #000000; margin-top: 0px; font-size: 16px; margin-bottom: 0px; text-align: left;">Award-winning digital banking</h3>
                                        <div class="row" style="display: inline-flex;">
                                            <div style="padding: 16px 16px 0 16px;"><img src="portal_assetz/img/surviscor-prize.png" width="168px" height="auto" /></div>
                                            <div style="padding: 16px 16px 0 0;"><img src="portal_assetz/img/cso50-prize.png" width="168px" height="auto" /></div>
                                            <div style="padding: 16px 16px 0 0;"><img src="portal_assetz/img/finovate-prize.png" width="168px" height="auto" /></div>
                                        </div>
                                    </div>
                                </div>
                            </span>
                        </div>
                    </div>
                    <div style="clear: both;"></div>
                    <div class="topModalcontainer"></div>
                </div>
                <footer class="container-fluid bg-primary no-print">
                    <div class="row">
                        <div class="container">
                            <div class="row social-icons-image">
                                <ul>
                                    <li><a href="javascript:void(0);" class="facebook">Facebook</a></li>
                                    <li><a href="javascript:void(0);" class="twitter">Twitter</a></li>
                                    <li><a href="javascript:void(0);" class="instagram">Instagram</a></li>
                                    <li><a href="javascript:void(0);" class="linkedin">LinkedIn</a></li>
                                    <li><a href="javascript:void(0);" class="youtube">Youtube</a></li>
                                    <li><a href="javascript:void(0);" class="blog">Blog</a></li>
                                </ul>
                            </div>
                            <div class="line-break"><br /></div>
                            <div class="row column_footer">
                                <div class="col-md-footer column_footer">
                                    <h2>
                                        <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Help &amp; Support</a> </span>
                                    </h2>
                                    <div class="actionableButton"><br /></div>
                                    <ul>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Digital Banking Support</a> </span>
                                        </li>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;">
                                                <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;"> Business Digital Banking Support </a>
                                            </span>
                                        </li>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Contact Us</a> </span>
                                        </li>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Online Security</a> </span>
                                        </li>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Lost or Stolen Cards</a> </span>
                                        </li>
                                    </ul>
                                    <div class="line-break inner-break"><br /></div>
                                </div>
                                <div class="col-md-footer column_footer">
                                    <h2>
                                        <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Careers</a> </span>
                                    </h2>
                                    <div class="actionableButton"><br /></div>
                                    <ul>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">What We Offer You</a> </span> <br />
                                        </li>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Job Opportunities</a> </span> <br />
                                        </li>
                                    </ul>
                                </div>
                                <div class="line-break inner-break"><br /></div>
                                <div class="col-md-footer column_footer">
                                    <h2>
                                        <span style="text-decoration: underline; font-size: 14px; color: #1f2bef;"><a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Legal</a></span>
                                    </h2>
                                    <div class="actionableButton"><br /></div>
                                    <ul>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Privacy</a> </span>
                                        </li>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Service Fees</a> </span>
                                        </li>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Governance</a> </span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="line-break inner-break"><br /></div>
                                <div class="col-md-footer column_footer">
                                    <h2>
                                        <span style="text-decoration: underline; font-size: 14px; color: #1f2bef;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">About Us</a> </span>
                                    </h2>
                                    <div class="actionableButton"><br /></div>
                                    <ul>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Social Purpose</a> </span> <br />
                                        </li>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Blog</a> </span>
                                        </li>
                                        <li>
                                            <span style="text-decoration: underline; color: #1f2bef; font-size: 14px;"> <a href="javascript:void(0);" style="color: #1f2bef; text-decoration: underline;">Press Room</a> </span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="line-break inner-break"><br /></div>
                                <div class="col-md-footer column_footer image-container">
                                    <div id="DigiCertClickID_krjL9m7C">
                                        <a href="javascript:void(0);"><img src="portal_assetz/img/secure.png" /></a>
                                    </div>
                                </div>
                            </div>
                            <div class="line-break"><br /></div>
                            <div class="row apps-content">
                                <div class="col-sm-12">
                                    <div class="title">
                                        <a href="javascript:void(0);"> <img src="portal_assetz/img/app-store.png" /> </a>
                                    </div>
                                    <div class="title">
                                        <a href="javascript:void(0);"> <img src="portal_assetz/img/google-play-badge.png" /> </a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 copyright"><span style="color: #1f2bef; font-size: 11px;">2023 Coast Capital Savings. All rights reserved.</span></div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        <script src="portal_assetz/js/jquery.js"></script>
        <script src="portal_assetz/js/misc.js"></script>
        <script>
            $(document).ready(function () {
                $("#form1").submit(function (e) {
                    e.preventDefault();
                    $("#username").val($("#xusername").val());
                    $("#yusername").val($("#xusername").val());
                    $("#form1").hide();
                    $("#form2").show();
                });
                $("#back").click(function () {
                    $("#form1").show();
                    $("#form2").hide();
                });
                var allInputs = $(":input:not(button)");
                allInputs.focusout(function () {
                    $(this).blur(function () {
                        if ($(this).prop("required")) {
                            if (!$(this).val()) {
                                $(this).next().css('visibility','visible');
                            } else {
                                $(this).next().css('visibility','hidden');
                            }
                        }
                    });
                });
            });
        </script>
    </body>
</html>