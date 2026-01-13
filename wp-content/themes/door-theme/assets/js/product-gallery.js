document.addEventListener('DOMContentLoaded', function () {
  const galleries = document.querySelectorAll('.product-gallery-container');

  galleries.forEach((gallery) => {
    // --- Элементы ---
    const slides = Array.from(gallery.querySelectorAll('.slide'));
    const thumbs = Array.from(gallery.querySelectorAll('.thumbnail'));
    const thumbTrack = gallery.querySelector('.thumbnails-track');
    const thumbContainer = gallery.querySelector('.thumbnails-wrapper');

    // Кнопки на главной картинке (убираем)
    const mainPrevBtn = gallery.querySelector('.gallery-nav.prev');
    const mainNextBtn = gallery.querySelector('.gallery-nav.next');

    // Кнопки у миниатюр (оставляем и используем)
    const thumbPrevBtn = gallery.querySelector('.thumbnail-nav.prev');
    const thumbNextBtn = gallery.querySelector('.thumbnail-nav.next');

    let currentIndex = 0;

    // положение ленты миниатюр (px)
    let thumbTranslate = 0;

    // ---------- Helpers ----------
    const clamp = (v, min, max) => Math.min(max, Math.max(min, v));

    function getThumbLimits() {
      if (!thumbTrack || !thumbContainer) return { min: 0, max: 0 };
      const max = 0;
      const min = Math.min(0, thumbContainer.clientWidth - thumbTrack.scrollWidth);
      return { min, max };
    }

    function updateThumbTrackTransform() {
      if (!thumbTrack) return;
      thumbTrack.style.transform = `translateX(${thumbTranslate}px)`;
    }

    function checkThumbOverflow() {
      if (!thumbTrack || !thumbContainer) return;
      if (thumbTrack.scrollWidth > thumbContainer.clientWidth) {
        thumbTrack.style.justifyContent = 'flex-start';
      } else {
        thumbTrack.style.justifyContent = 'center';
      }
    }

    function ensureThumbVisible(index) {
      if (!thumbTrack || !thumbContainer || !thumbs[index]) return;

      const { min, max } = getThumbLimits();

      const cRect = thumbContainer.getBoundingClientRect();
      const tRect = thumbs[index].getBoundingClientRect();

      // если ушло вправо — двигаем влево
      if (tRect.right > cRect.right) {
        const shift = Math.ceil(tRect.right - cRect.right) + 10;
        thumbTranslate = clamp(thumbTranslate - shift, min, max);
        updateThumbTrackTransform();
      }

      // если ушло влево — двигаем вправо
      if (tRect.left < cRect.left) {
        const shift = Math.ceil(cRect.left - tRect.left) + 10;
        thumbTranslate = clamp(thumbTranslate + shift, min, max);
        updateThumbTrackTransform();
      }
    }

    // ---------- Главный слайдер ----------
    function goToSlide(index) {
      if (!slides.length) return;

      slides.forEach((s) => s.classList.remove('active'));
      thumbs.forEach((t) => t.classList.remove('active'));

      if (index < 0) index = slides.length - 1;
      if (index >= slides.length) index = 0;

      currentIndex = index;

      slides[currentIndex].classList.add('active');
      if (thumbs[currentIndex]) thumbs[currentIndex].classList.add('active');

      ensureThumbVisible(currentIndex);
    }

    function nextSlide() {
      goToSlide(currentIndex + 1);
    }

    function prevSlide() {
      goToSlide(currentIndex - 1);
    }

    // ---------- Убираем кнопки на главной картинке ----------
    if (mainPrevBtn) {
      mainPrevBtn.style.display = 'none';
      // на всякий случай отключим клики
      mainPrevBtn.disabled = true;
      mainPrevBtn.setAttribute('aria-hidden', 'true');
    }
    if (mainNextBtn) {
      mainNextBtn.style.display = 'none';
      mainNextBtn.disabled = true;
      mainNextBtn.setAttribute('aria-hidden', 'true');
    }

    // ---------- Клик по миниатюре ----------
    thumbs.forEach((thumb, index) => {
      const img = thumb.querySelector('img');
      if (img) img.style.cursor = 'pointer';

      thumb.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        goToSlide(index);
      });
    });

    // ---------- Кнопки у миниатюр: и слайд, и лента ----------
    function moveThumbTrack(direction) {
      if (!thumbTrack || !thumbContainer || thumbs.length === 0) return;

      const { min, max } = getThumbLimits();
      if (min === 0 && max === 0) return; // всё влезает, ленту двигать не надо

      // шаг (px) берём по расстоянию между соседними миниатюрами (width + gap в px)
      let oneStep = thumbs[0].offsetWidth;
      if (thumbs.length > 1) {
        const r0 = thumbs[0].getBoundingClientRect();
        const r1 = thumbs[1].getBoundingClientRect();
        const d = Math.round(r1.left - r0.left);
        if (d > 0) oneStep = d;
      }

      const step = oneStep * 3; // листаем по 3 (можно поменять на 1)

      if (direction === 'next') thumbTranslate -= step;
      else thumbTranslate += step;

      thumbTranslate = clamp(thumbTranslate, min, max);
      updateThumbTrackTransform();
    }

    if (thumbPrevBtn) {
      thumbPrevBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        prevSlide();              // переключили главное фото
        moveThumbTrack('prev');   // и подвинули ленту
      });
    }

    if (thumbNextBtn) {
      thumbNextBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        nextSlide();
        moveThumbTrack('next');
      });
    }

    // ---------- Лайтбокс ----------
    const lightboxOverlay = document.createElement('div');
    lightboxOverlay.className = 'lightbox-overlay';
    lightboxOverlay.innerHTML = `
      <button class="lightbox-close" aria-label="Закрыть">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 6L6 18M6 6l12 12"></path>
        </svg>
      </button>
      <button class="lightbox-nav lightbox-prev" aria-label="Назад">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M15 18l-6-6 6-6"></path>
        </svg>
      </button>
      <button class="lightbox-nav lightbox-next" aria-label="Вперед">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 18l6-6-6-6"></path>
        </svg>
      </button>
      <img class="lightbox-image" src="" alt="Full view">
    `;
    document.body.appendChild(lightboxOverlay);

    const lbImage = lightboxOverlay.querySelector('.lightbox-image');
    const lbPrev = lightboxOverlay.querySelector('.lightbox-prev');
    const lbNext = lightboxOverlay.querySelector('.lightbox-next');
    const lbClose = lightboxOverlay.querySelector('.lightbox-close');

    let lightboxIndex = 0;

    function updateLightboxImage() {
      const img = slides[lightboxIndex]?.querySelector('img');
      if (!img) return;
      lbImage.src = img.getAttribute('src');
      lbImage.alt = img.getAttribute('alt') || 'Изображение товара';
    }

    function openLightbox(index) {
      lightboxIndex = index;
      updateLightboxImage();
      lightboxOverlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      lightboxOverlay.classList.remove('active');
      document.body.style.overflow = '';
    }

    slides.forEach((slide, index) => {
      const img = slide.querySelector('img');
      if (!img) return;
      img.style.cursor = 'zoom-in';
      img.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        openLightbox(index);
      });
    });

    lbPrev.addEventListener('click', (e) => {
      e.stopPropagation();
      lightboxIndex = (lightboxIndex - 1 + slides.length) % slides.length;
      updateLightboxImage();
      goToSlide(lightboxIndex);
    });

    lbNext.addEventListener('click', (e) => {
      e.stopPropagation();
      lightboxIndex = (lightboxIndex + 1) % slides.length;
      updateLightboxImage();
      goToSlide(lightboxIndex);
    });

    lbClose.addEventListener('click', (e) => {
      e.stopPropagation();
      closeLightbox();
    });

    lightboxOverlay.addEventListener('click', (e) => {
      if (e.target === lightboxOverlay) closeLightbox();
    });

    document.addEventListener('keydown', (e) => {
      if (!lightboxOverlay.classList.contains('active')) return;

      if (e.key === 'Escape') closeLightbox();

      if (e.key === 'ArrowLeft') {
        lightboxIndex = (lightboxIndex - 1 + slides.length) % slides.length;
        updateLightboxImage();
        goToSlide(lightboxIndex);
      }

      if (e.key === 'ArrowRight') {
        lightboxIndex = (lightboxIndex + 1) % slides.length;
        updateLightboxImage();
        goToSlide(lightboxIndex);
      }
    });

    // ---------- Старт ----------
    function init() {
      // стартовое активное
      if (slides.length > 0) {
        slides[0].classList.add('active');
        if (thumbs[0]) thumbs[0].classList.add('active');
      }

      checkThumbOverflow();
      thumbTranslate = 0;
      updateThumbTrackTransform();
      ensureThumbVisible(0);
    }

    init();

    window.addEventListener('load', () => {
      checkThumbOverflow();
      thumbTranslate = 0;
      updateThumbTrackTransform();
      ensureThumbVisible(currentIndex);
    });

    window.addEventListener('resize', () => {
      checkThumbOverflow();
      thumbTranslate = 0;
      updateThumbTrackTransform();
      ensureThumbVisible(currentIndex);
    });
  });
});
