<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('company_video_only', function($atts, $content = null) {
    ob_start(); ?>
    <section class="company-video-only">
        <div class="company-video-only__container">
            <?php echo do_shortcode($content); ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
});
