<?php
if ( ! defined('ABSPATH') ) { exit; }

// ===== Screen block =====
add_shortcode('screen_questions', function($atts, $content = null) {
    return '<section class="q-cta">'. br_clean($content) .'</section>';
});

// ===== Card wrapper =====
add_shortcode('questions_card', function($atts, $content = null) {
    return '<div class="q-cta__card">'. br_clean($content) .'</div>';
});

// ===== Title =====
add_shortcode('questions_title', function($atts, $content = null) {
    return '<h2 class="q-cta__title">'. esc_html($content) .'</h2>';
});

// ===== Subtitle =====
add_shortcode('questions_subtitle', function($atts, $content = null) {
    return '<p class="q-cta__subtitle">'. esc_html($content) .'</p>';
});

// ===== Actions row =====
add_shortcode('questions_actions', function($atts, $content = null) {
    return '<div class="q-cta__actions">'. br_clean($content) .'</div>';
});

// ===== Button (единственный со смысловыми атрибутами) =====
add_shortcode('questions_button', function($atts, $content = null) {
    $atts = shortcode_atts([
        'action' => '', // например: open-callback
        'link'   => '', // например: https://site.ru/
    ], $atts);

    $attrs = '';

    if (!empty($atts['action'])) {
        $attrs .= ' data-action="'. esc_attr($atts['action']) .'"';
    }

    // если передали link — делаем кнопку ссылкой
    if (!empty($atts['link'])) {
        return '
            <a class="q-cta__btn" href="'. esc_url($atts['link']) .'"'. $attrs .'>
                <svg class="q-cta__btn-ico" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.86.35 1.7.68 2.5a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.58-1.2a2 2 0 0 1 2.11-.45c.8.33 1.64.56 2.5.68A2 2 0 0 1 22 16.92Z"
                          stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="q-cta__btn-text">'. esc_html($content) .'</span>
            </a>
        ';
    }

    return '
        <button class="q-cta__btn" type="button"'. $attrs .'>
            <svg class="q-cta__btn-ico" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.86.35 1.7.68 2.5a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.58-1.2a2 2 0 0 1 2.11-.45c.8.33 1.64.56 2.5.68A2 2 0 0 1 22 16.92Z"
                      stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="q-cta__btn-text">'. esc_html($content) .'</span>
        </button>
    ';
});

// ===== Phone (без атрибутов, как просил) =====
add_shortcode('questions_phone', function($atts, $content = null) {
    return '<span class="q-cta__phone">'. esc_html($content) .'</span>';
});
