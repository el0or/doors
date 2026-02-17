<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('modal_block', function($atts, $content = null) {
    $atts = shortcode_atts([
        'img' => '/wp-content/themes/door-theme/assets/images/doors-img/door-modal.png',
    ], $atts, 'modal_block');

    $content = do_shortcode($content);
    $content = preg_replace('/\s*<br\s*\/?>\s*/i', '', (string)$content);
    $content = trim($content);

    ob_start(); ?>
    <div class="door-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="door-modal-title">
        <div class="door-modal">
            <button type="button" class="door-modal__close" data-door-close aria-label="Close">✕</button>

            <div class="door-modal__inner">
                <div class="door-modal__media">
                    <img class="door-modal__img" src="<?php echo esc_url($atts['img']); ?>" alt="">
                </div>

                <div class="door-modal__content">
                    <?php echo $content; ?>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('modal_title', function($atts, $content = null) {
    $content = do_shortcode((string)$content);
    return '<div class="door-modal__title" id="door-modal-title">' . wp_kses_post($content) . '</div>';
});

add_shortcode('modal_text', function($atts, $content = null) {
    $content = do_shortcode((string)$content);
    return '<div class="door-modal__text">' . wp_kses_post($content) . '</div>';
});

add_shortcode('modal_terms', function($atts, $content = null) {
    return '<p class="door-modal__terms">' . esc_html((string)$content) . '</p>';
});

add_shortcode('modal_cf7', function($atts) {
    $atts = shortcode_atts([
        'id' => '',
        'title' => '',
    ], $atts, 'modal_cf7');

    $id = trim((string)$atts['id']);
    $title = trim((string)$atts['title']);

    if ($id === '') {
        return '<!-- modal_cf7: no id provided -->';
    }

    $shortcode = '[contact-form-7 id="' . esc_attr($id) . '"';
    if ($title !== '') {
        $shortcode .= ' title="' . esc_attr($title) . '"';
    }
    $shortcode .= ' html_class="modal__form"]';

    return do_shortcode($shortcode);
});
