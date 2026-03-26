<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/head_en.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    define('G5_IS_COMMUNITY_PAGE', true);
    include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
    return;
}
include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');


if($bo_table=="en_notice") {
  $dtitle = "Announcements";
  $title = "Product Application Examples"; 
}elseif($bo_table=="en_news") {
  $dtitle = "news";
  $title = "Announcements";
} else {
  $dtitle = "MEMBER";
  $title = "MEMBER";
  $getlink = "../../mall/bbs/register.php";
}



?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../en/inc_html/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <title>HEXA Pharmatec</title>
</head>
<body>
    <div class="wrap community" id="sub">
<div class="menu">
            <a href="" alt=""><img src="../../images/menu.png">Menu</a>
        </div>
        <div class="side-panel" id="side-panel">
            <div class="close-btn" id="close-btn">&times;</div>
            <a href="../../en/inc_html/index.html"><img src="../../images/logo.png" class="logo"></a>
            <div class="lang">
                <a href="../../en/inc_html/index.html" alt="" class="slct">KOR</a>
                <a href="" alt="">ENG</a>
            </div>
            <ul>
                <li>
                    <a href="../../en/inc_html/ceo.html">Company Introductio</a>
                    <ul>
                        <li>
                            <a href="../../en/inc_html/ceo.html">Greetings</a>
                            <a href="../../en/inc_html/slogan.html">Management Philosophy</a>
                            <a href="../../en/inc_html/history.html">Company History</a>
                            <a href="../../en/inc_html/management.html">Key Management</a>
                            <a href="../../en/inc_html/organization.html">Organizational Structure</a>
                            <a href="../../en/inc_html/direction.html">Business Locations</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="../../en/inc_html/competitive.html">API Product Information</a>
                    <ul>
                        <li>
                            <a href="../../en/inc_html/competitive.html">Technological Competitiveness</a>
                            <a href="../../en/inc_html/product.html">Product Introduction</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="../../en/inc_html/api.html">R&D</a>
                    <ul>
                        <li>
                            <a href="../../en/inc_html/api.html">API</a>
                            <a href="../../en/inc_html/innovation.html">Innovative New Drugs</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="../../en/inc_html/recruitment.html">Recruitment of Talent</a>
                </li>
                <li>
                    <a href="../../en/inc_html/product_inquiry.html">Contact Us</a>
                    <ul>
                        <li>
                            <a href="../../en/inc_html/product_inquiry.html">Product Inquiries</a>
                            <a href="../../en/inc_html/other_inquiry.html">Other Inquiries</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="../../hexa/bbs/board.php?bo_table=en_notice">News & Announcements</a>
                    <ul>
                        <li>
                            <a href="../../hexa/bbs/board.php?bo_table=en_notice">Announcements</a>
                            <a href="../../hexa/bbs/board.php?bo_table=en_news">News</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
<div id="header">
    <div class="area">
    <a href="../../en/inc_html/index.html"><img src="../../images/logo.png" class="logo"></a>
    <div class="nav">
        <ul class="gnb">
            <li><a href="../../en/inc_html/ceo.html">Company Introduction</a>
                <div class="lnb">
                    <a href="../../en/inc_html/ceo.html"><h3>Greetings</h3></a>
                    <a href="../../en/inc_html/slogan.html"><h3>Management Philosophy</h3></a>
                    <a href="../../en/inc_html/history.html"><h3>Company History</h3></a>
                    <a href="../../en/inc_html/management.html"><h3>Key Management</h3></a>
                    <a href="../../en/inc_html/organization.html"><h3>Organizational Structure</h3></a>
                    <a href="../../en/inc_html/direction.html"><h3>Business Locations</h3></a>
                </div>
            </li>
            <li><a href="../../en/inc_html/competitive.html">API Product Information</a>
                <div class="lnb">
                    <a href="../../en/inc_html/competitive.html"><h3>Technological Competitiveness</h3></a>
                    <a href="../../en/inc_html/product.html"><h3>Product Introduction</h3></a>
                </div>
            </li>
            <li><a href="api.html">R&D</a>
                <div class="lnb">
                    <a href="../../en/inc_html/api.html"><h3>API</h3></a>
                    <a href="../../en/inc_html/innovation.html"><h3>Innovative New Drugs</h3></a>
                </div>
            </li>
            <li><a href="../../en/inc_html/recruitment.html">Recruitment</a></li>
            <li><a href="../../en/inc_html/product_inquiry.html">Contact us</a>
                <div class="lnb">
                    <a href="../../en/inc_html/product_inquiry.html"><h3>Product Inquiries</h3></a>
                    <a href="../../en/inc_html/other_inquiry.html"><h3>Other Inquiries</h3></a>
                </div>
            </li>
            <li><a href="../../hexa/bbs/board.php?bo_table=en_notice">News & Announcements</a>
                <div class="lnb">
                    <a href="../../hexa/bbs/board.php?bo_table=en_notice"><h3>Announcements</h3></a>
                    <a href="../../hexa/bbs/board.php?bo_table=en_news"><h3>News</h3></a>
                </div>
            </li>
        </ul>
        <div class="lang">
            <a href="../../en/inc_html/index.html" alt=""><img src="../../images/header_icon.png">ENG</a>
        </div>
    </div>
    </div>
</div>
        <div class="container">
            <div class="slogan">
                <h2>Innovative New Drugs, Low Dosage APIs,<br>
                Specialized company in HPAPIs</h2>
            </div>
            <div class="banner">
                <h1>News & Announcements</h1>
                <div class="sub_nav">
                    <ul>
                        <li <? if($bo_table=="en_notice"){?>class="slct"<?}?>><a href="../../hexa/bbs/board.php?bo_table=en_notice">Announcements</a></li>
                        <li <? if($bo_table=="en_news"){?>class="slct"<?}?>><a href="../../hexa/bbs/board.php?bo_table=en_news">News</a></li>
                    </ul>
                </div>
            </div>
            <div class="section1">
                <div class="title">
                    <span><?=$dtitle?></span>
			    </div>
             <div class="content">