<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('popular_doors', function($atts, $content = null) {
    return '<section class="section-popular-doors">'. br_clean($content) .'</section>';
});

add_shortcode('popular_title', function($atts, $content = null) {
    return '<h2 class="title">'. esc_html($content) .'</h2>';
});

add_shortcode('popular_caption', function($atts, $content = null) {
    return '<div class="caption">'. br_clean($content) .'</div>';
});

add_shortcode('popular_subtitle', function($atts, $content = null) {
    return '<h3 class="sub-title">'. esc_html($content) .'</h3>';
});

add_shortcode('popular_see_all', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'link' => '#',
            'arrow' => '',
        ],
        $atts
    );

    return '
        <a href="'. esc_url($atts['link']) .'" class="see-all">
            <p>'. esc_html($content) .'</p>
            <img src="'. esc_url($atts['arrow']) .'" alt="Arrow" title="Стрелка">
        </a>
    ';
});

add_shortcode('popular_container', function($atts, $content = null) {
    return '<div class="cont swiper"><div class="swiper-wrapper">'. br_clean($content) .'</div></div>';
});

add_shortcode('popular_card', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'class' => '',
            'discount' => '',
            'heart' => '',
            'images' => '',
            'in_stock' => 'true',
            'star' => '',
            'rating' => '0',
            'name' => '',
            'description' => '',
            'old_price' => '',
            'new_price' => '',
            'link' => '/card-door/',
        ],
        $atts
    );

    $discount_html = '';
    if (!empty($atts['discount'])) {
        $discount_html = '<p class="discount">'. esc_html($atts['discount']) .'</p>';
    }

    $images_array = !empty($atts['images']) ? explode(',', $atts['images']) : [];
    $images_html = '';
    $dots_html = '';

    if (!empty($images_array)) {
        $images_html .= '<div class="images-container">';
        foreach ($images_array as $index => $img) {
            $active_class = $index === 0 ? ' active' : '';
            $img_url = trim($img);
            $images_html .= '<img class="view'. $active_class .'" src="' . esc_url($img_url) . '" alt="'. esc_attr($atts['name']) .'">';
        }
        $images_html .= '</div>';

        if (count($images_array) > 1) {
            $dots_html .= '<div class="yellow-line">';
            foreach ($images_array as $index => $img) {
                $active_class = $index === 0 ? ' active' : '';
                $dots_html .= '<span class="dot'. $active_class .'" data-index="'. $index .'"></span>';
            }
            $dots_html .= '</div>';
        } else {
            $dots_html = '<div class="yellow-line"></div>';
        }
    }

    $status_text = $atts['in_stock'] === 'true' ? 'Есть в наличии' : 'Нет в наличии';

    $old_price_html = '';
    if (!empty($atts['old_price'])) {
        $old_price_html = '<p class="old-price">'. esc_html($atts['old_price']) .'</p>';
    }

    return '
        <a href="'. esc_url($atts['link']) .'" class="card swiper-slide">
            <div class="top-cont">
                '. $discount_html .'
                <img class="heart" src="'. esc_url($atts['heart']) .'" alt="Heart" title="Сердце">
            </div>
            '. $images_html .'
            '. $dots_html .'
            <div class="gray-line"></div>
            <div class="status-rating-cont">
                <div class="status">
                    <div class="green-dot"></div>
                    <p>'. esc_html($status_text) .'</p>
                </div>
                <div class="rating">
                    <img src="'. esc_url($atts['star']) .'" alt="Star" title="Звезда">
                    <p>'. esc_html($atts['rating']) .'</p>
                </div>
            </div>
            <div class="name-cont">
                <p class="name">'. esc_html($atts['name']) .'</p>
                <p class="description">'. esc_html($atts['description']) .'</p>
            </div>
            <div class="prise-cont">
                '. $old_price_html .'
                <p class="new-price">'. esc_html($atts['new_price']) .'</p>
            </div>
            '. br_clean($content) .'
        </a>
    ';
});

add_shortcode('popular_order_button', function($atts, $content = null) {
    return '<button class="order">'. esc_html($content) .'</button>';
});
