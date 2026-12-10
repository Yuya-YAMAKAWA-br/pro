<?php get_header(); while ( have_posts() ) : the_post(); ?>
<div class="page-hero">
  <div class="label"><?php echo esc_html( 'PAGE' ); ?></div>
  <h1><?php the_title(); ?></h1>
</div>
<div class="wp-content"><?php the_content(); ?></div>
<?php endwhile; get_footer();
