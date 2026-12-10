<?php get_header(); while ( have_posts() ) : the_post(); ?>
<div class="page-hero">
  <div class="label"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></div>
  <h1><?php the_title(); ?></h1>
</div>
<article class="wp-content"><?php the_content(); ?></article>
<?php endwhile; get_footer();
