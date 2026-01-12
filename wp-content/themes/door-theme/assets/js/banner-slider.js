document.addEventListener('DOMContentLoaded', () => {
    const slider = document.querySelector('.js-banner-slider');
    const dotsContainer = document.querySelector('.js-banner-dots');

    if (!slider || !dotsContainer) return;

    const slides = Array.from(slider.children);
    const dots = Array.from(dotsContainer.children);
    const slideCount = slides.length;
    let index = 0;
    let timer = null;
    const interval = 5000;

    function goToSlide(i) {
        index = (i + slideCount) % slideCount;
        slider.style.transform = `translateX(-${index * 100}%)`;

        dots.forEach(dot => dot.classList.remove('is-active'));
        dots[index].classList.add('is-active');
    }

    function startAuto() {
        stopAuto();
        timer = setInterval(() => {
        goToSlide(index + 1);
        }, interval);
    }

    function stopAuto() {
        if (timer) clearInterval(timer);
    }

    dots.forEach(dot => {
        dot.addEventListener('click', () => {
        const target = parseInt(dot.dataset.slide, 10);
        goToSlide(target);
        startAuto();
        });
    });

    // Старт
    goToSlide(0);
    startAuto();
});
