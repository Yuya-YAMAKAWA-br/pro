<?php
/**
 * コラムの記事(カテゴリー column の投稿)
 */
get_header();
while ( have_posts() ) : the_post(); ?>
<div class="page-hero col-hero col-hero-single">
  <div class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a> / <a href="<?php echo esc_url( home_url( '/column/' ) ); ?>">コラム</a></div>
  <h1><?php the_title(); ?></h1>
  <p class="col-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time> 株式会社ブレイディア</p>
</div>
<article class="col-article">
<?php if ( has_post_thumbnail() ) the_post_thumbnail( 'full', array( 'class' => 'col-eyecatch', 'alt' => '', 'loading' => 'eager' ) ); ?>
<div class="col-body"><?php the_content(); ?></div>
<p class="col-back"><a href="<?php echo esc_url( home_url( '/column/' ) ); ?>">← コラムの一覧へ</a></p>
</article>
<div class="cta-block">
<h2>まずは無料でご相談ください</h2>
<p>施策が決まっていない段階でも構いません。現状の整理からお手伝いします。</p>
<div class="cta-buttons">
<a class="btn-white" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">無料相談を申し込む</a>
<a class="btn-ghost" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">サービス一覧を見る</a>
</div>
</div>
<?php endwhile; get_footer();
