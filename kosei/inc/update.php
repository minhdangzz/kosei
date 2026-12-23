<?php
/** GitHub の最新リリースからテーマを自動更新 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

// 開発中のソース（-dev）は、作業ファイルが上書きされないよう更新しない
if ( false !== strpos( KOSEI_VER, '-dev' ) ) { return; }

/* style.css の Update URI に対応するフィルター（WordPress 6.1以降） */
add_filter( 'update_themes_github.com', function ( $update, $data, $stylesheet ) {
	if ( 'kosei' !== $stylesheet ) { return $update; }
	$repo = 'https://github.com/minhdangzz/kosei/';
	$res  = wp_remote_get( $repo . 'releases/latest/download/update.json', array( 'timeout' => 10 ) );
	if ( 200 !== wp_remote_retrieve_response_code( $res ) ) { return $update; }
	$j = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( ! is_array( $j ) || ! preg_match( '/^\d+\.\d+\.\d+$/', (string) ( $j['version'] ?? '' ) ) ) { return $update; }
	return array(
		'theme'        => $stylesheet,
		'version'      => $j['version'],
		'url'          => $repo . 'releases',
		'package'      => $repo . 'releases/download/v' . $j['version'] . '/kosei.zip',
		'requires'     => '6.1',
		'requires_php' => '7.4',
	);
}, 10, 3 );

add_filter( 'auto_update_theme', function ( $on, $item ) {
	return isset( $item->theme ) && 'kosei' === $item->theme ? true : $on;
}, 10, 2 );
