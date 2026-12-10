<?php
/**
 * 一時的なメール送信ログ（2026-12-11 フォーム送信テスト用。確認後に削除する）
 * 宛先・件名・結果のみを public_html の外に記録する。
 */
if ( ! defined( 'ABSPATH' ) ) exit;
function braidea_tmp_maillog( $line ) {
	@file_put_contents( dirname( rtrim( ABSPATH, '/' ) ) . '/braidea-maillog.txt', gmdate( 'c' ) . ' ' . $line . "\n", FILE_APPEND );
}
add_filter( 'wp_mail', function ( $atts ) {
	$to = is_array( $atts['to'] ) ? implode( ',', $atts['to'] ) : $atts['to'];
	$h  = is_array( $atts['headers'] ) ? implode( ' / ', $atts['headers'] ) : (string) $atts['headers'];
	braidea_tmp_maillog( 'CALL to=' . $to . ' subject=' . $atts['subject'] . ' headers=' . str_replace( array( "\r", "\n" ), ' ', $h ) );
	return $atts;
}, 999 );
add_action( 'wp_mail_failed', function ( $err ) { braidea_tmp_maillog( 'FAILED ' . $err->get_error_message() ); } );
add_action( 'wp_mail_succeeded', function ( $d ) { braidea_tmp_maillog( 'OK to=' . implode( ',', (array) $d['to'] ) ); } );
