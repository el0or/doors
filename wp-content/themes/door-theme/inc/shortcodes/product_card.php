<?php
if (!defined('ABSPATH')) { exit; }

add_shortcode('product_section', function($atts, $content = null) {
    return '<section class="product-section">'. br_clean($content) .'</section>';
});

add_shortcode('product_gallery', function($atts, $content = null) {
    return '<div class="product-gallery-container">'. br_clean($content) .'</div>';
});

/* LEFT: gallery */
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
        <button class="gallery-nav prev" type="button" aria-label="Предыдущее изображение">'. $prev_svg .'</button>
        <button class="gallery-nav next" type="button" aria-label="Следующее изображение">'. $next_svg .'</button>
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
        <button class="thumbnail-nav prev" type="button" aria-label="Предыдущие миниатюры">'. $prev_svg .'</button>
        <div class="thumbnails-content">'. br_clean($content) .'</div>
        <button class="thumbnail-nav next" type="button" aria-label="Следующие миниатюры">'. $next_svg .'</button>
    ';
});

/* =========================
   RIGHT: INFO (НОВОЕ)
========================= */
add_shortcode('product_info', function($atts, $content = null) {
    return '<div class="product-info">'. br_clean($content) .'</div>';
});

/* badges */
add_shortcode('info_badges', function($atts, $content = null) {
    return '<div class="info-badges">'. br_clean($content) .'</div>';
});

add_shortcode('info_badge', function($atts, $content = null) {
    // если надо “зелёный” бейдж — просто оберни содержимое в [info_badge_green]...[/info_badge_green]
    return '<span class="badge">'. esc_html($content) .'</span>';
});

add_shortcode('info_badge_green', function($atts, $content = null) {
    return '<span class="badge badge--green">'. esc_html($content) .'</span>';
});

/* title */
add_shortcode('info_title', function($atts, $content = null) {
    return '<h1 class="info-title">'. esc_html($content) .'</h1>';
});

/* rating row */
add_shortcode('info_rating_row', function($atts, $content = null) {
    return '<div class="info-rating-row">'. br_clean($content) .'</div>';
});

add_shortcode('info_stars', function($atts, $content = null) {
    return '<div class="stars">'. br_clean($content) .'</div>';
});

/* одна звезда (картинка) */
add_shortcode('info_star', function($atts, $content = null) {
    $atts = shortcode_atts(['image' => '', 'alt' => 'star'], $atts);
    return '<img src="'. esc_url($atts['image']) .'" alt="'. esc_attr($atts['alt']) .'">';
});

add_shortcode('info_reviews', function($atts, $content = null) {
    return '<span class="reviews">'. esc_html($content) .'</span>';
});

add_shortcode('info_review_link', function($atts, $content = null) {
    $atts = shortcode_atts(['href' => '#'], $atts);
    return '<a class="leave-review" href="'. esc_url($atts['href']) .'">'. esc_html($content) .'</a>';
});

/* price */
add_shortcode('info_price_row', function($atts, $content = null) {
    return '<div class="price-row">'. br_clean($content) .'</div>';
});

add_shortcode('info_price', function($atts, $content = null) {
    return '<div class="price">'. esc_html($content) .'</div>';
});

add_shortcode('info_old_price', function($atts, $content = null) {
    return '<div class="old-price">'. esc_html($content) .'</div>';
});

add_shortcode('info_saving', function($atts, $content = null) {
    return '<div class="saving">'. esc_html($content) .'</div>';
});

/* card with buttons + meta */
add_shortcode('info_card', function($atts, $content = null) {
    return '<div class="info-card">'. br_clean($content) .'</div>';
});

add_shortcode('info_buttons', function($atts, $content = null) {
    return '<div class="info-buttons">'. br_clean($content) .'</div>';
});

add_shortcode('info_button_primary', function($atts, $content = null) {
    // кнопка без атрибутов, текст из контента
    return '<button class="info-button info-button--primary" type="button">'. esc_html($content) .'</button>';
});

add_shortcode('info_button_secondary', function($atts, $content = null) {
    return '<button class="info-button info-button--secondary" type="button">'. esc_html($content) .'</button>';
});

add_shortcode('info_secondary_actions', function($atts, $content = null) {
    return '<div class="secondary-actions">'. br_clean($content) .'</div>';
});

add_shortcode('info_favorite', function($atts, $content = null) {
    $atts = shortcode_atts(['href' => ''], $atts);

    if (!empty($atts['href'])) {
        return '<a class="fav" href="'. esc_url($atts['href']) .'">'. esc_html($content) .'</a>';
    }

    return '<button class="fav" type="button">'. esc_html($content) .'</button>';
});

add_shortcode('info_share', function($atts, $content = null) {
    $atts = shortcode_atts(['href' => ''], $atts);

    if (!empty($atts['href'])) {
        return '<a class="share" href="'. esc_url($atts['href']) .'" aria-label="Поделиться"></a>';
    }

    return '<button class="share" type="button" aria-label="Поделиться"><img src="/wp-content/themes/door-theme/assets/images/catalog/SVG.svg"</button>';
});

add_shortcode('info_list', function($atts, $content = null) {
    return '<div class="info-list">'. br_clean($content) .'</div>';
});

add_shortcode('info_list_item', function($atts, $content = null) {
    return '<div class="info-list__item">'. br_clean($content) .'</div>';
});

add_shortcode('info_list_icon', function($atts, $content = null) {
    // иконку кладёшь как текст/эмодзи/inline svg в контент
    return '<div class="info-list__icon">'. br_clean($content) .'</div>';
});

add_shortcode('info_list_text', function($atts, $content = null) {
    return '<div class="info-list__text">'. br_clean($content) .'</div>';
});

add_shortcode('info_list_title', function($atts, $content = null) {
    return '<p class="info-list__title">'. esc_html($content) .'</p>';
});

add_shortcode('info_list_desc', function($atts, $content = null) {
    return '<p class="info-list__desc">'. esc_html($content) .'</p>';
});

add_shortcode('feature_grid', function($atts, $content = null) {
    return '<div class="feature-grid">'. br_clean($content) .'</div>';
});

add_shortcode('feature_item', function($atts, $content = null) {
    return '<div class="feature">'. br_clean($content) .'</div>';
});

add_shortcode('feature_value', function($atts, $content = null) {
    return '<p class="feature__value">'. esc_html($content) .'</p>';
});

add_shortcode('feature_label', function($atts, $content = null) {
    return '<p class="feature__label">'. esc_html($content) .'</p>';
});


