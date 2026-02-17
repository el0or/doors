<?php
if ( ! defined('ABSPATH') ) { exit; }

add_shortcode('delivery_header', function($atts, $content = null) {
    return '<div class="delivery-header">'. br_clean($content) .'</div>';
});

add_shortcode('delivery_title', function($atts, $content = null) {
    return '<h1 class="delivery-title">'. esc_html($content) .'</h1>';
});

add_shortcode('delivery_subtitle', function($atts, $content = null) {
    return '<p class="delivery-subtitle">'. esc_html($content) .'</p>';
});

add_shortcode('info_block', function($atts, $content = null) {
    return '<section class="info-block">'. br_clean($content) .'</section>';
});

add_shortcode('info_section', function($atts, $content = null) {
    return '<div class="info-section">'. br_clean($content) .'</div>';
});

add_shortcode('info_section_head', function($atts, $content = null) {
    return '<div class="info-section__head">'. br_clean($content) .'</div>';
});

add_shortcode('info_icon', function($atts, $content = null) {
    return '<div class="info-icon"><img src="'. esc_url($content) .'" alt=""></div>';
});

add_shortcode('info_title', function($atts, $content = null) {
    return '<h2 class="info-title">'. esc_html($content) .'</h2>';
});

add_shortcode('info_body', function($atts, $content = null) {
    return '<div class="info-section__body">'. br_clean($content) .'</div>';
});

add_shortcode('info_card', function($atts, $content = null) {
    return '<div class="info-card">'. br_clean($content) .'</div>';
});

add_shortcode('info_card_big', function($atts, $content = null) {
    return '<div class="info-card">'. br_clean($content) .'</div>';
});

add_shortcode('info_card_title', function($atts, $content = null) {
    return '<div class="info-card__title">'. esc_html($content) .'</div>';
});

add_shortcode('info_text', function($atts, $content = null) {
    return '<p class="info-text">'. br_clean($content) .'</p>';
});

add_shortcode('info_middle_title', function($atts, $content = null) {
    return '<h3 class="info-middle-title">'. br_clean($content) .'</h3>';
});

add_shortcode('info_list', function($atts, $content = null) {
    return '<ul class="info-list">'. br_clean($content) .'</ul>';
});

add_shortcode('info_li', function($atts, $content = null) {
    return '<li class="info-li">'. br_clean($content) .'</li>';
});

add_shortcode('info_list_out', function($atts, $content = null) {
    return '<ul class="info-list-out">'. br_clean($content) .'</ul>';
});

add_shortcode('info_li_out', function($atts, $content = null) {
    return '<li class="info-li-out">'. br_clean($content) .'</li>';
});

add_shortcode('info_check', function($atts, $content = null) {
    return '<img class="info-check" src="'. esc_url($content) .'" alt="">';
});

add_shortcode('info_grid_2', function($atts, $content = null) {
    return '<div class="info-grid info-grid--2">'. br_clean($content) .'</div>';
});

add_shortcode('info_grid_3', function($atts, $content = null) {
    return '<div class="info-grid info-grid--3">'. br_clean($content) .'</div>';
});

add_shortcode('info_grid_3_field', function($atts, $content = null) {
    return '<div class="info-grid info-grid--3-field">'. br_clean($content) .'</div>';
});

add_shortcode('info_badges', function($atts, $content = null) {
    return '<div class="info-badges">'. br_clean($content) .'</div>';
});

add_shortcode('info_badge', function($atts, $content = null) {
    return '<span class="info-badge">'. esc_html($content) .'</span>';
});

add_shortcode('info_note', function($atts, $content = null) {
    return '<div class="info-note">'. br_clean($content) .'</div>';
});

add_shortcode('info_note_title', function($atts, $content = null) {
    return '<div class="info-note__title">'. esc_html($content) .'</div>';
});

add_shortcode('info_note_text', function($atts, $content = null) {
    return '<div class="info-note__text">'. br_clean($content) .'</div>';
});

add_shortcode('info_divider', function($atts, $content = null) {
    return '<div class="info-divider"></div>';
});

function my_parse_yandex_constructor_id( $map_value ) {
    $map_value = trim((string)$map_value);

    if ($map_value === '' || $map_value === '#') return '';

    // um=constructor%3AID
    if (preg_match('~constructor%3A([a-zA-Z0-9_-]+)~', $map_value, $m)) return $m[1];

    // constructor:ID
    if (preg_match('~constructor:([a-zA-Z0-9_-]+)~', $map_value, $m)) return $m[1];

    // иначе считаем что это ID
    if (preg_match('~^[a-zA-Z0-9_-]+$~', $map_value)) return $map_value;

    return '';
}

add_shortcode('contacts_section', function($atts, $content = null) {
    $c = my_get_contacts();

    $phone_text = $c['phone1'] ?? '';
    $phone_href = $c['phone1_href'] ?? '';
    $email      = $c['email'] ?? '';
    $address    = $c['address'] ?? '';
    $worktime   = $c['worktime'] ?? 'Ежедневно, круглосуточно';

    $constructor_id = my_parse_yandex_constructor_id($c['map'] ?? '');

    ob_start(); ?>
    <div class="info-section info-section--contacts">
        <div class="info-section__body">
            <div class="info-grid info-grid--2 info-grid--contacts">
                <div class="info-card info-card--contacts">
                    <div class="info-card__title">Телефон</div>
                    <?php if ($phone_text): ?>
                        <p class="info-text info-text--contacts">
                            <a class="info-link" href="<?php echo esc_url($phone_href ?: '#'); ?>">
                                <?php echo esc_html($phone_text); ?>
                            </a>
                        </p>
                    <?php else: ?>
                        <p class="info-text info-text--contacts">—</p>
                    <?php endif; ?>

                    <div class="info-card__title">Адрес</div>
                    <p class="info-text info-text--contacts"><?php echo esc_html($address ?: '—'); ?></p>

                    <div class="info-card__title">Электронная почта</div>
                    <?php if ($email): ?>
                        <p class="info-text info-text--contacts">
                            <a class="info-link" href="<?php echo esc_url('mailto:' . $email); ?>">
                                <?php echo esc_html($email); ?>
                            </a>
                        </p>
                    <?php else: ?>
                        <p class="info-text info-text--contacts">—</p>
                    <?php endif; ?>

                    <div class="info-card__title">График работы</div>
                    <p class="info-text info-text--contacts"><?php echo esc_html($worktime ?: '—'); ?></p>
                </div>

                <div class="info-card info-card--map">
                    <div class="info-map">
                        <?php if ($constructor_id): ?>
                            <div class="info-map__inner">
                                <script
                                    type="text/javascript"
                                    charset="utf-8"
                                    async
                                    src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A<?php echo rawurlencode($constructor_id); ?>&width=100%25&height=100%25&lang=ru_RU&scroll=false">
                                </script>
                            </div>
                        <?php else: ?>
                            <div class="info-map__inner info-map__inner--empty">
                                Карта не настроена (добавьте constructor ID в контактах).
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
});

