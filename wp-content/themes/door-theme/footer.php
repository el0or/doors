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
          <p><?php echo esc_html( $contacts['worktime'] ); ?></p>
          <div class="info phone">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/footer-phone.svg" alt="footer-phone" title="Телефон">
            <?php if ( ! empty( $contacts['phone1'] ) ) : ?>
              <a href="<?php echo esc_url( 'tel:' . $contacts['phone1_href'] ); ?>">
                <?php echo esc_html( $contacts['phone1'] ); ?>
              </a>
            <?php endif; ?>
          </div>
        </div>

        <div class="content">
          <p>Адрес клиники</p>
          <div class="info">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/footer-map-point.svg" alt="footer-map-point" title="Карта">
            <a href="<?php echo esc_url( $contacts['map'] ); ?>" target="_blank" rel="noopener">
              <?php echo esc_html( $contacts['address'] ); ?>
            </a>
          </div>
        </div>

        <div class="content">
          <p>Электронная почта</p>
          <div class="info">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/footer-mail.svg" alt="footer-mail" title="Почта">
            <?php if ( ! empty( $contacts['email'] ) ) : ?>
              <a href="<?php echo esc_url( 'mailto:' . $contacts['email'] ); ?>">
                <?php echo esc_html( $contacts['email'] ); ?>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="messenger">
        <p class="sub-title">СОЦИАЛЬНЫЕ СЕТИ</p>
        <div class="info">
          <a class="mess-link" href="<?php echo esc_url( $contacts['vk'] ); ?>" target="_blank" rel="noopener">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/footer/footer-VK.svg" alt="footer-VK" title="ВК">
          </a>
          <a class="mess-link" href="<?php echo esc_url( $contacts['telegram'] ); ?>" target="_blank" rel="noopener">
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
      <p>© 2026 ДверьПро. Все права защищены.</p>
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
