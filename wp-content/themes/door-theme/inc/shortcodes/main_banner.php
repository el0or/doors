<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('custom_banner', function ($atts, $content = null) {
    global $custom_banner_data;

    $custom_banner_data = [
        'title' => '',
        'subtitle' => '',
        'button_text' => '',
        'button_text_second' => '',
        'button_link' => '',
        'button_link_second' => '',
        'images' => [],
    ];

    do_shortcode($content);

    ob_start(); ?>
    
    <section class="banner">
        <div class="banner__slider js-banner-slider">
            <?php foreach ($custom_banner_data['images'] as $img): ?>
                <div class="banner__slide"
                     style="background-image:url('<?php echo esc_url($img); ?>');">
                </div>
            <?php endforeach; ?>
        </div>

        <div class="banner__content">
            <div class="banner__panel">
                <h2 class="banner__title">
                    <?php echo esc_html($custom_banner_data['title']); ?>
                </h2>
                <p class="banner__subtitle">
                    <?php echo esc_html($custom_banner_data['subtitle']); ?>
                </p>

                <a href="<?php echo esc_url($custom_banner_data['button_link']); ?>"
                   class="banner__btn">
                    <?php echo esc_html($custom_banner_data['button_text']); ?>
                </a>
                <a href="<?php echo esc_url($custom_banner_data['button_link_second']); ?>"
                   class="banner__btn-second">
                    <?php echo esc_html($custom_banner_data['button_text_second']); ?>
                </a>
            </div>
        </div>

        <div class="banner__dots js-banner-dots">
            <?php foreach ($custom_banner_data['images'] as $i => $img): ?>
                <button class="banner__dot<?php echo $i === 0 ? ' is-active' : ''; ?>"
                        type="button"
                        data-slide="<?php echo $i; ?>">
                </button>
            <?php endforeach; ?>
        </div>
    </section>

    <?php
    return ob_get_clean();
});

add_shortcode('banner_title', function ($atts, $content = null) {
    global $custom_banner_data;
    $custom_banner_data['title'] = trim($content);
});

add_shortcode('banner_subtitle', function ($atts, $content = null) {
    global $custom_banner_data;
    $custom_banner_data['subtitle'] = trim($content);
});

add_shortcode('banner_button', function ($atts, $content = null) {
    global $custom_banner_data;

    $atts = shortcode_atts([
        'link' => '#',
    ], $atts);

    $custom_banner_data['button_text'] = trim($content);
    $custom_banner_data['button_link'] = esc_url($atts['link']);
});

add_shortcode('banner_button_second', function ($atts, $content = null) {
    global $custom_banner_data;

    $atts = shortcode_atts([
        'link' => '#',
    ], $atts);

    $custom_banner_data['button_text_second'] = trim($content);
    $custom_banner_data['button_link_second'] = esc_url($atts['link']);
});

add_shortcode('banner_image', function ($atts, $content = null) {
    global $custom_banner_data;
    $custom_banner_data['images'][] = trim($content);
});
