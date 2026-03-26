<div id="footer">
    <div class="info">
        <div class="text">
            <img src="/images/footer_logo.png" alt="로고">
            <p>(주)헥사파마텍<br>
            본사/기업부설연구소 경기도 안산시 단원구 산단로 278 에이동 301.315호 ( 원시동, 반월하이테크빌리지 )<br>
            TEL. 031-494-7995 &nbsp;&nbsp;&nbsp;팩스. 031-493-7995 &nbsp;&nbsp;&nbsp;사업자등록번호 134-87-07724<br>
            공장 경기도 화성시 마도면 청원산단 1길 126 (마도면 청원리 1414)</p>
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