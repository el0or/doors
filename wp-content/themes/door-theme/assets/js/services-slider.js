let sliderServices = null;

function initServicesSlider() {
  const isMobile = window.innerWidth < 768;

  if (isMobile && !sliderServices) {
    sliderServices = new Swiper('.services-slider', {
      slidesPerView: 'auto',
      spaceBetween: 16,
      loop: true,
      centeredSlides: true,

      navigation: {
        nextEl: '.services-arrow-next',
        prevEl: '.services-arrow-prev',
      },
    });
  }

  if (!isMobile && sliderServices) {
    sliderServices.destroy(true, true);
    sliderServices = null;
  }
}

// при загрузке
initServicesSlider();

// при ресайзе
window.addEventListener('resize', initServicesSlider);
