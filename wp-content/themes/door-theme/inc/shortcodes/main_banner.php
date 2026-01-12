<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('custom_banner', function($atts, $content = null) {
    // значения по умолчанию, в админке также можно менять
    $atts = shortcode_atts([
        'title' => 'Акции, популярные модели, рассрочка',
        'button_text' => 'Подобрать дверь',
        'button_link' => '#',
        'images' => '', // через запятую: /uploads/1.jpg,/uploads/2.jpg
    ], $atts);

    $images = array_map('trim', explode(',', $atts['images']));
    $title = esc_html($atts['title']);
    $button_text = esc_html($atts['button_text']);
    $button_link = esc_url($atts['button_link']);

    ob_start(); ?>

    <section class="banner">
    <div class="banner__slider js-banner-slider">
        <?php foreach ($images as $img): ?>
        <div class="banner__slide"
            style="background-image:url('<?php echo esc_url($img); ?>');">
        </div>
        <?php endforeach; ?>
    </div>

    <div class="banner__content">
        <div class="banner__panel">
            <h2 class="banner__title"><?php echo esc_html($atts['title']); ?></h2>
            <a href="<?php echo esc_url($atts['button_link']); ?>"
            class="banner__btn">
            <?php echo esc_html($atts['button_text']); ?>
            </a>
        </div>
    </div>

    <div class="banner__dots js-banner-dots">
        <?php foreach ($images as $index => $img): ?>
        <button class="banner__dot<?php echo $index === 0 ? ' is-active' : ''; ?>"
                type="button"
                data-slide="<?php echo $index; ?>">
        </button>
        <?php endforeach; ?>
    </div>
    </section>
    <?php
    return ob_get_clean();
});
