document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.door-page__tab');
    const panels = document.querySelectorAll('.door-page__tab-panel');

    if (tabs.length === 0 || panels.length === 0) {
        return;
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const targetTab = this.getAttribute('data-tab');

            tabs.forEach(function (t) {
                t.classList.remove('door-page__tab--active');
            });

            panels.forEach(function (panel) {
                panel.classList.remove('door-page__tab-panel--active');
            });

            this.classList.add('door-page__tab--active');

            const targetPanel = document.querySelector(
                '.door-page__tab-panel[data-panel="' + targetTab + '"]'
            );
            if (targetPanel) {
                targetPanel.classList.add('door-page__tab-panel--active');
            }
        });
    });
});
