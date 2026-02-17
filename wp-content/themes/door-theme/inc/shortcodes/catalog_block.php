<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('catalog_page', function($atts, $content = null) {
    return '<section class="catalog-page">'. br_clean($content) .'</section>';
});

add_shortcode('catalog_header', function($atts, $content = null) {
    return '<div class="catalog-header">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_title', function($atts, $content = null) {
    return '<h1 class="catalog-title">'. esc_html($content) .'</h1>';
});

add_shortcode('catalog_found', function($atts, $content = null) {
    return '<p class="catalog-found">'. esc_html($content) .'</p>';
});

add_shortcode('catalog_body', function($atts, $content = null) {
    return '<div class="catalog-body">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_sidebar', function($atts, $content = null) {
    return '<aside class="catalog-sidebar">'. br_clean($content) .'</aside>';
});

add_shortcode('catalog_main', function($atts, $content = null) {
    return '<div class="catalog-main">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_filters', function($atts, $content = null) {
    return '<div class="catalog-filters">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_filters_head', function($atts, $content = null) {
    return '<div class="catalog-filters-head">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_filters_title', function($atts, $content = null) {
    return '<div class="catalog-filters-title">'. esc_html($content) .'</div>';
});

add_shortcode('catalog_filters_reset', function($atts, $content = null) {
    return '<button class="catalog-filters-reset" type="button">'. esc_html($content) .'</button>';
});

add_shortcode('catalog_filter_group', function($atts, $content = null) {
    return '<div class="catalog-filter">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_filter_title', function($atts, $content = null) {
    return '<button class="catalog-filter-title" type="button">'. esc_html($content) .'</button>';
});

add_shortcode('catalog_filter_body', function($atts, $content = null) {
    return '<div class="catalog-filter-body">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_toolbar', function($atts, $content = null) {
    return '<div class="catalog-toolbar">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_sort', function($atts, $content = null) {
    return '<div class="catalog-sort">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_sort_label', function($atts, $content = null) {
    return '<span class="catalog-sort-label">'. esc_html($content) .'</span>';
});

add_shortcode('catalog_sort_control', function($atts, $content = null) {
    // например: <select>...</select> или [woocommerce_ordering]
    return '<div class="catalog-sort-control">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_view', function($atts, $content = null) {
    return '<div class="catalog-view">'. br_clean($content) .'</div>';
});

add_shortcode('catalog_view_btn_grid', function($atts, $content = null) {
    return '<button class="catalog-view-btn is-active" type="button" data-view="grid" aria-label="Сетка"><img src="/wp-content/themes/door-theme/assets/images/catalog/grid.svg" alt="grid"></button>';
});

add_shortcode('catalog_view_btn_list', function($atts, $content = null) {
    return '<button class="catalog-view-btn" type="button" data-view="list" aria-label="Список"><img src="/wp-content/themes/door-theme/assets/images/catalog/list.svg" alt="list"></button>';
});

add_shortcode('catalog_products', function($atts, $content = null) {
    return '<div class="catalog-products">'. br_clean($content) .'</div>';
});
