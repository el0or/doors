<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('section_our_advantages', function($atts, $content = null) {
    $atts = shortcode_atts(['title' => ''], $atts);
    return '<section class="section-our-advantages">
                <h2 class="title">'. esc_html($atts['title']) .'</h2>
                <div class="cont">'. br_clean($content) .'</div>
            </section>';
});

add_shortcode('advantages_cards', function($atts, $content = null) {
    return '
    <div class="cards-cont swiper">
        <div class="swiper-wrapper">
            ' . br_clean($content) . '
        </div>
    </div>';
});

add_shortcode('adv_card', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'number' => '',
            'text'   => '',
        ],
        $atts
    );

    return '
    <div class="card swiper-slide">
        <p class="number">' . esc_html($atts['number']) . '</p>
        <p class="text">' . esc_html($atts['text']) . '</p>
    </div>';
});

add_shortcode('advantages_image', function($atts, $content = null) {
    $atts = shortcode_atts([
        'src' => '',
        'alt' => '',
    ], $atts);
    return '<div class="img-cont">
                <img src="'. esc_url($atts['src']) .'" alt="'. esc_attr($atts['alt']) .'">
            </div>';
});
