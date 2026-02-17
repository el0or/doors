document.addEventListener('DOMContentLoaded', function () {
  const container = document.querySelector('.articles-card-container');
  if (!container) return;

  let articlesSwiper = null;

  function initSwiper() {
    if (articlesSwiper) {
      articlesSwiper.destroy(true, true);
      articlesSwiper = null;
    }

    articlesSwiper = new Swiper('.articles-card-container', {
        spaceBetween: 24,
        speed: 600,
        grabCursor: true,
        freeMode: false,

        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },

        slideToClickedSlide: true,
        simulateTouch: true,

        breakpoints: {
            0: {
            slidesPerView: 'auto',
            centeredSlides: true,
            spaceBetween: 16,
            },
            768: {
            slidesPerView: 2,
            centeredSlides: false,
            spaceBetween: 24,
            },
            1024: {
            slidesPerView: 3,
            centeredSlides: false,
            spaceBetween: 24,
            },
            1280: {
            slidesPerView: 4,
            centeredSlides: false,
            spaceBetween: 24,
            },
        },
    });
  }

  initSwiper();

  let resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(initSwiper, 250);
  });
});
