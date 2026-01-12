<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('customer_reviews', function($atts, $content = null) {
    return '<section class="customer-reviews"><div class="reviews-container">'. br_clean($content) .'</div></section>';
});

add_shortcode('reviews_title', function($atts, $content = null) {
    return '<h2 class="reviews-title">'. esc_html($content) .'</h2>';
});

add_shortcode('reviews_slider', function($atts, $content = null) {
    return '<div class="swiper my-slider"><div class="swiper-wrapper">'. br_clean($content) .'</div></div>';
});

add_shortcode('review_card', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'avatar' => '',
            'name' => '',
            'status' => '',
            'rating' => '5',
            'star' => '',
            'text' => '',
            'door' => '',
        ],
        $atts
    );

    $rating_stars = '';
    for($i = 0; $i < intval($atts['rating']); $i++) {
        $rating_stars .= '<span class="rating-star"><img src="'. esc_url($atts['star']) .'" alt="★" title="Рейтинг"></span>';
    }

    $door_button = '';
    if (!empty($atts['door'])) {
        $door_button = '<button class="review-door-button">'. esc_html($atts['door']) .'</button>';
    }

    return '
        <div class="swiper-slide">
            <div class="review-card">
                <div class="review-header">
                    <div class="top-cont">
                        <div class="review-avatar">
                            <span class="avatar-letter">'. esc_html($atts['avatar']) .'</span>
                        </div>
                        <div class="review-user-info">
                            <h3 class="review-user-name">'. esc_html($atts['name']) .'</h3>
                            <p class="review-user-status">'. esc_html($atts['status']) .'</p>
                        </div>
                    </div>
                    <div class="review-rating">
                        '. $rating_stars .'
                    </div>
                </div>
                <p class="review-text">'. esc_html($atts['text']) .'</p>
                '. $door_button .'
            </div>
        </div>
    ';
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