<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('company_block', function($atts, $content = null) {

    ob_start();
    ?>
    <div class="company-video-block">
        <div class="company-video-block__container">
            <?php echo br_clean($content); ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('company_content', function($atts, $content = null) {
    ob_start();
    ?>
    <div class="company-video-block__content">
        <?php echo do_shortcode($content); ?>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('company_title', function($atts, $content = null) {
    $atts = shortcode_atts([
        'tag' => 'h2',
        'color' => '',
        'size' => '',
    ], $atts);
    
    $style_parts = [];
    if (!empty($atts['color'])) {
        $style_parts[] = 'color: ' . esc_attr($atts['color']);
    }
    if (!empty($atts['size'])) {
        $style_parts[] = 'font-size: ' . esc_attr($atts['size']);
    }
    
    $style = !empty($style_parts) ? ' style="' . implode('; ', $style_parts) . '"' : '';
    $tag = in_array($atts['tag'], ['h1', 'h2', 'h3', 'h4', 'h5', 'h6']) ? $atts['tag'] : 'h2';
    
    return sprintf(
        '<%1$s class="company-video-block__title"%2$s>%3$s</%1$s>',
        $tag,
        $style,
        wp_kses_post($content)
    );
});

add_shortcode('company_subtitle', function($atts, $content = null) {
    $atts = shortcode_atts([
        'color' => '',
        'size' => '',
    ], $atts);
    
    $style_parts = [];
    if (!empty($atts['color'])) {
        $style_parts[] = 'color: ' . esc_attr($atts['color']);
    }
    if (!empty($atts['size'])) {
        $style_parts[] = 'font-size: ' . esc_attr($atts['size']);
    }
    
    $style = !empty($style_parts) ? ' style="' . implode('; ', $style_parts) . '"' : '';
    
    return sprintf(
        '<p class="company-video-block__subtitle"%s>%s</p>',
        $style,
        wp_kses_post($content)
    );
});

add_shortcode('company_text', function($atts, $content = null) {
    $atts = shortcode_atts([
        'color' => '',
        'size' => '',
    ], $atts);
    
    $style_parts = [];
    if (!empty($atts['color'])) {
        $style_parts[] = 'color: ' . esc_attr($atts['color']);
    }
    if (!empty($atts['size'])) {
        $style_parts[] = 'font-size: ' . esc_attr($atts['size']);
    }
    
    $style = !empty($style_parts) ? ' style="' . implode('; ', $style_parts) . '"' : '';
    
    return sprintf(
        '<div class="company-video-block__description"%s>%s</div>',
        $style,
        wpautop(wp_kses_post($content))
    );
});

add_shortcode('company_button', function($atts, $content = null) {
    $atts = shortcode_atts([
        'link' => '#',
        'target' => '_self',
        'bg_color' => '',
        'text_color' => '',
        'border_color' => '',
        'style' => 'outline',
    ], $atts);
    
    $style_parts = [];
    if (!empty($atts['bg_color'])) {
        $style_parts[] = 'background-color: ' . esc_attr($atts['bg_color']);
    }
    if (!empty($atts['text_color'])) {
        $style_parts[] = 'color: ' . esc_attr($atts['text_color']);
    }
    if (!empty($atts['border_color'])) {
        $style_parts[] = 'border-color: ' . esc_attr($atts['border_color']);
    }
    
    $style = !empty($style_parts) ? ' style="' . implode('; ', $style_parts) . '"' : '';
    $target = in_array($atts['target'], ['_blank', '_self', '_parent', '_top']) ? $atts['target'] : '_self';
    $class = 'company-video-block__button';
    
    if ($atts['style'] === 'filled') {
        $class .= ' company-video-block__button--filled';
    }
    
    return sprintf(
        '<a href="%s" class="%s" target="%s"%s>%s</a>',
        esc_url($atts['link']),
        esc_attr($class),
        esc_attr($target),
        $style,
        esc_html($content)
    );
});

add_shortcode('company_video', function($atts) {
    $atts = shortcode_atts([
        'url' => '',
        'poster' => '',
        'autoplay' => 'false',
        'loop' => 'false',
        'muted' => 'false',
        'controls' => 'true',
    ], $atts);
    
    if (empty($atts['url'])) {
        return '<div class="company-video-block__media"><p>Добавьте URL видео</p></div>';
    }
    
    $video_atts = ['class="company-video-block__video"', 'playsinline'];
    
    if ($atts['controls'] === 'true') {
        $video_atts[] = 'controls';
    }
    if ($atts['autoplay'] === 'true') {
        $video_atts[] = 'autoplay';
    }
    if ($atts['loop'] === 'true') {
        $video_atts[] = 'loop';
    }
    if ($atts['muted'] === 'true') {
        $video_atts[] = 'muted';
    }
    
    $poster_attr = !empty($atts['poster']) ? sprintf('poster="%s"', esc_url($atts['poster'])) : '';
    
    ob_start();
    ?>
    <div class="company-video-block__media">
        <video <?php echo implode(' ', $video_atts); ?> <?php echo $poster_attr; ?>>
            <source src="<?php echo esc_url($atts['url']); ?>" type="video/mp4">
            Ваш браузер не поддерживает видео.
        </video>
        <button class="company-video-block__play-button" aria-label="Воспроизвести видео">
            <svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
                <circle cx="40" cy="40" r="38" stroke="currentColor" stroke-width="2" fill="none"/>
                <path d="M32 25 L55 40 L32 55 Z" fill="currentColor"/>
            </svg>
        </button>
    </div>
    <?php
    return ob_get_clean();
});
