
<?php get_header(); ?>
<main class="site-main container">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article <?php post_class('entry'); ?>>
      <h1 class="entry__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
      <div class="entry__content"><?php the_content(); ?></div>
    </article>



  <?php get_template_part('template_parts/popular_doors'); ?>  

  
  
  <?php endwhile; else: ?>
    <p><?php _e('Ничего не найдено.', 'door-theme'); ?></p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
