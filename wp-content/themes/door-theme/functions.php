<?php
if ( ! defined('ABSPATH') ) { exit; }

if ( ! defined('DOOR_VERSION') ) {
  define('DOOR_VERSION', wp_get_theme()->get('Version'));
}

add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', ['search-form','gallery','caption','comment-list','comment-form']);
  register_nav_menus([
    'primary' => __('Primary Menu', 'door'),

    'catalog' => __('Сatalog', 'door'),
    'info'    => __('Info', 'door')
  ]);
});

add_action('wp_enqueue_scripts', function () {
  $dist_css = get_stylesheet_directory() . '/assets/css/main.css';
  $dist_js  = get_stylesheet_directory_uri() . '/assets/js/main.js';
  $slider_js = get_stylesheet_directory() . '/assets/js/slider-cust-rew.js';

  $css_ver = file_exists($dist_css) ? filemtime($dist_css) : DOOR_VERSION;
  wp_enqueue_style('door-styles', get_stylesheet_directory_uri() . '/assets/css/main.css', [], $css_ver);

  wp_enqueue_script('door-main', $dist_js, [], DOOR_VERSION, true);

  $slider_ver = file_exists($slider_js) ? filemtime($slider_js) : DOOR_VERSION;
  wp_enqueue_script(
    'customer-reviews-slider', 
    get_stylesheet_directory_uri() . '/assets/js/slider-cust-rew.js', 
    [], 
    $slider_ver, 
    true
  );  
});

require_once get_template_directory() . '/inc/shortcodes.php';

function rmn_custom_mime_types( $mimes ) {
    // Новый mime тип
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'rmn_custom_mime_types' );
// Footer menu styles
add_filter('nav_menu_link_attributes', function($atts, $item, $args) {
    if (isset($args->theme_location) && in_array($args->theme_location, ['catalog', 'info'])) {
        $atts['class'] = isset($atts['class']) ? $atts['class'] . ' mid-link' : 'mid-link';
    }
    return $atts;
}, 10, 3);

require_once get_template_directory() . '/inc/shortcodes.php';
