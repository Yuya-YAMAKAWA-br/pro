<?php
/**
 * コラム: カテゴリー「column」の投稿を、専用の見た目と一覧ページ(固定ページ column)で表示する。
 * それ以外の投稿(過去の実績記事など)の表示は変えない。
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'BRAIDEA_COLUMN_VER', '1.0.0' );

function braidea_is_column_post() {
	return is_singular( 'post' ) && has_category( 'column', get_queried_object_id() );
}

add_filter( 'single_template', function ( $template ) {
	if ( ! braidea_is_column_post() ) return $template;
	$column = locate_template( 'single-column.php' );
	return $column ? $column : $template;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_page( 'column' ) && ! braidea_is_column_post() ) return;
	wp_enqueue_style( 'braidea-column', get_template_directory_uri() . '/assets/css/column.css', array( 'braidea-style' ), BRAIDEA_COLUMN_VER );
}, 20 );

/** 一覧は固定ページ /column/ にまとめる */
add_action( 'template_redirect', function () {
	if ( is_category( 'column' ) && get_page_by_path( 'column' ) ) {
		wp_safe_redirect( home_url( '/column/' ), 301 );
		exit;
	}
} );

/** 検索結果の説明文とSNS用の情報。説明文は「抜粋」を使う */
add_action( 'wp_head', function () {
	if ( ! is_page( 'column' ) && ! braidea_is_column_post() ) return;
	$id   = get_queried_object_id();
	$desc = trim( wp_strip_all_tags( (string) get_post_field( 'post_excerpt', $id ) ) );
	if ( '' !== $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:title" content="' . esc_attr( get_the_title( $id ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_page() ? 'website' : 'article' ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( get_permalink( $id ) ) . '">' . "\n";
	$image = get_the_post_thumbnail_url( $id, 'full' );
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}
}, 5 );
