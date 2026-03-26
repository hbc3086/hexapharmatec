<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/head.php');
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


if($bo_table=="notice") {
  $dtitle = "공지사항";
  $title = "Product Application Examples";
  $sub = "sub03";
  $scode = "sub0301";
  $subbg = "tit_company";
}elseif($bo_table=="news") {
  $dtitle = "뉴스";
  $title = "Announcements";
  $sub = "sub04";
  $scode = "sub0401";
  $subbg = "tit_company";
} else {
  $dtitle = "MEMBER";
  $title = "MEMBER";
  $getlink = "../../mall/bbs/register.php";
  $sub = "sub04";
  $scode = "sub0501";
  $subbg = "tit_company";
}



?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../inc_html/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <title>헥사파마텍</title>
</head>
<body>
    <div class="wrap community" id="sub">
<div class="menu">
            <a href="" alt=""><img src="../../images/menu.png">Menu</a>
        </div>
        <div class="side-panel" id="side-panel">
            <div class="close-btn" id="close-btn">&times;</div>
            <a href="../../inc_html/index.html"><img src="../../images/logo.png" class="logo"></a>
            <div class="lang">
                <a href="../../inc_html/index.html" alt="" class="slct">KOR</a>
                <a href="" alt="">ENG</a>
            </div>
            <ul>
                <li>
                    <a href="../../inc_html/ceo.html">회사소개</a>
                    <ul>
                        <li>
                            <a href="../../inc_html/ceo.html">인사말</a>
                            <a href="../../inc_html/slogan.html">경영이념</a>
                            <a href="../../inc_html/history.html">연혁</a>
                            <a href="../../inc_html/management.html">주요 경영진</a>
                            <a href="../../inc_html/organization.html">조직구성</a>
                            <a href="../../inc_html/direction.html">사업장 안내</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="../../inc_html/competitive.html">API 제품정보</a>
                    <ul>
                        <li>
                            <a href="../../inc_html/competitive.html">기술경쟁력</a>
                            <a href="../../inc_html/product.html">제품소개</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="../../inc_html/api.html">R&D</a>
                    <ul>
                        <li>
                            <a href="../../inc_html/api.html">원료의약품</a>
                            <a href="../../inc_html/innovation.html">혁신신약</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="../../inc_html/recruitment.html">인재채용</a>
                </li>
                <li>
                    <a href="../../inc_html/product_inquiry.html">Contact Us</a>
                    <ul>
                        <li>
                            <a href="../../inc_html/product_inquiry.html">제품문의</a>
                            <a href="../../inc_html/other_inquiry.html">기타문의</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="../../hexa/bbs/board.php?bo_table=notice">뉴스.공지</a>
                    <ul>
                        <li>
                            <a href="../../hexa/bbs/board.php?bo_table=notice">공지사항</a>
                            <a href="../../hexa/bbs/board.php?bo_table=news">뉴스</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
<div id="header">
    <div class="area">
    <a href="../../inc_html/index.html"><img src="../../images/logo.png" class="logo"></a>
    <div class="nav">
        <ul class="gnb">
            <li><a href="../../inc_html/ceo.html">회사소개</a>
                <div class="lnb">
                    <a href="../../inc_html/ceo.html"><h3>인사말</h3></a>
                    <a href="../../inc_html/slogan.html"><h3>경영이념</h3></a>
                    <a href="../../inc_html/history.html"><h3>연혁</h3></a>
                    <a href="../../inc_html/management.html"><h3>주요 경영진</h3></a>
                    <a href="../../inc_html/organization.html"><h3>조직구성</h3></a>
                    <a href="../../inc_html/direction.html"><h3>사업장 안내</h3></a>
                </div>
            </li>
            <li><a href="../../inc_html/competitive.html">API 제품정보</a>
                <div class="lnb">
                    <a href="../../inc_html/competitive.html"><h3>기술경쟁력</h3></a>
                    <a href="../../inc_html/product.html"><h3>제품소개</h3></a>
                </div>
            </li>
            <li><a href="api.html">R&D</a>
                <div class="lnb">
                    <a href="../../inc_html/api.html"><h3>원료의약품</h3></a>
                    <a href="../../inc_html/innovation.html"><h3>혁신신약</h3></a>
                </div>
            </li>
            <li><a href="../../inc_html/recruitment.html">인재채용</a></li>
            <li><a href="../../inc_html/product_inquiry.html">Contact us</a>
                <div class="lnb">
                    <a href="../../inc_html/product_inquiry.html"><h3>제품문의</h3></a>
                    <a href="../../inc_html/other_inquiry.html"><h3>기타문의</h3></a>
                </div>
            </li>
            <li><a href="../../hexa/bbs/board.php?bo_table=notice">뉴스.공지</a>
                <div class="lnb">
                    <a href="../../hexa/bbs/board.php?bo_table=notice"><h3>공지사항</h3></a>
                    <a href="../../hexa/bbs/board.php?bo_table=news"><h3>뉴스</h3></a>
                </div>
            </li>
        </ul>
        <div class="lang">
            <a href="../../en/inc_html/index.html" alt=""><img src="/images/header_icon.png">ENG</a>
        </div>
    </div>
    </div>
</div>
        <div class="container">
            <div class="slogan">
                <h2>혁신 신약, Low Dosage APIs,<br>
                HPAPIs글로벌 전문화 기업</h2>
            </div>
            <div class="banner">
                <h1>커뮤니티</h1>
                <div class="sub_nav">
                    <ul>
                        <li <? if($bo_table=="notice"){?>class="slct"<?}?>><a href="../../hexa/bbs/board.php?bo_table=notice">공지사항</a></li>
                        <li <? if($bo_table=="news"){?>class="slct"<?}?>><a href="../../hexa/bbs/board.php?bo_table=news">뉴스</a></li>
                    </ul>
                </div>
            </div>
            <div class="section1">
                <div class="title">
                    <span><?=$dtitle?></span>
			    </div>
             <div class="content">