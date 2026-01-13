<?php
if (!defined('ABSPATH')) { exit; }

add_shortcode('product_section', function($atts, $content = null) {
    return '<div class="product-section">'. br_clean($content) .'</div>';
});

add_shortcode('product_gallery', function($atts, $content = null) {
    return '<div class="product-gallery-container">'. br_clean($content) .'</div>';
});

add_shortcode('main_image_wrapper', function($atts, $content = null) {
    return '<div class="main-image-wrapper">'. br_clean($content) .'</div>';
});

add_shortcode('product_images_slider', function($atts, $content = null) {
    return '<div class="product-images-slider">'. br_clean($content) .'</div>';
});

add_shortcode('gallery_slide', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'image' => '',
            'alt' => 'Изображение товара',
            'active' => 'false',
        ],
        $atts
    );

    $active_class = ($atts['active'] === 'true') ? ' active' : '';

    return '
        <div class="slide'. $active_class .'">
            <img src="'. esc_url($atts['image']) .'" alt="'. esc_attr($atts['alt']) .'" class="main-product-image">
        </div>
    ';
});

add_shortcode('gallery_navigation', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'arrow_prev' => '',
            'arrow_next' => '',
        ],
        $atts
    );

    $prev_svg = !empty($atts['arrow_prev']) 
        ? '<img src="'. esc_url($atts['arrow_prev']) .'" alt="Предыдущее">'
        : '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2"/></svg>';

    $next_svg = !empty($atts['arrow_next']) 
        ? '<img src="'. esc_url($atts['arrow_next']) .'" alt="Следующее">'
        : '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2"/></svg>';

    return '
        <button class="gallery-nav prev" aria-label="Предыдущее изображение">
            '. $prev_svg .'
        </button>
        <button class="gallery-nav next" aria-label="Следующее изображение">
            '. $next_svg .'
        </button>
    ';
});

add_shortcode('thumbnail_gallery', function($atts, $content = null) {
    return '<div class="thumbnail-gallery">'. br_clean($content) .'</div>';
});

add_shortcode('thumbnails_wrapper', function($atts, $content = null) {
    return '<div class="thumbnails-wrapper"><div class="thumbnails-track">'. br_clean($content) .'</div></div>';
});

add_shortcode('thumbnail_item', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'image' => '',
            'alt' => 'Миниатюра',
            'index' => '0',
            'active' => 'false',
        ],
        $atts
    );

    $active_class = ($atts['active'] === 'true') ? ' active' : '';

    return '
        <div class="thumbnail'. $active_class .'" data-index="'. esc_attr($atts['index']) .'">
            <img src="'. esc_url($atts['image']) .'" alt="'. esc_attr($atts['alt']) .'">
        </div>
    ';
});

add_shortcode('thumbnail_navigation', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'arrow_prev' => '',
            'arrow_next' => '',
        ],
        $atts
    );

    $prev_svg = !empty($atts['arrow_prev']) 
        ? '<img src="'. esc_url($atts['arrow_prev']) .'" alt="Предыдущие">'
        : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2"/></svg>';

    $next_svg = !empty($atts['arrow_next']) 
        ? '<img src="'. esc_url($atts['arrow_next']) .'" alt="Следующие">'
        : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2"/></svg>';

    return '
        <button class="thumbnail-nav prev" aria-label="Предыдущие миниатюры">
            '. $prev_svg .'
        </button>
        <div class="thumbnails-content">'. br_clean($content) .'</div>
        <button class="thumbnail-nav next" aria-label="Следующие миниатюры">
            '. $next_svg .'
        </button>
    ';
});

add_shortcode('info_block', function($atts, $content = null) {
    return '<div class="info-block">'. br_clean($content) .'</div>';
});

add_shortcode('info_block_head', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'heart' => '',
            'comparison' => '',
            'price' => ''
        ],
        $atts
    );

    return '<div class="info-block__head"> 
                <p class="info-block__price">'. esc_html($atts['price']) .'</p>
                <div class="info-block__icons">
                    <img class="info-block__comparison" src="'. esc_url($atts['comparison']) .'" alt="Comparison" title="Сравнить">
                    <img class="info-block__heart" src="'. esc_url($atts['heart']) .'" alt="Heart" title="Сердце">
                </div>
            </div>';
});

add_shortcode('info_block_content', function($atts, $content = null) {
    $atts = shortcode_atts(
        [
            'rating' => '',
            'star' => '',
            'delivery' => '',
            'payment' => '',
            'status_text' => 'Есть в наличии'
        ],
        $atts
    );

    return '<div class="info-block__content"> 
                <div class="info-block__rating-cont">
                    <div class="rating">
                        <img src="'. esc_url($atts['star']) .'" alt="Star" title="Звезда">
                        <p>'. esc_html($atts['rating']) .'</p>
                    </div>
                    <div class="status">
                        <div class="green-dot"></div>
                        <p>'. esc_html($atts['status_text']) .'</p>
                    </div>
                </div>
                <p class="info-block__delivery"><b>Доставка:</b> '. esc_html($atts['delivery']) .'</p>
                <p class="info-block__payment"><b>Оплата:</b> '. esc_html($atts['payment']) .'</p>
            </div>';
});

add_shortcode('info_block_buttons', function($atts, $content = null) {
    return '<div class="info-block__buttons">'. br_clean($content) .'</div>';
});

add_shortcode('info_block_button_primary', function($atts, $content = null) {
    $atts = shortcode_atts(['text' => 'Купить в 1 клик'], $atts);
    return '<button class="info-block__button-primary">'. esc_html($atts['text']) .'</button>';
});

add_shortcode('info_block_button_secondary', function($atts, $content = null) {
    $atts = shortcode_atts(['text' => 'В корзину'], $atts);
    return '<button class="info-block__button-secondary">'. esc_html($atts['text']) .'</button>';
});

add_shortcode('info_block_phone', function($atts, $content = null) {
    $atts = shortcode_atts(['number' => '8 (000) 000-00-00'], $atts);
    return '<a href="tel:'. str_replace([' ', '(', ')', '-'], '', esc_attr($atts['number'])) .'" class="info-block__phone">'. esc_html($atts['number']) .'</a>';
});

add_shortcode('info_block_location', function($atts, $content = null) {
    $atts = shortcode_atts(['text' => 'Куда?'], $atts);
    return '<div class="info-block__location">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="currentColor"/></svg>
                <p>'. esc_html($atts['text']) .'</p>
            </div>';
});

add_shortcode('info_block_delivery_calc', function($atts, $content = null) {
    $atts = shortcode_atts(['text' => 'Рассчитать доставку и установку'], $atts);
    return '<button class="info-block__delivery-calc">'. esc_html($atts['text']) .'</button>';
});

add_shortcode('product_title', function($atts, $content = null) {
    return '<h4 class="product-title">'. esc_html($content) .'</h4>';
});


