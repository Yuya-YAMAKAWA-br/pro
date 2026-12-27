<?php
/**
 * Plugin Name: Braidea Security
 * Description: ログイン名と WordPress のバージョンが外から見えないようにします。画面の見た目、問い合わせフォーム、記事の編集には影響しません。
 *
 * 設置場所: wp-content/mu-plugins/ （削除すれば元に戻ります）
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ユーザー一覧の REST API を、ログインしていない人にだけ閉じる（REST API 全体は止めない）。 */
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( is_user_logged_in() ) {
			return $endpoints;
		}
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
		return $endpoints;
	}
);

/**
 * 投稿者別ページ（/author/ログイン名/）と、投稿者のサイトマップを 404 にする。
 * /?author=1 は WordPress が /author/ログイン名/ へ転送して名前を見せるため、転送より前に止める。
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_author() && ! isset( $_GET['author'] ) && 'users' !== get_query_var( 'sitemap' ) ) {
			return;
		}
		remove_action( 'template_redirect', 'redirect_canonical' );
		global $wp_query;
		$wp_query->set_404();
		$wp_query->is_feed = false; // 投稿者別の RSS（/author/ログイン名/feed/）も 404 の画面にする。
		status_header( 404 );
		nocache_headers();
	},
	1
);

/** サイトマップから投稿者の一覧を外す。 */
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

/** 表示名がログイン名と同じため、RSS と埋め込み用データの投稿者名はサイト名にする。 */
add_filter(
	'the_author',
	function ( $name ) {
		return is_feed() ? get_bloginfo( 'name' ) : $name;
	}
);
add_filter(
	'oembed_response_data',
	function ( $data ) {
		$data['author_name'] = get_bloginfo( 'name' );
		$data['author_url']  = home_url( '/' );
		return $data;
	}
);

/** ページと RSS に WordPress のバージョンを書き出さない。 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/** 閉じる予定の xmlrpc.php への案内を、ページと応答から外す。 */
remove_action( 'wp_head', 'rsd_link' );
add_filter(
	'wp_headers',
	function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);
