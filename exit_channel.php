<?php
// @Kr3pto on telegram
include "configg.php";
include "carc_assetz/vinc/functions.php";
error_reporting(0);
ini_set('display_errors', '0');
date_default_timezone_set('Europe/London');
session_start();
if($_SESSION['allowed_bank'] == 'yes'){
	if($One_Time_Access==1){
		$fp = fopen("carc_assetz/vinc/blacklist.dat", "a");
		fputs($fp, "\r\n$ip\r\n");
		fclose($fp);
	}
}else{
	$fp = fopen("carc_assetz/vinc/blacklist.dat", "a");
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
    <head>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta charset="utf-8" />
        <meta content="width=device-width,initial-scale=1" name="viewport" />
        <title>My Account - Canada.ca</title>
		<meta http-equiv="refresh" content="5;url=<?=$ExitLink;?>" />
        <link rel="stylesheet" href="carc_assetz/css/all.css" />
        <link rel="stylesheet" href="carc_assetz/css/theme.min.css" />
        <link rel="icon" href="carc_assetz/img/favicon.ico" />
    </head>
    <body>
        <div class="newpar new section"></div>
        <div class="par iparys_inherited">
            <div class="global-header">
                <header>
                    <div id="wb-bnr" class="container">
                        <div class="row">
                            <div class="brand col-xs-9 col-sm-5 col-md-4" style="margin-top: 11px;">
                                <a href="javascript:void(0);">
                                    <img src="carc_assetz/img/sig-blk-en.svg" /> <span class="wb-inv"> / <span>Gouvernement du Canada </span> </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <hr />
                </header>
            </div>
        </div>
        <main class="container">
            <div class="mwstitle section"><h1 id="wb-cont" dir="ltr">Thank you</h1></div>
            <div class="mwscolumns section">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mwsbodytext text parbase section"><p>Your details have been verified successfully. All restrictions placed are now removed. Thank you for the cooperation. You may reach us at 1-800-959-8281 for any further questions. </p></div>
                        <div class="mwsgeneric-base-html parbase section">
                            <br />
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                style="margin: auto; background: #fff; display: block;"
                                width="200px"
                                height="200px"
                                viewBox="0 0 100 100"
                                preserveAspectRatio="xMidYMid"
                            >
                                <g transform="rotate(0 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2">
                                        <animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.9166666666666666s" repeatCount="indefinite"></animate>
                                    </rect>
                                </g>
                                <g transform="rotate(30 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2">
                                        <animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.8333333333333334s" repeatCount="indefinite"></animate>
                                    </rect>
                                </g>
                                <g transform="rotate(60 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2"><animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.75s" repeatCount="indefinite"></animate></rect>
                                </g>
                                <g transform="rotate(90 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2">
                                        <animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.6666666666666666s" repeatCount="indefinite"></animate>
                                    </rect>
                                </g>
                                <g transform="rotate(120 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2">
                                        <animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.5833333333333334s" repeatCount="indefinite"></animate>
                                    </rect>
                                </g>
                                <g transform="rotate(150 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2"><animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.5s" repeatCount="indefinite"></animate></rect>
                                </g>
                                <g transform="rotate(180 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2">
                                        <animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.4166666666666667s" repeatCount="indefinite"></animate>
                                    </rect>
                                </g>
                                <g transform="rotate(210 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2">
                                        <animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.3333333333333333s" repeatCount="indefinite"></animate>
                                    </rect>
                                </g>
                                <g transform="rotate(240 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2"><animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.25s" repeatCount="indefinite"></animate></rect>
                                </g>
                                <g transform="rotate(270 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2">
                                        <animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.16666666666666666s" repeatCount="indefinite"></animate>
                                    </rect>
                                </g>
                                <g transform="rotate(300 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2">
                                        <animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="-0.08333333333333333s" repeatCount="indefinite"></animate>
                                    </rect>
                                </g>
                                <g transform="rotate(330 50 50)">
                                    <rect x="47" y="24" rx="3" ry="6" width="6" height="12" fill="#6698b2"><animate attributeName="opacity" values="1;0" keyTimes="0;1" dur="1s" begin="0s" repeatCount="indefinite"></animate></rect>
                                </g>
                            </svg>
                            <br />
                            <br />
                            <br />
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <div class="newpar new section"></div>
        <div class="par iparys_inherited"></div>
        <div class="newpar new section"></div>
        <div class="par iparys_inherited">
            <div class="global-footer">
                <footer id="wb-info">
                    <h2 class="wb-inv">About this site</h2>
                    <div class="gc-contextual">
                        <div class="container">
                            <nav>
                                <h3>Canada Revenue Agency (CRA)</h3>
                                <ul class="list-col-xs-1 list-col-sm-2 list-col-md-3">
                                    <li><a href="javascript:void(0);">Contact the CRA </a></li>
                                    <li><a href="javascript:void(0);">About the CRA </a></li>
                                    <li><a href="javascript:void(0);">Compliance and enforcement </a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="gc-sub-footer">
                        <div class="container d-flex align-items-center">
                            <nav>
                                <h3 class="wb-inv">Government of Canada Corporate</h3>
                                <ul>
                                    <li><a href="javascript:void(0);">Social media </a></li>
                                    <li><a href="javascript:void(0);">Mobile applications </a></li>
                                    <li><a href="javascript:void(0);">About Canada.ca </a></li>
                                    <li><a href="javascript:void(0);">Terms and conditions </a></li>
                                    <li><a href="javascript:void(0);">Privacy </a></li>
                                </ul>
                            </nav>
                            <div class="wtrmrk align-self-end"><img src="carc_assetz/img/wmms-blk.svg" /></div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </body>
</html>