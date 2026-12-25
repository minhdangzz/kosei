<?php
/** KOSEI theme */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'KOSEI_VER', '2.1.0-dev' );

require get_template_directory() . '/inc/content.php';
require get_template_directory() . '/inc/settings.php';
require get_template_directory() . '/inc/works.php';
require get_template_directory() . '/inc/sections.php';
require get_template_directory() . '/inc/contact.php';
require get_template_directory() . '/inc/update.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/main.css' );
	register_nav_menus( array( 'primary' => 'メインメニュー', 'footer' => 'フッターメニュー' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	// 本文のフォントには「Ō」がないため、社名の5文字だけ別フォントを読み込む
	wp_enqueue_style( 'kosei-font-name', 'https://fonts.googleapis.com/css2?family=Figtree:wght@700&text=K%C5%8CSEI&display=swap', array(), null );
	wp_enqueue_style( 'kosei-font', 'https://fonts.googleapis.com/css2?family=Zen+Kaku+Gothic+New:wght@400;500;700;900&display=swap', array(), null );
	wp_enqueue_style( 'kosei', get_theme_file_uri( 'assets/main.css' ), array(), KOSEI_VER );
	wp_add_inline_style( 'kosei', sprintf( ':root{--blue:%s;--pale:%s;--red:%s}', sanitize_hex_color( kosei_opt( 'c_main' ) ) ?: '#1766ad', sanitize_hex_color( kosei_opt( 'c_pale' ) ) ?: '#f1f7fd', sanitize_hex_color( kosei_opt( 'c_accent' ) ) ?: '#1766ad' ) );
	wp_enqueue_script( 'kosei', get_theme_file_uri( 'assets/main.js' ), array(), KOSEI_VER, true );
} );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) { $urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' ); }
	return $urls;
}, 10, 2 );

/* ---------- helpers ---------- */
function kosei_tel() { return trim( (string) kosei_opt( 'tel' ) ); }
function kosei_tel_href() { return 'tel:' . preg_replace( '/[^0-9+]/', '', kosei_tel() ); }
function kosei_url( $slug ) {
	$p = get_page_by_path( $slug );
	return $p ? get_permalink( $p ) : home_url( '/' . $slug . '/' );
}
function kosei_img( $file ) { return add_query_arg( 'v', KOSEI_VER, get_theme_file_uri( 'assets/img/' . $file ) ); }

add_shortcode( 'kosei_tel', function () {
	return kosei_tel()
		? '<a href="' . esc_url( kosei_tel_href() ) . '">' . esc_html( kosei_tel() ) . '</a>'
		: '<a href="' . esc_url( kosei_url( 'contact' ) ) . '">お問い合わせフォーム</a>よりご連絡ください';
} );
// 本文は日本語なので、サイトの言語設定に関わらず lang="ja" を出力
add_filter( 'language_attributes', function ( $o ) { return is_admin() ? $o : preg_replace( '/lang="[^"]*"/', 'lang="ja"', $o ); } );

/** 画面に出る「KŌSEI」をすべて同じ太字にそろえる（タグの属性・スクリプト・入力欄は対象外） */
function kosei_name_html( $html ) {
	$out = preg_replace_callback( '~<(script|style|textarea|select|title|svg)\b.*?</\1>|<!--.*?-->|<[^>]*>|K(?:Ō|O\x{0304})SEI~isu', function ( $m ) {
		return '<' === $m[0][0] ? $m[0] : '<span class="ks">' . $m[0] . '</span>';
	}, $html );
	return null === $out ? $html : $out;
}

function kosei_menu( $location_class = '' ) {
	wp_nav_menu( array(
		'theme_location' => 'primary',
		'container'      => false,
		'menu_class'     => $location_class,
		'depth'          => 1,
		'fallback_cb'    => function () {
			echo '<ul>';
			foreach ( kosei_pages() as $slug => $p ) {
				if ( $p['menu'] ) { echo '<li><a href="' . esc_url( kosei_url( $slug ) ) . '">' . esc_html( $p['title'] ) . '</a></li>'; }
			}
			echo '</ul>';
		},
	) );
}

add_filter( 'document_title_parts', function ( $t ) {
	if ( is_front_page() ) { return array( 'title' => kosei_opt( 'seo_ttl' ) ); }
	if ( is_404() ) { $t['title'] = 'ページが見つかりません'; }
	$t['site'] = kosei_opt( 'name' );
	return $t;
} );

/* ---------- SEO（専用プラグインがあればそちらを優先） ---------- */
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) { echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( kosei_img( 'icon.svg' ) ) . '">' . "\n"; }
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SSP_VERSION' ) ) { return; }
	$desc = kosei_opt( 'seo_desc' );
	if ( is_page() && ! is_front_page() ) { $desc = get_the_title() . '｜' . $desc; }
	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:type" content="website"><meta property="og:locale" content="ja_JP">';
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '"><meta property="og:description" content="' . esc_attr( $desc ) . '">';
	echo '<meta property="og:image" content="' . esc_url( kosei_opt( 'hero_img' ) ) . '">' . "\n";
	if ( is_front_page() ) {
		$ld = array(
			'@context' => 'https://schema.org', '@type' => 'GeneralContractor', 'name' => kosei_opt( 'name' ), 'alternateName' => '皇盛',
			'url' => home_url( '/' ), 'foundingDate' => '2022-02-17', 'image' => kosei_opt( 'hero_img' ),
			'address' => kosei_opt( 'addr' ),
			'areaServed' => '関東',
		);
		if ( kosei_tel() ) { $ld['telephone'] = kosei_tel(); }
		echo '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
	}
} );

