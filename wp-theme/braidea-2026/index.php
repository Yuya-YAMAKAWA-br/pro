<?php get_header(); ?>
<div class="page-hero">
  <div class="label"><?php echo esc_html( 'NEWS' ); ?></div>
  <h1><?php echo is_home() ? 'お知らせ' : wp_kses_post( get_the_archive_title() ); ?></h1>
</div>
<ul class="post-list">
<?php while ( have_posts() ) : the_post(); ?>
  <li><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
<?php endwhile; ?>
</ul>
<div class="wp-content"><?php the_posts_pagination(); ?></div>
<?php get_footer();
