<?php
$contacts = my_get_contacts();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="section_header">
    <div class="mobile-header">
        <a class="logo" href="<?php echo esc_url( home_url('/') ); ?>" rel="home">
            DoorShop
            <p>Входные двери премиум качества</p>
        </a>
        <input type="checkbox" id="burger-toggle" class="mobile-header__checkbox">
        
        <label class="mobile-header__burger" for="burger-toggle">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Menu_Burger.svg" alt="Меню">
        </label>

        <nav class="mobile-dropdown">
            <?php
            wp_nav_menu([
                'theme_location' => 'header_mobile',
                'container'      => false,
                'menu_class'     => 'mobile-dropdown__list',
                'fallback_cb'    => false,
                'items_wrap'     => '%3$s',
                'link_class'     => 'mobile-dropdown__item',
            ]);
            ?>
            
            <div class="header-icons__mobile mobile-dropdown__item">
                <!-- <button class="header-icon" data-title="Сравнение">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Comparison.svg" alt="Сравнение" />
                </button> -->
                <button class="header-icon" data-title="Избранное">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Favourites.svg" alt="Избранное" />
                </button>
                <button class="header-icon" data-title="Корзина">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Basket.svg" alt="Корзина" />
                </button>
                <button class="header-icon" data-title="Аккаунт">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Account.svg" alt="Аккаунт" />
                </button>
            </div>
            
            <div class="mobile-contacts">
                <a class="mobile-telephone" href="<?php echo esc_url( 'tel:' . $contacts['phone1_href'] ); ?>">
                    <?php echo esc_html( $contacts['phone1'] ); ?>
                </a>
                <a href="#" class="mobile-callback" id="wow-modal-id-1">Заказать звонок</a>
            </div>
            
            <form class="mobile-search-wrapper mobile-dropdown__item">
                <input type="text" placeholder="Поиск">
                <button type="submit" class="search-btn">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Search.svg" alt="Поиск">
                </button>
            </form>
        </nav>
    </div>

    <div class="header__top">
        <nav class="header-top-nav">
            <?php
            wp_nav_menu([
                'theme_location' => 'header_top',
                'container'      => false,
                'menu_class'     => 'header-top-nav__list',
                'fallback_cb'    => false,
                'items_wrap'     => '%3$s',
                'link_class'     => 'header-top-nav__link',
            ]);
            ?>
        </nav>

        <div class="header-top-right">
            <a href="<?php echo esc_url( 'tel:' . $contacts['phone1_href'] ); ?>">
                <?php echo esc_html( $contacts['phone1'] ); ?>
              </a>
            <button class="header-top-right__callback-btn" id="wow-modal-id-1">Заказать звонок</button>
        </div>
    </div>

    <div class="header__bottom">
        <div class="header-bottom-inner">
            <a class="logo" href="<?php echo esc_url( home_url('/') ); ?>" rel="home">
                DoorShop
                <p>Входные двери премиум качества</p>
            </a>
            <div class="header-bottom-wrapper">
                <nav class="header-main-nav">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'header_catalog',
                        'container'      => false,
                        'menu_class'     => 'catalog-menu__list',
                        'fallback_cb'    => false,
                        'items_wrap'     => '%3$s',
                        'link_class'     => 'catalog-menu__item',
                    ]);
                    ?>
                </nav>

                <form class="search-wrapper">
                    <input type="text" placeholder="Поиск">
                    <button type="submit" class="search-btn">
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Search.svg" alt="Поиск">
                    </button>
                </form>

                <div class="header-icons">
                    <!-- <button class="header-icon" data-title="Сравнение">
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Comparison.svg" alt="Сравнение" />
                    </button> -->
                    <button class="header-icon" data-title="Избранное">
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Favourites.svg" alt="Избранное" />
                    </button>
                    <button class="header-icon" data-title="Корзина">
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Basket.svg" alt="Корзина" />
                    </button>
                    <button class="header-icon" data-title="Аккаунт">
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/header/Account.svg" alt="Аккаунт" />
                    </button>
                </div>
            </div>
        </div>

        <div class="catalog-menu">
            <div class="catalog-menu__columns">
                <div class="catalog-menu__column catalog-menu__column--left">
                    <a href="#" class="catalog-menu__item catalog-menu__item--active">основные</a>
                    <a href="#" class="catalog-menu__item">не основные</a>
                </div>
                <div class="catalog-menu__column catalog-menu__column--right">
                    <a href="#" class="catalog-menu__item">Входные двери для квартиры</a>
                    <a href="#" class="catalog-menu__item">Входные двери для дома</a>
                    <a href="#" class="catalog-menu__item">Металлические двери</a>
                    <a href="#" class="catalog-menu__item">Бронированные двери</a>
                    <a href="#" class="catalog-menu__item">Двери с терморазрывом</a>
                    <a href="#" class="catalog-menu__item">Двери с зеркалом</a>
                    <a href="#" class="catalog-menu__item">По цветам / покрытиям</a>
                </div>
            </div>
        </div>
    </div>
</header>
