<?php
/**
 * BRAIDEA 2026 theme
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'BRAIDEA_VER', '1.0.9' );
/** お問い合わせ用 MW WP Form のフォーム識別子（2026リニューアル用フォーム） */
if ( ! defined( 'BRAIDEA_FORM_KEY' ) ) define( 'BRAIDEA_FORM_KEY', '202' );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

/** 現在ページに対応する静的版ページ名 */
function braidea_page_key() {
	if ( is_front_page() ) return 'index';
	$map = array(
		'front' => 'index',
		'services' => 'services',
		'marketing' => 'service-01-marketing',
		'digital' => 'service-02-digital',
		'seo' => 'service-03-seo',
		'lpo' => 'service-04-lpo',
		'content-marketing' => 'service-05-content',
		'sns' => 'service-06-sns',
		'email-marketing' => 'service-07-email',
		'inhouse' => 'service-08-inhouse',
		'sales' => 'service-09-sales',
		'branding' => 'service-10-branding',
		'cases' => 'cases',
		'smartphone-howto' => 'case-smartphone-howto',
		'incident-handbook' => 'case-incident-handbook',
		'download' => 'download',
		'company' => 'company',
		'contact' => 'contact',
		'contact-confirm' => 'contact',
		'contact-error' => 'contact',
		'contact-thanks' => 'contact'
	);
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $map[ $slug ] ) ) return $map[ $slug ];
	}
	return '';
}

/** 導入事例の一覧（固定ページ cases）が公開されているか */
function braidea_cases_public() {
	$page = get_page_by_path( 'cases' );
	return $page && 'publish' === get_post_status( $page );
}

/** サービスページ: 固定ページ本文が入っていれば、テンプレートの静的本文の代わりに表示する */
function braidea_use_page_body() {
	if ( ! is_page() ) return false;
	if ( strpos( braidea_page_key(), 'service-' ) !== 0 ) return false;
	return trim( (string) get_post_field( 'post_content', get_queried_object_id() ) ) !== '';
}
add_action( 'wp', function () {
	if ( braidea_use_page_body() ) {
		remove_filter( 'the_content', 'wpautop' );
		remove_filter( 'the_content', 'wptexturize' );
	}
} );

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'braidea-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Noto+Sans+JP:wght@400;500;700&display=swap', array(), null );
	wp_enqueue_style( 'braidea-base', $uri . '/assets/css/base.css', array(), BRAIDEA_VER );
	$deps = array( 'braidea-base' );
	$key = braidea_page_key();
	if ( $key && file_exists( get_template_directory() . '/assets/css/pages/' . $key . '.css' ) ) {
		wp_enqueue_style( 'braidea-page', $uri . '/assets/css/pages/' . $key . '.css', $deps, BRAIDEA_VER );
		$deps[] = 'braidea-page';
	}
	wp_enqueue_style( 'braidea-theme', $uri . '/assets/css/theme.css', $deps, BRAIDEA_VER );
	wp_enqueue_style( 'braidea-style', get_stylesheet_uri(), array( 'braidea-theme' ), BRAIDEA_VER );
	wp_enqueue_script( 'braidea-main', $uri . '/assets/js/main.js', array(), BRAIDEA_VER, true );
} );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<meta name="theme-color" content="#151E32">' . "\n";
	// ファビコン（管理画面でサイトアイコンが設定されていればそちらを優先）
	if ( ! has_site_icon() ) {
		$fav = get_theme_file_uri( 'assets/favicon' );
		echo '<link rel="icon" href="' . esc_url( $fav . '/favicon.ico' ) . '" sizes="48x48">' . "\n";
		echo '<link rel="icon" href="' . esc_url( $fav . '/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $fav . '/apple-touch-icon.png' ) . '">' . "\n";
	}
	// 旧ひな型のページは検索除外
	if ( is_page( 'case-detail' ) ) echo '<meta name="robots" content="noindex">' . "\n";
}, 1 );

/** /favicon.ico への直接アクセスも WordPress の既定アイコンではなくブランドのアイコンを返す */
add_action( 'do_favicon', function () {
	if ( has_site_icon() ) return;
	wp_safe_redirect( get_theme_file_uri( 'assets/favicon/favicon.ico' ), 301 );
	exit;
}, 1 );

add_filter( 'body_class', function ( $classes ) {
	if ( is_front_page() ) $classes[] = 'is-top';
	return $classes;
} );

/** wp_body_open は WP 5.2 以降。5.1 でも動くように補う */
if ( ! function_exists( 'wp_body_open' ) ) {
	function wp_body_open() { do_action( 'wp_body_open' ); }
}
