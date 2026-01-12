const burgerToggle = document.getElementById('burger-toggle');
burgerToggle.addEventListener('change', function() {
    document.body.classList.toggle('menu-open', this.checked);
});
