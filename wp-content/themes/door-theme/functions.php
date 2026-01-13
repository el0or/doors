<?php
if ( ! defined('ABSPATH') ) { exit; }

if ( ! defined('DOOR_VERSION') ) {
  define('DOOR_VERSION', wp_get_theme()->get('Version'));
}

add_action('after_setup_theme', function () {
    register_nav_menus([
        'header_top'        => 'Header: Верхнее меню',
        'header_mobile'     => 'Header: Мобильное меню',
        'header_catalog'    => 'Header: Каталог',
        'footer_catalog'    => 'Footer: Каталог',
        'footer_info'       => 'Footer: Информация',
    ]);
});


function advantages_swiper_assets() {

    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        [],
        null
    );

    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        [],
        null,
        true
    );

    wp_add_inline_script(
      'swiper-js',
      "
      let advantagesSwiper = null;

      function initAdvantagesSwiper() {
          const isMobile = window.innerWidth <= 768;
          const sliderEl = document.querySelector('.cards-cont.swiper');

          if (!sliderEl) return;

          if (isMobile && !advantagesSwiper) {
              advantagesSwiper = new Swiper(sliderEl, {
                  slidesPerView: 1.15,
                  spaceBetween: 16,
              });
          }

          if (!isMobile && advantagesSwiper) {
              advantagesSwiper.destroy(true, true);
              advantagesSwiper = null;
          }
      }

      document.addEventListener('DOMContentLoaded', initAdvantagesSwiper);
      window.addEventListener('resize', initAdvantagesSwiper);
      "
  );
}
add_action('wp_enqueue_scripts', 'advantages_swiper_assets');

require_once get_template_directory() . '/inc/shortcodes.php';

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

  wp_enqueue_script(
    'banner-slider', 
    get_template_directory_uri() . '/assets/js/banner-slider.js', 
    [],
    false,
    true
  );

   wp_enqueue_script(
      'company-video-player',
      get_template_directory_uri() . '/assets/js/video-player.js',
      [],
      '1.0.0',
      true
  );
  
    wp_enqueue_script(
      'services-slider',
      get_template_directory_uri() . '/assets/js/services-slider.js',
      [], 
      $slider_ver, 
      true
  );

  wp_enqueue_script(
      'articles-slider',
      get_template_directory_uri() . '/assets/js/articles-slider.js',
      ['swiper-js'],
      '1.0.0',
      true
  );

  wp_enqueue_script(
      'popular-doors-slider',
      get_template_directory_uri() . '/assets/js/popular-doors-slider.js',
      ['swiper-js'],
      '1.0.0',
      true
  );

  wp_enqueue_script(
      'burger',
      get_template_directory_uri() . '/assets/js/burger.js',
      [],
      '1.0.0',
      true
  );

    wp_enqueue_script(
        'door-page-reviews',
        get_stylesheet_directory_uri() . '/assets/js/door-page-reviews.js',
        [],
        '1.0.0',
        true
    );

    wp_enqueue_script(
        'door-page-tabs',
        get_stylesheet_directory_uri() . '/assets/js/door-page-tabs.js',
        [],
        '1.0.0',
        true
    );
    wp_enqueue_script(
        'product-gallery-js', 
        get_stylesheet_directory_uri() . '/assets/js/product-gallery.js',
        [], 
        '1.0.0', 
        true
    );
});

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
