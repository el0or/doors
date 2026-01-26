<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('door_page_cards', function($atts, $content = null) {
    return '<div class="door-page-cards">'. br_clean($content) .'</div>';
});

add_shortcode('door_page_card', function($atts, $content = null) {
    return '<div class="door-page-card">'. br_clean($content) .'</div>';
});

add_shortcode('door_page_card_img', function($atts, $content = null) {
    return '<img class="door-page-card-img" src="'. esc_url($content) .'">';
});

add_shortcode('door_page_card_subtitle', function($atts, $content = null) {
    return '<p class="door-page-card-subtitle">'. esc_html($content) .'</p>';
});

add_shortcode('door_page_card_title', function($atts, $content = null) {
    return '<h4 class="door-page-card-title">'. esc_html($content) .'</h4>';
});
