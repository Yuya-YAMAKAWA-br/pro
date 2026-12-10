<?php get_header(); ?>
<div class="page-hero">
  <div class="label"><?php echo esc_html( '404 NOT FOUND' ); ?></div>
  <h1><?php echo 'ページが見つかりません'; ?></h1>
</div>
<div class="wp-content"><p>お探しのページは移動または削除された可能性があります。</p><p><a class="btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップへ戻る</a></p></div>
<?php get_footer();
