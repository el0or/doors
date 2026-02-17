(function () {
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-door-close]');
    if (!btn) return;

    e.preventDefault();

    const mw = btn.closest('.modal-window');
    if (!mw) return;

    const closeBtn = mw.querySelector('.modal-window__close');
    if (closeBtn) {
      closeBtn.click();
      return;
    }

    mw.style.display = 'none';
  });
})();
