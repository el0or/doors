<?php
if (!defined('ABSPATH')) { exit; }

add_shortcode('screen_services', function($atts, $content = null) {
    return '<section class="services-section"><div class="services-container">' . br_clean($content) . '</div></section>';
});

add_shortcode('services_title', function($atts, $content = null) {
    return '<h2 class="services-section__title">' . esc_html($content) . '</h2>';
});

add_shortcode('services_cards', function($atts, $content = null) {
    return '
        <div class="services-cards-wrapper">
            <div class="services-cards swiper services-slider">
                <div class="swiper-wrapper">
                    ' . br_clean($content) . '
                </div>
            </div>

            <div class="services-navigation">
                <button class="services-arrow services-arrow-prev" aria-label="Предыдущий слайд">
                    <img src="/wp-content/themes/door-theme/assets/images/customer-reviews/Arrow-left.svg" alt="previus slide">
                </button>
                <button class="services-arrow services-arrow-next" aria-label="Следующий слайд">
                    <img src="/wp-content/themes/door-theme/assets/images/customer-reviews/Arrow-right.svg" alt="next slide">
                </button>
            </div>
        </div>
    ';
});

add_shortcode('service_card', function($atts, $content = null) {
    return '<div class="services-card swiper-slide">' . br_clean($content) . '</div>';
});

add_shortcode('service_icon', function($atts, $content = null) {
    $src = trim((string)$content);
    if (!$src) return '';

    return '
        <div class="services-card__icon">
            <img src="'. esc_url($src) .'" alt="">
        </div>
    ';
});

add_shortcode('service_title', function($atts, $content = null) {
    return '<h3 class="services-card__title">' . esc_html($content) . '</h3>';
});

add_shortcode('service_description', function($atts, $content = null) {
    return '<p class="services-card__description">' . wp_kses_post($content) . '</p>';
});

add_shortcode('service_price', function($atts, $content = null) {
    $price = trim((string)$content);
    if (!$price) return '';

    return '
        <p class="services-card__price">
            <span class="services-card__price-from">от</span>
            <span class="services-card__price-value">'. esc_html($price) .'</span>
        </p>
    ';
});

add_shortcode('service_button', function($atts, $content = null) {
    $atts = shortcode_atts([
        'link' => '#',
    ], $atts);

    return '<a href="'. esc_url($atts['link']) .'" class="services-card__button">' . esc_html($content) . '</a>';
});