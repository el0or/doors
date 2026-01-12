<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('screen_articles', function($atts, $content = null) {
    return '<div class="articles-block">'. br_clean($content) .'</div>';
});

add_shortcode('articles_caption', function($atts, $content = null) {
    return '
        <div class="articles-caption">'. br_clean($content) .'</div>         
    ';
});

add_shortcode('articles_container', function($atts, $content = null) {
    return '
        <div class="articles-card-container swiper">
            <div class="swiper-wrapper">
                ' . br_clean($content) . '
            </div>
        </div>         
    ';
});

add_shortcode('articles_title', function($atts, $content = null) {
    $atts = shortcode_atts([
        'tag' => 'h2',
    ], $atts);
    
    $tag = in_array($atts['tag'], ['h1', 'h2', 'h3', 'h4']) ? $atts['tag'] : 'h2';
    
    return sprintf(
        '<%s class="articles-title">%s</%s>',
        $tag,
        esc_html($content),
        $tag
    );
});

add_shortcode('articles_subtitle', function($atts, $content = null) {
    return '
        <p class="articles-subtitle">'. esc_html($content) .'</p>         
    ';
});

add_shortcode('articles_card', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'img' => '',
        ],
        $atts
    );

    $img_html = '';
    if (!empty($atts['img'])) {
        $img_html = '<img src="' . esc_url($atts['img']) . '" alt="">';
    }

    return '
        <div class="articles-card swiper-slide">
            <div class="card-header">
                ' . $img_html . '
            </div>
            <div class="card-content">
                ' . br_clean($content) . '
            </div>
        </div>         
    ';
});


add_shortcode('articles_button', function($atts, $content = null) {
    return '
        <a class="articles-button">'. esc_html($content) .'</a>         
    ';
});

add_shortcode('articles_card_text', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'date' => '',
            'title' => '',
            'subtitle' => '',
        ],
        $atts
    );

    return '
        <div class="articles-card-text">
            <p>'. esc_html($atts['date']) .'</p>
            <h4>'. esc_html($atts['title']) .'</h4>
            <p>'. esc_html($atts['subtitle']) .'</p>
        </div>         
    ';
});

add_shortcode('articles_view_all', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'link' => '#',
        ],
        $atts
    );

    return '
        <a href="'. esc_url($atts['link']) .'" class="articles-view-all">
            <span>'. esc_html($content) .'</span>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>         
    ';
});


