const sliderServices = new Swiper('.services-slider', {
  slidesPerView: 'auto',
  spaceBetween: 20,
  loop: true,

  navigation: {
    nextEl: '.services-arrow-next',
    prevEl: '.services-arrow-prev',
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