/* ---------- 有効化時・更新時：ページ、メニュー、施工事例を用意（編集済みの内容は変更しない） ---------- */
function kosei_setup() {
	$done = get_option( 'kosei_setup_done' );
	if ( KOSEI_VER === $done ) { return; }
	update_option( 'kosei_setup_done', KOSEI_VER );
	$ids   = array();
	$added = array();
	foreach ( kosei_pages() as $slug => $p ) {
		$old = get_page_by_path( $slug );
		if ( $old ) {
			$ids[ $slug ] = $old->ID;
			// 旧バージョンが自動作成し、一度も編集されていない本文は新しい表示に切り替える
			if ( $done && version_compare( $done, '2.0.0', '<' ) && 'privacy' !== $slug && false !== strpos( $old->post_content, '"className":"sec' ) && abs( strtotime( $old->post_modified ) - strtotime( $old->post_date ) ) < 60 ) {
				wp_update_post( array( 'ID' => $old->ID, 'post_content' => '' ) );
			}
			continue;
		}
		if ( $done && ( 'works' !== $slug || version_compare( $done, '1.1.0', '>=' ) ) ) { continue; }
		$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $p['title'], 'post_content' => 'privacy' === $slug ? wp_slash( kosei_privacy_text() ) : '' ) );
		if ( $id && ! is_wp_error( $id ) ) { $ids[ $slug ] = $id; $added[ $slug ] = $id; }
	}
	if ( ! $done || version_compare( $done, '2.0.0', '<' ) ) { kosei_seed_works(); }
	$item = function ( $menu, $slug, $id ) {
		wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => kosei_pages()[ $slug ]['title'], 'menu-item-object' => 'page', 'menu-item-object-id' => $id, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
	};
	if ( $done ) {
		$loc = get_nav_menu_locations();
		if ( ! empty( $loc['primary'] ) && isset( $added['works'] ) ) { $item( $loc['primary'], 'works', $added['works'] ); }
		return;
	}
	if ( ! get_option( 'page_on_front' ) && isset( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}
	if ( ! has_nav_menu( 'primary' ) && ! wp_get_nav_menu_object( 'KOSEI メニュー' ) ) {
		$menu = wp_create_nav_menu( 'KOSEI メニュー' );
		if ( ! is_wp_error( $menu ) ) {
			foreach ( kosei_pages() as $slug => $p ) { if ( $p['menu'] && ! empty( $ids[ $slug ] ) ) { $item( $menu, $slug, $ids[ $slug ] ); } }
			$loc = (array) get_theme_mod( 'nav_menu_locations', array() );
			$loc['primary'] = $menu;
			set_theme_mod( 'nav_menu_locations', $loc );
		}
	}
}
add_action( 'after_switch_theme', 'kosei_setup' );
/** フッターメニューを一度だけ作成（以後は「外観 > メニュー」で自由に編集できる） */
function kosei_setup_footer_menu() {
	if ( get_option( 'kosei_footer_menu_done' ) ) { return; }
	update_option( 'kosei_footer_menu_done', '1' );
	if ( has_nav_menu( 'footer' ) ) { return; }
	$loc = (array) get_theme_mod( 'nav_menu_locations', array() );
	// メインメニューで名前を変えている場合は、その名前を引き継ぐ
	$names = array();
	foreach ( ! empty( $loc['primary'] ) ? (array) wp_get_nav_menu_items( $loc['primary'] ) : array() as $i ) {
		if ( is_object( $i ) && 'page' === $i->object ) { $names[ (int) $i->object_id ] = $i->title; }
	}
	$old  = wp_get_nav_menu_object( 'KOSEI フッター' );
	$menu = $old ? $old->term_id : wp_create_nav_menu( 'KOSEI フッター' );
	if ( is_wp_error( $menu ) ) { return; }
	foreach ( $old ? array() : kosei_pages() as $slug => $p ) {
		$page = 'home' === $slug ? null : get_page_by_path( $slug );
		if ( ! $page || 'publish' !== $page->post_status ) { continue; }
		wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => wp_slash( $names[ $page->ID ] ?? $page->post_title ), 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
	}
	$loc['footer'] = $menu;
	set_theme_mod( 'nav_menu_locations', $loc );
}
add_action( 'after_switch_theme', 'kosei_setup_footer_menu', 20 );
// フックが動かない環境（WP-CLIやサーバー移行など）でも、管理画面を開いた時に一度だけ実行
add_action( 'admin_init', function () { if ( current_user_can( 'switch_themes' ) && ! wp_doing_ajax() ) { kosei_setup(); kosei_setup_footer_menu(); } } );
// お問い合わせは右側の赤いボタンがあるので、PC幅のメニューでは重複を隠す
add_filter( 'nav_menu_css_class', function ( $c, $item, $args = null ) {
	if ( 'primary' !== ( $args->theme_location ?? '' ) ) { return $c; }
	$p = get_page_by_path( 'contact' );
	if ( $p && (int) $item->object_id === $p->ID ) { $c[] = 'only-sp'; }
	return $c;
}, 10, 3 );
// グループブロックに余分な div が入るとグリッドが崩れるため無効化
add_action( 'init', function () { remove_filter( 'render_block_core/group', 'wp_restore_group_inner_container', 10 ); } );
