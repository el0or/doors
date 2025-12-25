
<?php get_header(); ?>
<main class="site-main container">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>



  <?php get_template_part('template_parts/popular_doors'); ?> 

  <?php get_template_part('template_parts/our_advantages'); ?>  
  
  <?php get_template_part('template_parts/customer_reviews'); ?>  



  <?php endwhile; else: ?>
    <p><?php _e('Ничего не найдено.', 'door-theme'); ?></p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
