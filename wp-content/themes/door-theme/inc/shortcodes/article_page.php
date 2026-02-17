<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('article_header', function($atts, $content = null) {
    return '<div class="article-header">'. br_clean($content) .'</div>';
});

add_shortcode('article_title', function($atts, $content = null) {
    return '<h1 class="article-title">'. esc_html($content) .'</h1>';
});

add_shortcode('article_date_block', function($atts, $content = null) {
    return '<div class="article-date-block"><img src="/wp-content/themes/door-theme/assets/images/article/date.svg" alt="">'. br_clean($content) .'</div>';
});

add_shortcode('article_date', function($atts, $content = null) {
    return '<p class="article-date">'. esc_html($content) .'</p>';
});

add_shortcode('article_header_button', function($atts, $content = null) {
    return '<button class="article-header-button" type="button">'. esc_html($content) .'</button>';
});

add_shortcode('article_meta', function($atts, $content = null) {
    return '<div class="article-meta">'. br_clean($content) .'</div>';
});

add_shortcode('article_share', function($atts, $content = null) {
    $atts = shortcode_atts([
        'text' => 'Поделиться',
        'href' => '#',
    ], $atts);

    return '
        <a class="article-share" href="'. esc_url($atts['href']) .'">
            <img class="article-share__icon" src="/wp-content/themes/door-theme/assets/images/catalog/SVG.svg" alt="">
            <span class="article-share__text">'. esc_html($atts['text']) .'</span>
        </a>
    ';
});

add_shortcode('article_page', function($atts, $content = null) {
    return '<section class="article-page"><div class="article-container">'. br_clean($content) .'</div></section>';
});

add_shortcode('article_content', function($atts, $content = null) {
    return '<div class="article-content">'. br_clean($content) .'</div>';
});

add_shortcode('article_hero', function($atts) {
    $atts = shortcode_atts([
        'src' => '',
        'alt' => '',
    ], $atts);

    if (!$atts['src']) return '';
    return '<div class="article-hero"><img src="'. esc_url($atts['src']) .'" alt="'. esc_attr($atts['alt']) .'"></div>';
});

add_shortcode('article_p', function($atts, $content = null) {
    return '<p class="article-p">'. br_clean($content) .'</p>';
});

add_shortcode('article_lead', function($atts, $content = null) {
    return '<p class="article-lead">'. br_clean($content) .'</p>';
});

add_shortcode('article_h2', function($atts, $content = null) {
    return '<h2 class="article-h2">'. esc_html($content) .'</h2>';
});

add_shortcode('article_list', function($atts, $content = null) {
    $atts = shortcode_atts(['type' => 'ul'], $atts);
    $tag = ($atts['type'] === 'ol') ? 'ol' : 'ul';
    return '<'.$tag.' class="article-list">'. br_clean($content) .'</'.$tag.'>';
});
add_shortcode('article_li', function($atts, $content = null) {
    return '<li class="article-li">'. br_clean($content) .'</li>';
});

add_shortcode('article_image', function($atts) {
    $atts = shortcode_atts([
        'src' => '',
        'alt' => '',
    ], $atts);

    if (!$atts['src']) return '';
    return '<div class="article-image"><img src="'. esc_url($atts['src']) .'" alt="'. esc_attr($atts['alt']) .'"></div>';
});

add_shortcode('article_tip', function($atts, $content = null) {
    return '
        <div class="article-tip">
            '. br_clean($content) .'
        </div>
    ';
});

add_shortcode('article_tip_title', function($atts, $content = null) {
    return '<div class="article-tip__title">'. esc_html($content) .'</div>';
});

add_shortcode('article_tip_text', function($atts, $content = null) {
    return '<div class="article-tip__text">'. br_clean($content) .'</div>';
});

// <img class="article-tip__icon" src="/wp-content/themes/door-theme/assets/images/article/tip.svg" alt="">
add_shortcode('article_tip_head', function($atts, $content = null) {
    return '<div class="article-tip__head">
                '. br_clean($content) .'
            </div>';
});

// <img class="article-notice__icon" src="/wp-content/themes/door-theme/assets/images/article/warn.svg" alt="">
add_shortcode('article_notice_head', function($atts, $content = null) {
    return '<div class="article-notice__head">
                '. br_clean($content) .'
            </div>';
});

add_shortcode('article_notice', function($atts, $content = null) {
    return '
        <div class="article-notice">
            '. br_clean($content) .'
        </div>
    ';
});

add_shortcode('article_notice_title', function($atts, $content = null) {
    return '<div class="article-notice__title">'. esc_html($content) .'</div>';
});

add_shortcode('article_notice_text', function($atts, $content = null) {
    return '<div class="article-notice__text">'. br_clean($content) .'</div>';
});

add_shortcode('article_cards', function($atts, $content = null) {
    return '<div class="article-cards">'. br_clean($content) .'</div>';
});

add_shortcode('article_card', function($atts, $content = null) {
    return '<div class="article-card">'. br_clean($content) .'</div>';
});

add_shortcode('article_card_title', function($atts, $content = null) {
    return '<div class="article-card__title">'. esc_html($content) .'</div>';
});

add_shortcode('article_card_text', function($atts, $content = null) {
    return '<div class="article-card__text">'. br_clean($content) .'</div>';
});
