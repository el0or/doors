<?php
/*
*Template name: политика конфиденциальности
*/
?>

<?php get_header(); ?>

<div class="site-main">
    <div class="container-politic">
            <?php if (have_posts()) {
                while (have_posts()) {
                    the_post();
                    the_content();
                }
            } ?>
    </div>
</div>

<?php get_footer(); ?>