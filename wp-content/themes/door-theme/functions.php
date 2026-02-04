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
     wp_enqueue_script(
        'close-modal', 
        get_stylesheet_directory_uri() . '/assets/js/close-modal.js',
        [], 
        '1.0.0', 
        true
    );
    wp_enqueue_script(
        'phone-mask',
        get_template_directory_uri() . '/assets/js/phone-mask.js',
        [],
        '1.0.0',
        true
    );
    wp_enqueue_script(
        'cf7-submit-lock',
        get_template_directory_uri() . '/assets/js/cf7-submit-lock.js',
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

add_action( 'admin_menu', 'my_contacts_add_admin_page' );
function my_contacts_add_admin_page() {
    add_options_page(
        'Контактная информация',     // заголовок страницы
        'Контактная информация',     // пункт в меню "Настройки"
        'manage_options',            // права
        'my-contacts',               // slug страницы
        'my_contacts_page_html'      // функция вывода HTML
    );
}

// Регистрируем опцию my_contacts
add_action( 'admin_init', 'my_contacts_register_settings' );
function my_contacts_register_settings() {
    register_setting(
        'my_contacts_group',   // группа настроек (должна совпадать с settings_fields)
        'my_contacts',         // имя опции в БД
        'my_contacts_sanitize' 
    );
}

function my_contacts_page_html() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $options = get_option( 'my_contacts', [] );
    ?>
    <div class="wrap">
        <h1>Контактная информация</h1>

        <form method="post" action="options.php">
            <?php
            // выводит nonce + скрытые поля для группы my_contacts_group
            settings_fields( 'my_contacts_group' );
            ?>

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="my_phone1">Телефон</label></th>
                    <td>
                        <input type="text" id="my_phone1"
                               name="my_contacts[phone1]"
                               value="<?php echo esc_attr( $options['phone1'] ?? '' ); ?>"
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="my_email">E-mail</label></th>
                    <td>
                        <input type="email" id="my_email"
                               name="my_contacts[email]"
                               value="<?php echo esc_attr( $options['email'] ?? '' ); ?>"
                               class="regular-text">
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="my_address">Адрес</label></th>
                    <td>
                        <input type="text" id="my_address"
                               name="my_contacts[address]"
                               value="<?php echo esc_attr( $options['address'] ?? '' ); ?>"
                               class="regular-text">
                    </td>
                </tr>

                <tr>
                    <th scope="row"><label for="my_map">Ссылка на карту</label></th>
                    <td>
                        <input type="url" id="my_map"
                            name="my_contacts[map]"
                            value="<?php echo esc_attr( $options['map'] ?? '' ); ?>"
                            class="regular-text">
                        <p class="description">Вставьте ссылку на Яндекс.Карты или Google Maps</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="my_vk">VK</label></th>
                    <td>
                        <input type="url" id="my_vk"
                               name="my_contacts[vk]"
                               value="<?php echo esc_attr( $options['vk'] ?? '' ); ?>"
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="my_telegram">Telegram</label></th>
                    <td>
                        <input type="url" id="my_telegram"
                               name="my_contacts[telegram]"
                               value="<?php echo esc_attr( $options['telegram'] ?? '' ); ?>"
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="my_worktime">Время работы</label></th>
                    <td>
                        <input type="text" id="my_worktime"
                               name="my_contacts[worktime]"
                               value="<?php echo esc_attr( $options['worktime'] ?? '' ); ?>"
                               class="regular-text">
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
};

function my_contacts_sanitize( $input ) {
    $output = [];

    // телефон
    if ( isset( $input[ 'phone1' ] ) ) {
        $output[ 'phone1' ] = sanitize_text_field( $input[ 'phone1' ] );
    }

    // email
    if ( isset( $input['email'] ) ) {
        $output['email'] = sanitize_email( $input['email'] );
    }

    // адрес
    if ( isset( $input['address'] ) ) {
        $output['address'] = sanitize_text_field( $input['address'] );
    }

    if ( isset( $input['worktime'] ) ) {
        $output['worktime'] = sanitize_text_field( $input['worktime'] );
    }
    
    foreach ( [ 'vk', 'telegram', 'map' ] as $key ) {
        if ( isset( $input[ $key ] ) ) {
            $output[ $key ] = esc_url_raw( $input[ $key ] );
        }
    }
    return $output;
};


