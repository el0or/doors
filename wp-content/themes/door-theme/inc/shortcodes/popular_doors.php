<?php
if ( ! defined('ABSPATH') ) { exit; }

function pd_assets() {
    return [
        'arrow' => '/wp-content/themes/door-theme/assets/images/popular-doors/Arrow.svg',
        'star'  => '/wp-content/themes/door-theme/assets/images/popular-doors/Star.svg',
        'cart'  => '/wp-content/themes/door-theme/assets/images/popular-doors/cart.svg',
        'link'  => '/catalog/', // "смотреть все"
    ];
}

add_shortcode('popular_doors', function($atts, $content = null) {
    return '<section class="section-popular-doors">' . br_clean($content) . '</section>';
});

add_shortcode('popular_head', function($atts, $content = null) {
    return '<div class="head">' . br_clean($content) . '</div>';
});

add_shortcode('popular_title', function($atts, $content = null) {
    return '<h2 class="title">' . esc_html($content) . '</h2>';
});

add_shortcode('popular_subtitle', function($atts, $content = null) {
    return '<p class="subtitle">' . esc_html($content) . '</p>';
});

add_shortcode('popular_see_all', function($atts, $content = null) {
    $a = pd_assets();

    return '
        <a class="see-all" href="'. esc_url($a['link']) .'">
            <span>'. esc_html($content) .'</span>
            <img src="'. esc_url($a['arrow']) .'" alt="Arrow">
        </a>
    ';
});

add_shortcode('popular_cards', function($atts, $content = null) {
    return '<div class="cards">' . br_clean($content) . '</div>';
});

add_shortcode('popular_card', function($atts, $content = null) {
    return '<div class="card">' . br_clean($content) . '</div>';
});

add_shortcode('popular_card_top', function($atts, $content = null) {
    return '<div class="card-top">' . br_clean($content) . '</div>';
});

add_shortcode('popular_badge', function($atts, $content = null) {
    return '<div class="badge">' . esc_html($content) . '</div>';
});

add_shortcode('popular_img', function($atts, $content = null) {
    $atts = shortcode_atts([
        'link' => '/card-door/'
    ], $atts
    );
    $src = trim((string)$content);
    if (!$src) return '';
    return '<a href="'. esc_url($atts['link']) .'"><img class="card-img" src="'. esc_url($src) .'" alt=""></a>';
});

add_shortcode('popular_card_body', function($atts, $content = null) {
    return '<div class="card-body">' . br_clean($content) . '</div>';
});

add_shortcode('popular_rating', function($atts, $content = null) {
    // content = число отзывов, например: 127
    $a = pd_assets();
    $count = trim((string)$content);
    if ($count === '') $count = '0';

    $stars = '';
    for ($i = 0; $i < 5; $i++) {
        $stars .= '<img src="'. esc_url($a['star']) .'" alt="Star">';
    }

    return '
        <div class="rating-row">
            <div class="stars">'. $stars .'</div>
            <div class="reviews">(' . esc_html($count) . ')</div>
        </div>
    ';
});

add_shortcode('popular_name', function($atts, $content = null) {
    return '<p class="name">' . esc_html($content) . '</p>';
});

add_shortcode('popular_price', function($atts, $content = null) {
    return '<div class="price-row">' . br_clean($content) . '</div>';
});

add_shortcode('popular_new_price', function($atts, $content = null) {
    return '<p class="new-price">' . esc_html($content) . '</p>';
});

add_shortcode('popular_old_price', function($atts, $content = null) {
    return '<p class="old-price">' . esc_html($content) . '</p>';
});

add_shortcode('popular_add_btn', function($atts, $content = null) {
    $a = pd_assets();

    return '
        <button class="add-btn" type="button">
            <img src="'. esc_url($a['cart']) .'" alt="Cart">
            <span>'. esc_html($content) .'</span>
        </button>
    ';
});
