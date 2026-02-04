jQuery(function($) {
    var disableSubmit = false;

    $('input.wpcf7-submit[type="submit"]').click(function() {
        $(':input[type="submit"]').attr('value', "⌛️ Отправить");
        if (disableSubmit == true) {
            return false;
        }
        disableSubmit = true;
        return true;
    });

    $('button.wpcf7-submit').click(function() {
        $('button.wpcf7-submit').html("⌛️ Отправить");
        if (disableSubmit == true) {
            return false;
        }
        disableSubmit = true;
        return true;
    });

    document.querySelectorAll('.wpcf7').forEach(function(wpcf7Elm) {
            wpcf7Elm.addEventListener('wpcf7_before_send_mail', function() {
            $('button.wpcf7-submit').html("Отправить");
            $('.wpcf7 :input[type="submit"]').attr('value', "Отправить");
            disableSubmit = false;
        });

        wpcf7Elm.addEventListener('wpcf7invalid', function() {
            $('button.wpcf7-submit').html("Отправить");
            $('.wpcf7 :input[type="submit"]').attr('value', "Отправить");
            disableSubmit = false;
        });

        wpcf7Elm.addEventListener('wpcf7mailsent', function() {
            $('button.wpcf7-submit').html("Отправить");
            $('.wpcf7 :input[type="submit"]').attr('value', "Отправить");
            disableSubmit = false;
        });
    });
});
