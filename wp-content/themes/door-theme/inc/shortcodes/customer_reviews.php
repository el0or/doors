<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('customer_reviews', function($atts, $content = null) {
    return '<section class="customer-reviews"><div class="reviews-container">' . br_clean($content) . '</div></section>';
});

add_shortcode('reviews_title', function($atts, $content = null) {
    return '<h2 class="reviews-title">' . esc_html($content) . '</h2>';
});

add_shortcode('reviews_slider', function($atts, $content = null) {
    return '<div class="swiper my-slider"><div class="swiper-wrapper">' . br_clean($content) . '</div></div>';
});

add_shortcode('review_card', function($atts, $content = null) {
    return '
        <div class="swiper-slide">
            <div class="review-card">
                ' . do_shortcode($content) . '
            </div>
        </div>
    ';
});

add_shortcode('review_header', function($atts, $content = null) {
    return '
        <div class="review-header">
            ' . do_shortcode($content) . '
        </div>
    ';
});

add_shortcode('review_top', function($atts, $content = null) {
    return '<div class="top-cont">' . do_shortcode($content) . '</div>';
});

add_shortcode('review_avatar', function($atts, $content = null) {
    return '
        <div class="review-avatar">
            <span class="avatar-letter">' . esc_html($content) . '</span>
        </div>
    ';
});

add_shortcode('review_user_info', function($atts, $content = null) {
    return '<div class="review-user-info">' . do_shortcode($content) . '</div>';
});

add_shortcode('review_name', function($atts, $content = null) {
    return '<h3 class="review-user-name">' . esc_html($content) . '</h3>';
});

add_shortcode('review_status', function($atts, $content = null) {
    return '<p class="review-user-status">' . esc_html($content) . '</p>';
});

add_shortcode('review_rating', function($atts, $content = null) {
    $rating = intval(trim((string)$content));
    if ($rating <= 0) $rating = 5;

    $star_src = get_stylesheet_directory_uri() . '/assets/images/customer-reviews/Star.svg';

    $stars = '';
    for ($i = 0; $i < $rating; $i++) {
        $stars .= '<span class="rating-star"><img src="' . esc_url($star_src) . '" alt="★" title="Рейтинг"></span>';
    }

    return '<div class="review-rating">' . $stars . '</div>';
});

add_shortcode('review_text', function($atts, $content = null) {
    return '<p class="review-text">' . esc_html($content) . '</p>';
});

add_shortcode('review_door', function($atts, $content = null) {
    $label = trim((string)$content);
    if ($label === '') return '';
    return '<button class="review-door-button">' . esc_html($label) . '</button>';
});

add_shortcode('reviews_controls', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'arrow_left' => '',
            'arrow_right' => '',
        ],
        $atts
    );

    return '
        <div class="slider-controls">
            <button class="slider-arrow slider-arrow-prev" aria-label="Предыдущий отзыв">
                <img src="'. esc_url($atts['arrow_left']) .'" alt="Предыдущий">
            </button>
            <button class="slider-arrow slider-arrow-next" aria-label="Следующий отзыв">
                <img src="'. esc_url($atts['arrow_right']) .'" alt="Следующий">
            </button>
        </div>
    ';
});