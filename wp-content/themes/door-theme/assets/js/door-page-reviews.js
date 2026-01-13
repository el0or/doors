document.addEventListener('DOMContentLoaded', () => {
    const sliderEl = document.querySelector('.doctorProfileReviewsSwiper');

    if (!sliderEl) {
        return;
    }

    new Swiper('.doctorProfileReviewsSwiper', {
        slidesPerView: 1,
        spaceBetween: 16,
        loop: true,
        observer: true,
        observeParents: true,
        navigation: {
            nextEl: '.door-page-reviews-button-next',
            prevEl: '.door-page-reviews-button-prev',
        },
        breakpoints: {
            769: {
                slidesPerView: 2,
                spaceBetween: 24,
            },
        },
    });
});

