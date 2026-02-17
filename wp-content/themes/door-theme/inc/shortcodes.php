<?php
if ( ! defined('ABSPATH') ) { exit; }

require_once get_template_directory() . '/inc/shortcodes/main_banner.php';
require_once get_template_directory() . '/inc/shortcodes/our_advantages.php';
require_once get_template_directory() . '/inc/shortcodes/popular_doors.php';
require_once get_template_directory() . '/inc/shortcodes/video_block.php';
require_once get_template_directory() . '/inc/shortcodes/our_services.php';
require_once get_template_directory() . '/inc/shortcodes/articles_block.php';
require_once get_template_directory() . '/inc/shortcodes/customer_reviews.php';
require_once get_template_directory() . '/inc/shortcodes/product_card.php';
require_once get_template_directory() . '/inc/shortcodes/door_tabs.php';
require_once get_template_directory() . '/inc/shortcodes/doorPage_video.php';
require_once get_template_directory() . '/inc/shortcodes/contact_block.php';
require_once get_template_directory() . '/inc/shortcodes/catalog_block.php';
require_once get_template_directory() . '/inc/shortcodes/pagination.php';
require_once get_template_directory() . '/inc/shortcodes/about_doors.php';
require_once get_template_directory() . '/inc/shortcodes/doorPage_cards.php';
require_once get_template_directory() . '/inc/shortcodes/blog.php';
require_once get_template_directory() . '/inc/shortcodes/article_page.php';
require_once get_template_directory() . '/inc/shortcodes/delivery.php';
require_once get_template_directory() . '/inc/shortcodes/modal_window.php';

/**
 * Пример: [door_info text="Привет"]
 * Выведет безопасный блок с текстом и названием сайта.
 * Подробнее о шорткодах: https://wp-kama.ru/handbook/codex/shortcodes
*/
add_shortcode('door_info', function ($atts = [], $content = null) {
  $atts = shortcode_atts([
    'text' => ''
  ], $atts, 'door_info');

  $site = get_bloginfo('name');
  $text = wp_kses_post($atts['text']);

  ob_start(); ?>
  <div class="door-info">
    <strong class="door-info__title"><?php echo esc_html($site); ?></strong>
    <?php if ($text): ?>
      <p class="door-info__text"><?php echo $text; ?></p>
    <?php endif; ?>
  </div>
  <?php return ob_get_clean();
});

function br_clean($content) {
    $content = do_shortcode($content);
    $content = preg_replace('/<br\s*\/?>/i', '', $content);
    return trim($content);
}