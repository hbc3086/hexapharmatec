var mySwiper = new Swiper('.swiper', {
    slidesPerView: 1, // 한 번에 표시할 슬라이드 수
    spaceBetween: 0, // 슬라이드 사이의 간격 (픽셀 단위)
    autoplay: true,
    
    pagination: {
            el: '.swiper-pagination', // 페이지네이션 요소 선택자
            clickable: true // 페이지네이션을 클릭할 수 있도록 활성화
        },

    navigation: {
        nextEl: '.swiper .swiper-button-next',
        prevEl: '.swiper .swiper-button-prev',
        },
    loop: true, // 무한 루프 활성화
    });

    // 이전 버튼 클릭 시 페이지네이션 이동
    document.querySelector('.swiper-button-prev').addEventListener('click', function () {
    mySwiper.slidePrev(); // 이전 슬라이드로 이동
    });

    // 다음 버튼 클릭 시 페이지네이션 이동
    document.querySelector('.swiper-button-next').addEventListener('click', function () {
        mySwiper.slideNext(); // 다음 슬라이드로 이동
    });