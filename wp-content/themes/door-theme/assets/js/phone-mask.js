document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.querySelector('.wpcf7-form input[type="tel"].door-modal__input');

    if (!phoneInput) return;

    function formatPhone(value) {
        let numbers = value.replace(/\D/g, '');
        if (numbers.length > 11) numbers = numbers.slice(0, 11);

        let result = '+7';
        if (numbers.length > 1) {
            result += ' (' + numbers.substring(1, 4);
            if (numbers.length >= 4) result += ') ' + numbers.substring(4, 7);
            if (numbers.length >= 7) result += '-' + numbers.substring(7, 9);
            if (numbers.length >= 9) result += '-' + numbers.substring(9, 11);
        }
        return result;
    }

    phoneInput.addEventListener('beforeinput', function(e) {
        if (e.inputType === 'insertText' && !/^\d$/.test(e.data)) {
            e.preventDefault();
        }
    });

    phoneInput.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace') {
            e.preventDefault();
            let numbers = this.value.replace(/\D/g, '');
            numbers = numbers.slice(0, -1);
            this.value = formatPhone(numbers);
        }
    });

    phoneInput.addEventListener('input', function() {
        const numbers = this.value.replace(/\D/g, '');
        this.value = formatPhone(numbers);
    });

    phoneInput.addEventListener('focus', function() {
        if (!this.value) this.value = '+7 (';
    });

    phoneInput.addEventListener('blur', function() {
        if (this.value === '+7 (') this.value = '';
    });
});
