document.addEventListener('DOMContentLoaded', function() {
    initServicesSlider();
});

function initServicesSlider() {
    // Проверяем наличие Swiper
    if (typeof Swiper === 'undefined') {
        console.error('Swiper не загружен');
        return;
    }
    
    // Находим все контейнеры слайдеров услуг
    const sliders = document.querySelectorAll('.services-cards');
    
    sliders.forEach((slider, index) => {
        const wrapper = slider.closest('.services-cards-wrapper');
        const prevButton = wrapper.querySelector('.services-arrow-prev');
        const nextButton = wrapper.querySelector('.services-arrow-next');
        
        // Инициализация только на мобильных устройствах
        let swiperInstance = null;
        
        function initSwiper() {
            if (window.innerWidth <= 768 && !swiperInstance) {
                swiperInstance = new Swiper(slider, {
                    slidesPerView: 'auto',
                    spaceBetween: 16,
                    loop: true,
                    speed: 600,
                    
                    // Автопрокрутка
                    autoplay: {
                        delay: 4000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },
                    
                    // Навигация
                    navigation: {
                        nextEl: nextButton,
                        prevEl: prevButton,
                    },
                    
                    // Свайп
                    grabCursor: true,
                    touchRatio: 1,
                    
                    // Брейкпоинты
                    breakpoints: {
                        320: {
                            spaceBetween: 12,
                        },
                        480: {
                            spaceBetween: 16,
                        },
                        640: {
                            spaceBetween: 20,
                        }
                    },
                    
                    // Доступность
                    a11y: {
                        prevSlideMessage: 'Предыдущий слайд',
                        nextSlideMessage: 'Следующий слайд',
                    },
                });
            } else if (window.innerWidth > 768 && swiperInstance) {
                swiperInstance.destroy(true, true);
                swiperInstance = null;
            }
        }
        
        // Инициализация при загрузке
        initSwiper();
        
        // Реинициализация при изменении размера окна
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                initSwiper();
            }, 250);
        });
    });
}
