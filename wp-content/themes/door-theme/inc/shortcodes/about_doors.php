<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('about_doors', function($atts, $content = null) {
    return '<div class="about-block">'. br_clean($content) .'</div>';
});

add_shortcode('about_title', function($atts, $content = null) {
    return '<h4 class="about-title">'. esc_html($content) .'</h4>';
});

add_shortcode('about_desc', function($atts, $content = null) {
    return '<p class="about-desc">'. esc_html($content) .'</p>';
});