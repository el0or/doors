const slider = new Swiper('.my-slider', {
  slidesPerView: 'auto',
  spaceBetween: 20,
  loop: true,

  navigation: {
    nextEl: '.slider-arrow-next',
    prevEl: '.slider-arrow-prev',
  },

  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    600: {
      slidesPerView: 'auto',
    }
  }
});