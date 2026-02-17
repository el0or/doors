<?php
if ( ! defined('ABSPATH') ) { exit; }

function adv_get_tag_content($content, $tag) {
    if (preg_match('/\['. preg_quote($tag, '/') .'\](.*?)\[\/'. preg_quote($tag, '/') .'\]/s', (string)$content, $m)) {
        return trim(wp_strip_all_tags($m[1]));
    }
    return '';
}

function adv_strip_inner_shortcodes($content, $tags = []) {
    foreach ($tags as $tag) {
        $content = preg_replace('/\['. preg_quote($tag, '/') .'\].*?\[\/'. preg_quote($tag, '/') .'\]/s', '', (string)$content);
    }
    return $content;
}

add_shortcode('section_our_advantages', function($atts, $content = null) {
    $title = adv_get_tag_content($content, 'advantages_title');
    $clean = adv_strip_inner_shortcodes($content, ['advantages_title']);

    return '
        <section class="section-our-advantages">
            <h2 class="title">'. esc_html($title) .'</h2>
            <div class="cont">'. br_clean($clean) .'</div>
        </section>
    ';
});

add_shortcode('advantages_title', function($atts, $content = null) {
    return $content;
});

add_shortcode('advantages_cards', function($atts, $content = null) {
    return '
        <div class="cards-cont swiper">
            <div class="swiper-wrapper">
                ' . br_clean($content) . '
            </div>
        </div>
    ';
});

add_shortcode('adv_card', function($atts, $content = null) {
    $number = adv_get_tag_content($content, 'adv_number');
    $text   = adv_get_tag_content($content, 'adv_text');

    // если хочешь разрешить доп. разметку внутри карточки — оставь br_clean($rest)
    $rest = adv_strip_inner_shortcodes($content, ['adv_number', 'adv_text']);

    return '
        <div class="card swiper-slide">
            <p class="number">' . esc_html($number) . '</p>
            <p class="text">' . esc_html($text) . '</p>
            ' . br_clean($rest) . '
        </div>
    ';
});

add_shortcode('adv_number', function($atts, $content = null) {
    return $content;
});

add_shortcode('adv_text', function($atts, $content = null) {
    return $content;
});

add_shortcode('advantages_image', function($atts, $content = null) {
    $src = adv_get_tag_content($content, 'adv_img_src');
    $alt = adv_get_tag_content($content, 'adv_img_alt');

    return '
        <div class="img-cont">
            <img src="'. esc_url($src) .'" alt="'. esc_attr($alt) .'">
        </div>
    ';
});

add_shortcode('adv_img_src', function($atts, $content = null) {
    return $content;
});

add_shortcode('adv_img_alt', function($atts, $content = null) {
    return $content;
});