<?php
if (!defined('ABSPATH')) { exit; }

add_shortcode('services_title', function($atts, $content = null) {
    $atts = shortcode_atts([
        'tag' => 'h2',
    ], $atts);
    
    $tag = in_array($atts['tag'], ['h1', 'h2', 'h3', 'h4']) ? $atts['tag'] : 'h2';
    
    return sprintf(
        '<%s class="services-section__title">%s</%s>',
        $tag,
        esc_html($content),
        $tag
    );
});

add_shortcode('screen_services', function($atts, $content = null) {
    $atts = shortcode_atts([
        'bg_color' => '',
    ], $atts);
    
    $style = !empty($atts['bg_color']) ? sprintf(' style="background-color: %s"', esc_attr($atts['bg_color'])) : '';
    
    return sprintf(
        '<section class="services-section"%s><div class="services-container">%s</div></section>',
        $style,
        br_clean($content)
    );
});

add_shortcode('services_cards', function($atts, $content = null) {
    static $instance = 0;
    $instance++;
    
    ob_start();
    ?>
    <div class="services-cards-wrapper">
        <div class="services-cards swiper swiper-services-<?php echo $instance; ?>">
            <div class="swiper-wrapper">
                <?php echo br_clean($content); ?>
            </div>
        </div>
        
        <div class="services-navigation">
            <button class="services-arrow services-arrow-prev" aria-label="Предыдущий слайд">
                <img src="/wp-content/themes/door-theme/assets/images/customer-reviews/Arrow-left.svg" alt="previus slide">
            </button>
            
            <button class="services-arrow services-arrow-next" aria-label="Следующий слайд">
                <img src="/wp-content/themes/door-theme/assets/images/customer-reviews/Arrow-right.svg" alt="next slide">
            </button>
        </div>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('service_card', function($atts, $content = null) {
    $atts = shortcode_atts([
        'icon' => '',
        'title' => '',
        'description' => '',
        'price' => '',
        'button_text' => 'УЗНАТЬ ПОДРОБНЕЕ',
        'button_link' => '#',
    ], $atts);
    
    ob_start();
    ?>
    <div class="services-card swiper-slide">
        <?php if (!empty($atts['icon'])): ?>
            <div class="services-card__icon">
                <img src="<?php echo esc_url($atts['icon']); ?>" alt="<?php echo esc_attr($atts['title']); ?>">
            </div>
        <?php endif; ?>
        
        <?php if (!empty($atts['title'])): ?>
            <h3 class="services-card__title"><?php echo esc_html($atts['title']); ?></h3>
        <?php endif; ?>
        
        <?php if (!empty($atts['description'])): ?>
            <p class="services-card__description"><?php echo wp_kses_post($atts['description']); ?></p>
        <?php endif; ?>
        
        <?php if (!empty($atts['price'])): ?>
            <p class="services-card__price">
                <span class="services-card__price-from">от</span>
                <span class="services-card__price-value"><?php echo esc_html($atts['price']); ?></span>
            </p>
        <?php endif; ?>
        
        <?php if (!empty($atts['button_text'])): ?>
            <a href="<?php echo esc_url($atts['button_link']); ?>" class="services-card__button">
                <?php echo esc_html($atts['button_text']); ?>
            </a>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
});


