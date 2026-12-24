<?php
/**
 * コラム一覧(固定ページ column)
 */
get_header();
$column_paged = max( 1, (int) get_query_var( 'paged' ) );
$column_query = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'category_name'       => 'column',
	'posts_per_page'      => 12,
	'paged'               => $column_paged,
	'ignore_sticky_posts' => true,
) );
?>
<div class="page-hero col-hero">
  <div class="label">COLUMN</div>
  <h1>コラム</h1>
  <p class="lead">ホームページ、検索、ブランディング。迷いやすい判断を、順番と理由から考えます。</p>
</div>
<section class="section"><div class="section-inner">
<div class="col-grid">
<?php while ( $column_query->have_posts() ) : $column_query->the_post(); ?>
  <a class="col-card" href="<?php the_permalink(); ?>">
    <?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); ?>
    <div class="col-card-body">
      <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
      <h2><?php the_title(); ?></h2>
      <span class="col-more">記事を読む →</span>
    </div>
  </a>
<?php endwhile; wp_reset_postdata(); ?>
</div>
<?php
$column_links = paginate_links( array(
	'base'      => trailingslashit( get_permalink() ) . 'page/%#%/',
	'format'    => '',
	'current'   => $column_paged,
	'total'     => $column_query->max_num_pages,
	'prev_text' => '前へ',
	'next_text' => '次へ',
) );
if ( $column_links ) echo '<nav class="col-pages" aria-label="コラムのページ">' . $column_links . '</nav>';
?>
</div></section>
<div class="cta-block">
<h2>まずは無料でご相談ください</h2>
<p>施策が決まっていない段階でも構いません。現状の整理からお手伝いします。</p>
<div class="cta-buttons">
<a class="btn-white" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">無料相談を申し込む</a>
<a class="btn-ghost" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">サービス一覧を見る</a>
</div>
</div>
<?php get_footer();
