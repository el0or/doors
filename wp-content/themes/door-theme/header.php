<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>

<header class="section_header">
    <!-- Мобильный header -->
    <input type="checkbox" id="catalog-toggle" hidden />
    
    <div class="mobile-header">

        <input type="checkbox" id="burger-toggle" class="mobile-header__checkbox">

        <label class="mobile-header__burger" for="burger-toggle">
            <img src="wp-content/themes/door-theme/assets/images/header/Menu_Burger.svg" alt="Меню">
        </label>


        <nav class="mobile-dropdown">
            <a href="#" class="mobile-dropdown__item">Каталог</a>
            <a href="#" class="mobile-dropdown__item">Акции</a>
            <a href="#" class="mobile-dropdown__item">Услуги</a>
            <a href="#" class="mobile-dropdown__item">Доставка</a>
            <a href="#" class="mobile-dropdown__item">О компании</a>
            <a href="#" class="mobile-dropdown__item">Контакты</a>
            <a href="#" class="mobile-dropdown__item">Блог</a>
            <div class="header-icons__mobile mobile-dropdown__item">
                <button class="header-icon" data-title="Сравнение">
                    <img src="wp-content/themes/door-theme/assets/images/header/Comparison.svg" alt="Сравнение" />
                </button>
                <button class="header-icon" data-title="Избранное">
                    <img src="wp-content/themes/door-theme/assets/images/header/Favourites.svg" alt="Избранное" />
                </button>
                <button class="header-icon" data-title="Корзина">
                    <img src="wp-content/themes/door-theme/assets/images/header/Basket.svg" alt="Корзина" />
                </button>
                <button class="header-icon" data-title="Аккаунт">
                    <img src="wp-content/themes/door-theme/assets/images/header/Account.svg" alt="Аккаунт" />
                </button>
            </div>
            <div>
                <a href="#" class="mobile-telephone">8 (000) 000-00-00</a>
                <a href="#" class="mobile-telephone">Заказать звонок</a>
            </div>
            <form class="mobile-dropdown__item search-wrapper ">
                <input type="text" placeholder="Поиск">
                <button type="submit" class="search-btn">
                    <img src="wp-content/themes/door-theme/assets/images/header/Search.svg" alt="Поиск">
                </button>
            </form>
        </nav>
    </div>

    <!-- Верхняя панель -->
    <div class="header__top">
        <nav class="header-top-nav">
            <a href="#" class="header-top-nav__link">О компании</a>
            <a href="#" class="header-top-nav__link">Контакты</a>
            <a href="#" class="header-top-nav__link">Блог</a>
        </nav>

        <div class="header-top-right">
            <a href="tel:8 (000) 000-00-00" class="header-top-right__phone">
                8 (000) 000-00-00
            </a>
            <button class="header-top-right__callback-btn">
                Заказать звонок
            </button>
        </div>
    </div>

    <!-- Нижняя часть -->
    <div class="header__bottom">
        <div class="header-bottom-inner">

            <!-- Центральная навигация -->
            <nav class="header-main-nav">
                <label for="catalog-toggle"
                       class="header-main-nav__item header-main-nav__item--catalog">
                    Каталог
                </label>
                <a href="#" class="header-main-nav__item">Акции</a>
                <a href="#" class="header-main-nav__item">Доставка</a>
                <a href="#" class="header-main-nav__item">Оплата</a>
                <a href="#" class="header-main-nav__item">Установка</a>
            </nav>

            <!-- Поиск -->
            <form class="search-wrapper">
                <input type="text" placeholder="Поиск">
                <button type="submit" class="search-btn">
                    <img src="wp-content/themes/door-theme/assets/images/header/Search.svg" alt="Поиск">
                </button>
            </form>

            <!-- Иконки -->
            <div class="header-icons">
                <button class="header-icon" data-title="Сравнение">
                    <img src="wp-content/themes/door-theme/assets/images/header/Comparison.svg" alt="Сравнение" />
                </button>
                <button class="header-icon" data-title="Избранное">
                    <img src="wp-content/themes/door-theme/assets/images/header/Favourites.svg" alt="Избранное" />
                </button>
                <button class="header-icon" data-title="Корзина">
                    <img src="wp-content/themes/door-theme/assets/images/header/Basket.svg" alt="Корзина" />
                </button>
                <button class="header-icon" data-title="Аккаунт">
                    <img src="wp-content/themes/door-theme/assets/images/header/Account.svg" alt="Аккаунт" />
                </button>
            </div>

        </div>

        <!--Каталог (две колонки + разделительная линия) -->
        <div class="catalog-menu">
            <div class="catalog-menu__columns">

                <!-- Левая колонка -->
                <div class="catalog-menu__column catalog-menu__column--left">
                    <a href="#" class="catalog-menu__item catalog-menu__item--active">
                        основные
                    </a>

                    <a href="#" class="catalog-menu__item">
                        не основные
                    </a>
                </div>

                <!-- Правая колонка -->
                <div class="catalog-menu__column catalog-menu__column--right">
                    <a href="#" class="catalog-menu__item">
                        Входные двери для квартиры
                    </a>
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
</body>
</html>