if ( ! function_exists( 'my_tel_href' ) ) {
    function my_tel_href( $number ) {
        $digits = preg_replace( '/\D+/', '', $number ?? '' );
        if ( $digits === '' ) {
            return '';
        }

        if ( strlen( $digits ) === 11 && $digits[0] === '8' ) {
            $digits = '7' . substr( $digits, 1 );
        }

        return '+' . $digits;
    }
};

function my_get_contacts() {
    static $cache = null; // чтобы не дергать базу много раз за запрос

    if ( $cache !== null ) {
        return $cache;
    }

    $contacts = get_option( 'my_contacts', [] ); // берём из wp_options

    $phone1 = $contacts['phone1']  ?? '8 (000) 000-00-00';

    $cache = [
        'phone1'       => $phone1,
        'phone1_href'  => my_tel_href( $phone1 ),
        'email'        => $contacts['email']    ?? '',
        'address'      => $contacts['address']  ?? 'Адрес',
        'vk'           => $contacts['vk']       ?? '#',
        'telegram'     => $contacts['telegram'] ?? '#',
        'map'          => $contacts['map']      ?? '#',
        'worktime'     => $contacts['worktime'] ?? '#',
    ];


    return $cache;
};

// маска
function add_modal_form_script() {
?>
    <script>
        (function () {

        function formatPhone(value) {
            let numbers = value.replace(/\D/g, '');
            if (numbers.length > 11) numbers = numbers.slice(0, 11);

            let result = '+7';
            if (numbers.length > 1) {
            result += ' (' + numbers.substring(1, 4);
            if (numbers.length >= 4) result += ') ' + numbers.substring(4, 7);
            if (numbers.length >= 7) result += '-' + numbers.substring(7, 9);
            if (numbers.length >= 9) result += '-' + numbers.substring(9, 11);
            }
            return result;
        }

        function initPhoneMask(form) {
            const phoneInput = form.querySelector('input[type="tel"].door-modal__input:not([data-mask-init])');
            if (!phoneInput) return;

            phoneInput.dataset.maskInit = 'true';

            phoneInput.addEventListener('beforeinput', function (e) {
            if (e.inputType === 'insertText' && !/^\d$/.test(e.data)) {
                e.preventDefault();
            }
            });

            phoneInput.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace') {
                e.preventDefault();
                let numbers = this.value.replace(/\D/g, '');
                numbers = numbers.slice(0, -1);
                this.value = formatPhone(numbers);
            }
            });

            phoneInput.addEventListener('input', function () {
            const numbers = this.value.replace(/\D/g, '');
            this.value = formatPhone(numbers);
            });

            phoneInput.addEventListener('focus', function () {
            if (!this.value) this.value = '+7 (';
            });

            phoneInput.addEventListener('blur', function () {
            if (this.value === '+7 (') this.value = '';
            });
        }

        function initCheckboxLock(form) {
            const checkbox = form.querySelector('input[name="consent-1"]:not([data-checkbox-init])');
            if (!checkbox) return;

            const submitButton = form.querySelector('.door-modal__submit, input[type="submit"], button[type="submit"]');
            if (!submitButton) return;

            checkbox.dataset.checkboxInit = 'true';

            function toggleButton() {
            if (checkbox.checked) {
                submitButton.disabled = false;
                submitButton.style.opacity = '1';
                submitButton.style.cursor = 'pointer';
                submitButton.classList.remove('disabled');
            } else {
                submitButton.disabled = true;
                submitButton.style.opacity = '0.5';
                submitButton.style.cursor = 'not-allowed';
                submitButton.classList.add('disabled');
            }
            }

            toggleButton();
            checkbox.addEventListener('change', toggleButton);
        }

        function initForms() {
            document.querySelectorAll('.wpcf7-form').forEach(form => {
            initPhoneMask(form);
            initCheckboxLock(form);
            });
        }

        initForms();

        const interval = setInterval(initForms, 150);

        setTimeout(() => clearInterval(interval), 10000);

        })();
    </script>
<?php
}
add_action('wp_footer', 'add_modal_form_script');