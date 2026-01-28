<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('blog_page', function($atts, $content = null) {
    return '<section class="blog-page">'. br_clean($content) .'</section>';
});

add_shortcode('blog_header', function($atts, $content = null) {
    return '<div class="blog-header">'. br_clean($content) .'</div>';
});

add_shortcode('blog_title', function($atts, $content = null) {
    return '<h1 class="blog-title">'. esc_html($content) .'</h1>';
});

add_shortcode('blog_found', function($atts, $content = null) {
    return '<p class="blog-found">'. esc_html($content) .'</p>';
});

add_shortcode('blog_body', function($atts, $content = null) {
    return '<div class="blog-body">'. br_clean($content) .'</div>';
});

add_shortcode('blog_main', function($atts, $content = null) {
    return '<div class="blog-main">'. br_clean($content) .'</div>';
});

add_shortcode('blog_toolbar', function($atts, $content = null) {
    return '<div class="blog-toolbar">'. br_clean($content) .'</div>';
});

add_shortcode('blog_sort', function($atts, $content = null) {
    return '<div class="blog-sort">'. br_clean($content) .'</div>';
});

add_shortcode('blog_sort_label', function($atts, $content = null) {
    return '<span class="blog-sort-label">'. esc_html($content) .'</span>';
});

add_shortcode('blog_sort_control', function($atts, $content = null) {
    // например: <select>...</select> или [woocommerce_ordering]
    return '<div class="blog-sort-control">'. br_clean($content) .'</div>';
});

add_shortcode('blog_view', function($atts, $content = null) {
    return '<div class="blog-view">'. br_clean($content) .'</div>';
});

add_shortcode('blog_view_btn_grid', function($atts, $content = null) {
    return '<button class="blog-view-btn is-active" type="button" data-view="grid" aria-label="Сетка"><img src="/wp-content/themes/door-theme/assets/images/catalog/grid.svg" alt="grid"></button>';
});

add_shortcode('blog_view_btn_list', function($atts, $content = null) {
    return '<button class="blog-view-btn" type="button" data-view="list" aria-label="Список"><img src="/wp-content/themes/door-theme/assets/images/catalog/list.svg" alt="list"></button>';
});

add_shortcode('blog_products', function($atts, $content = null) {
    return '<div class="blog-products">'. br_clean($content) .'</div>';
});

add_shortcode('articles_blog_container', function($atts, $content = null) {
    return '
        <div class="articles-card-blog-container">
            ' . br_clean($content) . '
        </div>         
    ';
});