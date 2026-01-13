<?php
if (!defined('ABSPATH')) { exit; }

add_shortcode('door_page', function ($atts, $content = null) {
    $content = do_shortcode($content);
    return '<section class="container_section door-page">' . br_clean($content) . '</section>';
});

add_shortcode('door_page_button', function ($atts, $content = null) {
    return '<button type="button" class="door-page__button">' .
        esc_html(trim($content)) .
        '</button>';
});

add_shortcode('door_page_tab_buttons', function ($atts, $content = null) {
    preg_match_all(
        '/\[door_page_tab_button\](.*?)\[\/door_page_tab_button\]/is',
        (string) $content,
        $matches,
    );

    $buttons_html = '';
    foreach ($matches[1] as $index => $raw_button) {
        $parts = array_pad(explode('|', trim($raw_button)), 2, '');
        $slug = sanitize_title($parts[0]);
        $label = trim($parts[1]);
        $is_active = $index === 0;

        $class = 'door-page__tab';
        if ($is_active) {
            $class .= ' door-page__tab--active';
        }

        $buttons_html .=
            '
            <button type="button" class="' .
            esc_attr($class) .
            '" data-tab="' .
            esc_attr($slug) .
            '">' .
            esc_html($label) .
            '</button>
        ';
    }

    return '<div class="door-page__tabs">' . $buttons_html . '</div>';
});

add_shortcode('door_page_tab_button', '__return_empty_string');

add_shortcode('door_page_tabs_content', function ($atts, $content = null) {
    preg_match_all(
        '/\[door_page_tab_panel\](.*?)\[\/door_page_tab_panel\]/is',
        (string) $content,
        $matches,
    );

    $panels_html = '';
    foreach ($matches[1] as $index => $raw_panel) {
        $parts = array_pad(explode('|', $raw_panel, 2), 2, '');
        $slug = sanitize_title(trim($parts[0]));
        $body_raw = isset($parts[1]) ? $parts[1] : '';
        $has_shortcode = strpos($body_raw, '[') !== false;
        $body = $has_shortcode ? do_shortcode($body_raw) : wpautop(wp_kses_post($body_raw));
        $is_active = $index === 0;

        $class = 'door-page__tab-panel';
        if ($is_active) {
            $class .= ' door-page__tab-panel--active';
        }

        $panels_html .=
            '
            <div class="' .
            esc_attr($class) .
            '" data-panel="' .
            esc_attr($slug) .
            '">
                <div class="door-page__text">
                    ' .
            $body .
            '
                </div>
            </div>
        ';
    }

    return '<div class="door-page__tabs-content">' . $panels_html . '</div>';
});

add_shortcode('door_page_tab_panel', '__return_empty_string');

add_shortcode('door_page_specs_table', function ($atts, $content = null) {
    $content = do_shortcode($content);
    return '<table class="door-page__specs-table">' . $content . '</table>';
});

add_shortcode('door_page_specs_row', function ($atts, $content = null) {
    $atts = shortcode_atts([
        'label' => '',
        'value' => '',
    ], $atts);

    return '
        <tr class="door-page__specs-row">
            <td class="door-page__specs-label">' . esc_html($atts['label']) . '</td>
            <td class="door-page__specs-value">' . esc_html($atts['value']) . '</td>
        </tr>
    ';
});

add_shortcode('door_page_install_table', function ($atts, $content = null) {
    $atts = shortcode_atts([
        'title' => 'Цены на установку входных металлических дверей',
    ], $atts);

    $content = do_shortcode($content);
    
    return '
        <div class="door-page__install-wrapper">
            <h3 class="door-page__install-title">' . esc_html($atts['title']) . '</h3>
            <table class="door-page__install-table">' . $content . '</table>
        </div>
    ';
});

add_shortcode('door_page_install_row', function ($atts, $content = null) {
    $atts = shortcode_atts([
        'service' => '',
        'price' => '',
    ], $atts);

    return '
        <tr class="door-page__install-row">
            <td class="door-page__install-service">' . esc_html($atts['service']) . '</td>
            <td class="door-page__install-price">' . esc_html($atts['price']) . '</td>
        </tr>
    ';
});

add_shortcode('door_page_reviews_slider', function ($atts, $content = null) {
    $slides = do_shortcode($content);

    if (trim($slides) === '') {
        return '';
    }

    return '
        <div class="door-page__reviews">
            <div class="door-page__reviews-controls">
                <button type="button" class="articles__control articles__control--prev door-page-reviews-button-prev" aria-label="Назад">
                    <span>&lt;</span>
                </button>
                <button type="button" class="articles__control articles__control--next door-page-reviews-button-next" aria-label="Вперед">
                    <span>&gt;</span>
                </button>
            </div>
            <div class="door-page__reviews-slider swiper doctorProfileReviewsSwiper">
                <div class="swiper-wrapper">
                    ' .
        $slides .
        '
                </div>
            </div>
        </div>
    ';
});

add_shortcode('door_page_review_slide', function ($atts, $content = null) {
    $content = do_shortcode($content);

    if (trim($content) === '') {
        return '';
    }

    return '
        <div class="swiper-slide">
            <article class="door-page__review-card">
                ' .
        $content .
        '
            </article>
        </div>
    ';
});

add_shortcode('door_page_review_author', function ($atts, $content = null) {
    return '<div class="door-page__review-author">' .
        esc_html(trim((string) $content)) .
        '</div>';
});

add_shortcode('door_page_review_text', function ($atts, $content = null) {
    $text = wpautop(wp_kses_post($content));
    return '<div class="door-page__review-text">' . $text . '</div>';
});
