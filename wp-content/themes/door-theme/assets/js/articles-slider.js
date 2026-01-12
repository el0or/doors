document.addEventListener('DOMContentLoaded', function() {
    function initArticlesSwiper() {
        const articlesContainer = document.querySelector('.articles-card-container');
        
        if (!articlesContainer) return;

        let articlesSwiper = null;

        function checkMobile() {
            return window.innerWidth <= 768;
        }

        function initSwiper() {
            if (checkMobile() && !articlesSwiper) {
                articlesSwiper = new Swiper('.articles-card-container', {
                    slidesPerView: 'auto',
                    spaceBetween: parseInt(getComputedStyle(document.documentElement).fontSize) * 1.25,
                    grabCursor: true,
                    freeMode: true,
                    mousewheel: {
                        forceToAxis: true,
                    },
                    breakpoints: {
                        320: {
                            spaceBetween: 16,
                        },
                        480: {
                            spaceBetween: 20,
                        },
                        768: {
                            spaceBetween: 24,
                        }
                    }
                });
            } else if (!checkMobile() && articlesSwiper) {
                articlesSwiper.destroy(true, true);
                articlesSwiper = null;
            }
        }

        initSwiper();

        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                initSwiper();
            }, 250);
        });
    }

    initArticlesSwiper();
});
