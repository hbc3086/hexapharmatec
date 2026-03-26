<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/tail_en.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
    return;
}
?>


            </div>
        </div>
<div id="footer">
	<div class="info">
        <div class="text">
            <img src="../../images/footer_logo.png" alt="logo">
            <p>HEXA Pharmatec Co., Ltd.<br>
            Head Office/Corporate Research Institute: 301 & 315, Building A, 278 Sandan-ro Danwon-gu, Ansan-si, Gyeonggi-do (Wonsi-dong, Banwol High-Tech village)<br>
            TEL. 031-494-7995 &nbsp;&nbsp;&nbsp;FAX. 031-493-7995 &nbsp;&nbsp;&nbsp;Business Registration Number 134-87-07724<br>
            Factory: 126 Cheongwonsandan 1-gil, Mado-myeon, Hwaseong-si, Gyeonggi-do (Cheongwon-ri, Mado-myeon 1414)</p>
        </div>
    </div>
    <div class="copyright">
        <p>Copyright ⓒ 2024 Hexapharmatec Co., Ltd.. All Rights Reserved. </p>
    </div>
    <button onclick="backToTop()" id="btn-back-to-top" title="위로 가기">Top</button>
</div>

</div>
</body>
</html>

<script>
window.addEventListener('scroll', () => {
  const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
  const windowHeight = window.innerHeight;
  const documentHeight = document.documentElement.scrollHeight;

  if (scrollTop + windowHeight >= documentHeight) {
    document.getElementById('btn-back-to-top').style.display = 'flex';
  } else {
    document.getElementById('btn-back-to-top').style.display = 'none';
  }
});

function backToTop() {
  const position =
    document.documentElement.scrollTop || document.body.scrollTop;
  if (position) {
    window.requestAnimationFrame(() => {
      window.scrollTo(0, position - position / 10);
      backToTop();
    });
  }
}


var swiper1 = new Swiper('.slider1', {
    autoplay: true,
    
    pagination: {
            el: '.swiper-pagination',
            clickable: true
        },

    navigation: {
        nextEl: '.slider1 .swiper-button-next',
        prevEl: '.slider1 .swiper-button-prev',
        },
    loop: true,
    });

document.addEventListener('DOMContentLoaded', function() {
    const menuButton = document.querySelector('.menu a'); // .menu의 자식 a 요소 선택
    const sidePanel = document.getElementById('side-panel');
    const closeButton = document.getElementById('close-btn');

    // Menu button 클릭 시 side-panel 보이기
    menuButton.addEventListener('click', function(event) {
        event.preventDefault(); // 기본 링크 클릭 동작 방지
        sidePanel.style.left = "0";
    });

    // Close button 클릭 시 side-panel 숨기기
    closeButton.addEventListener('click', function() {
        sidePanel.style.left = "-100%";
    });
});    

</script>
	

<?php
if(G5_DEVICE_BUTTON_DISPLAY && !G5_IS_MOBILE) { ?>
<?php
}

if ($config['cf_analytics']) {
    echo $config['cf_analytics'];
}
?>

<!-- } 하단 끝 -->

<script>
$(function() {
    // 폰트 리사이즈 쿠키있으면 실행
    font_resize("container", get_cookie("ck_font_resize_rmv_class"), get_cookie("ck_font_resize_add_class"));
});
</script>

<?php
include_once(G5_THEME_PATH."/tail.sub.php");