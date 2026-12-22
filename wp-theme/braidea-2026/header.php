<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header" id="site-header"><a aria-label="BRAIDEA トップへ" class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><svg aria-hidden="true" class="logo-mark" viewbox="0 0 32 32"><path d="M4 8c8 0 8 16 16 16h8" fill="none" stroke="#345B8C" stroke-linecap="round" stroke-width="2.4"></path><path d="M4 24c8 0 8-16 16-16h8" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2.4"></path><circle cx="28" cy="16" fill="#F97316" r="2.6"></circle></svg><span>BRAIDEA</span></a><button aria-controls="site-nav" aria-expanded="false" aria-label="メニューを開く" class="nav-toggle"><span></span><span></span><span></span></button><nav aria-label="メインメニュー" class="site-nav" id="site-nav"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">サービス</a><?php if ( function_exists( 'braidea_cases_public' ) && braidea_cases_public() ) : ?><a href="<?php echo esc_url( home_url( '/cases/' ) ); ?>">導入事例</a><?php endif; ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>#flow">ご支援の流れ</a><a href="<?php echo esc_url( home_url( '/download/' ) ); ?>">資料ダウンロード</a><a href="<?php echo esc_url( home_url( '/company/' ) ); ?>">会社情報</a><a class="nav-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせ</a></nav></header>
