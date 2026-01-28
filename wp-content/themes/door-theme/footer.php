<?php
$contacts = my_get_contacts();
?>

<footer class="section-footer">
  <div class="top-footer">
    <div class="container left">
      <h2 class="title">Логотип</h2>
      
      <h3 class="sub-title">КОНТАКТЫ</h3>

      <div class="trio-content">
        <div class="content">
          <p>Ежедневно, круглосуточно</p>
          <div class="info phone">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/footer-phone.svg" alt="footer-phone" title="Телефон">
            <span>8 (800) 123-45-67</span>
          </div>
        </div>

        <div class="content">
          <p>Адрес клиники</p>
          <div class="info">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/footer-map-point.svg" alt="footer-map-point" title="Карта">
            <a href="https://yandex.ru/maps/geo/moskva/53166393/?ll=37.617880%2C55.755488&source=serp_navig&z=18" target="_blank">г. Москва, ул. Примерная, д. 123</a>
          </div>
        </div>

        <div class="content">
          <p>Электронная почта</p>
          <div class="info">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/footer-mail.svg" alt="footer-mail" title="Почта">
            <a>mail@mail.ru</a>
          </div>
        </div>
      </div>

      <div class="messenger">
        <p class="sub-title">СОЦИАЛЬНЫЕ СЕТИ</p>
        <div class="info">
          <a class="mess-link" href="https://vk.com/">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/footer-VK.svg" alt="footer-VK" title="ВК">
          </a>
          <a class="mess-link" href="https://web.telegram.org/">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/footer-TG.svg" alt="footer-TG" title="ТГ">
          </a>
        </div>
      </div>
    </div>

    <div class="container mid">
        <h3 class="middle-sub-title cat-pad">Каталог</h3>

        <?php
        wp_nav_menu([
            'theme_location' => 'footer_catalog',
            'menu_class'     => 'mid-content',
            'container'      => false,
            'fallback_cb'    => false,
        ]);
        ?>
    </div>

    <div class="container mid mid-media">
        <h3 class="middle-sub-title inf-mar">Информация</h3>

        <?php
        wp_nav_menu([
            'theme_location' => 'footer_info',
            'menu_class'     => 'mid-content',
            'container'      => false,
            'fallback_cb'    => false,
        ]);
        ?>
    </div>

    <div class="container right">
    <form class="search-container">
        <input type="search" placeholder="Поиск по сайту">
        <div class="search-icon"></div>
    </form>

      <div class="pay-container">
        <h3 class="sub-title media-center">онлайн оплата услуг</h3>
        <div class="cards">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/master.svg" alt="master" title="MasterCard">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/visa.svg" alt="visa" title="VISA">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/mir.svg" alt="mir" title="МИР">
        </div>
        <h3 class="sub-title">наличными</h3>
      </div>

      <div class="rating"> 
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/zaglushka.svg" alt="zaglushka">
      </div>
    </div>
  </div>

  <div class="bottom-footer">
    <div class="bottom-footer-left">
      <p>© 2024 ДверьПро. Все права защищены.</p>
      <p>ИНН: 1234567890 | ОГРН: 1234567890123</p>
    </div>
    <div class="bottom-footer-right">
      <a href="<?php echo esc_url( home_url('/privacy-policy/') ); ?>">Политика конфиденциальности</a>
      <a href="<?php echo esc_url( home_url('/user-agreement/') ); ?>">Пользовательское соглашение</a>
    </div>
  </div>

</footer>
<?php wp_footer(); ?>
</body>
</html>
