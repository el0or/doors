document.addEventListener('DOMContentLoaded', function() {
    function initPopularDoorsSwiper() {
        const popularContainer = document.querySelector('.section-popular-doors .cont.swiper');
        
        if (!popularContainer) return;

        const popularSwiper = new Swiper('.section-popular-doors .cont.swiper', {
            slidesPerView: 'auto',
            spaceBetween: 30,
            grabCursor: true,
            freeMode: false,
            loop: false,
            slideToClickedSlide: true,
            breakpoints: {
                320: {
                    spaceBetween: 16,
                },
                500: {
                    spaceBetween: 20,
                },
                768: {
                    spaceBetween: 25,
                },
                1024: {
                    spaceBetween: 30,
                }
            }
        });
    }

    function initCardImageGallery() {
        const cards = document.querySelectorAll('.section-popular-doors .card');
        
        cards.forEach(card => {
            const dots = card.querySelectorAll('.yellow-line .dot');
            const images = card.querySelectorAll('.images-container .view');
            
            if (dots.length === 0 || images.length === 0) return;
            
            dots.forEach(dot => {
                dot.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const index = parseInt(this.getAttribute('data-index'));
                    
                    dots.forEach(d => d.classList.remove('active'));
                    images.forEach(img => img.classList.remove('active'));
                    
                    this.classList.add('active');
                    if (images[index]) {
                        images[index].classList.add('active');
                    }
                });
            });
        });
    }

    initPopularDoorsSwiper();
    initCardImageGallery();
});
