<?php
/** 施工事例：管理画面から写真を追加できる投稿タイプ */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	register_post_type( 'kosei_work', array(
		'labels'       => array( 'name' => '施工事例', 'singular_name' => '施工事例', 'add_new' => '写真を追加', 'add_new_item' => '施工事例を追加', 'edit_item' => '施工事例を編集', 'featured_image' => '施工写真', 'set_featured_image' => '施工写真を選ぶ', 'remove_featured_image' => '施工写真を外す', 'use_featured_image' => '施工写真に設定', 'not_found' => '施工事例はまだありません。' ),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-format-gallery',
		'menu_position' => 4,
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
	) );
	register_taxonomy( 'kosei_work_cat', 'kosei_work', array(
		'labels' => array( 'name' => '分類', 'singular_name' => '分類', 'add_new_item' => '分類を追加' ),
		'public' => false, 'show_ui' => true, 'show_admin_column' => true, 'hierarchical' => true,
	) );
} );

/** 写真のURL（未設定の場合はテーマ同梱の写真） */
function kosei_work_src( $id, $size = 'large' ) {
	$u = get_the_post_thumbnail_url( $id, $size );
	if ( $u ) { return $u; }
	$f = get_post_meta( $id, '_kosei_img', true );
	return $f ? kosei_img( $f ) : '';
}

function kosei_gallery( $posts ) {
	echo '<div class="gal">';
	foreach ( $posts as $p ) {
		$src = kosei_work_src( $p->ID );
		if ( ! $src ) { continue; }
		$t = esc_html( get_the_title( $p ) );
		// WordPress標準の画像拡大機能を利用
		echo do_blocks( '<!-- wp:image {"lightbox":{"enabled":true}} --><figure class="wp-block-image"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( wp_strip_all_tags( $t ) ) . '" loading="lazy" decoding="async"/><figcaption class="wp-element-caption">' . $t . '</figcaption></figure><!-- /wp:image -->' );
	}
	echo '</div>';
}
function kosei_works( $args = array() ) {
	return get_posts( $args + array( 'post_type' => 'kosei_work', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
}

add_action( 'add_meta_boxes_kosei_work', function () {
	add_meta_box( 'kosei_work_box', '表示設定', function ( $p ) {
		wp_nonce_field( 'kosei_work', 'kosei_work_nonce' );
		$src = kosei_work_src( $p->ID, 'medium' );
		if ( $src ) { echo '<p>現在の写真：</p><img src="' . esc_url( $src ) . '" alt="" style="max-width:320px;height:auto">'; }
		echo '<p>写真を変えるには、右側の「施工写真を選ぶ」から画像を設定してください。タイトルが写真の説明文になります。</p>';
		echo '<p><label><input type="checkbox" name="kosei_top" value="1" ' . checked( get_post_meta( $p->ID, '_kosei_top', true ), '1', false ) . '> トップページにも表示する</label></p>';
	}, null, 'normal', 'high' );
} );
add_action( 'save_post_kosei_work', function ( $id ) {
	if ( ! isset( $_POST['kosei_work_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kosei_work_nonce'] ), 'kosei_work' ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	update_post_meta( $id, '_kosei_top', isset( $_POST['kosei_top'] ) ? '1' : '' );
} );
add_filter( 'manage_kosei_work_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'kosei_img' => '写真', 'title' => '説明文', 'taxonomy-kosei_work_cat' => '分類', 'kosei_top' => 'トップ表示', 'date' => $c['date'] );
} );
add_action( 'manage_kosei_work_posts_custom_column', function ( $c, $id ) {
	if ( 'kosei_img' === $c && kosei_work_src( $id, 'thumbnail' ) ) { echo '<img src="' . esc_url( kosei_work_src( $id, 'thumbnail' ) ) . '" alt="" loading="lazy" style="width:90px;height:68px;object-fit:cover;border-radius:4px">'; }
	if ( 'kosei_top' === $c ) { echo get_post_meta( $id, '_kosei_top', true ) ? '表示' : '—'; }
}, 10, 2 );
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'kosei_work' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) { $q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ); }
} );

/** 初期の17枚を登録 */
function kosei_seed_works() {
	if ( get_posts( array( 'post_type' => 'kosei_work', 'post_status' => 'any', 'numberposts' => 1 ) ) ) { return; }
	$top  = array( 3, 1, 15, 7, 6, 17 );
	$data = array(
		'壁・左官仕上げ' => array( 4 => '赤い壁が印象的なラウンジ', 13 => '塗り仕上げの店舗カウンター', 12 => '間接照明が映える塗り壁', 11 => 'ロゴを彫り込んだ店舗の塗り壁', 8 => '店舗ロゴを配した塗り壁', 3 => '曲面壁の黒い塗り仕上げ', 5 => '光を受ける黒い塗り壁', 6 => '緑の壁面仕上げ', 7 => '赤い壁面とタイルの組み合わせ' ),
		'床・タイル・石張り' => array( 14 => 'ヘリンボーン張りの床タイル', 15 => '乱形石張りの床', 17 => '角度に合わせた床タイルの納まり', 16 => '曲面カウンターのタイル張り', 10 => '店舗の床と塗り壁' ),
		'ブロック・レンガ' => array( 1 => '曲面カウンターのガラスブロック', 2 => 'ガラスブロックと目地の仕上がり', 9 => 'レンガ積みの花壇' ),
	);
	$o = 0;
	foreach ( $data as $cat => $items ) {
		$t   = term_exists( $cat, 'kosei_work_cat' ) ?: wp_insert_term( $cat, 'kosei_work_cat' );
		$tid = is_wp_error( $t ) ? 0 : (int) $t['term_id'];
		foreach ( $items as $n => $title ) {
			$id = wp_insert_post( array( 'post_type' => 'kosei_work', 'post_status' => 'publish', 'post_title' => $title, 'menu_order' => $o += 10, 'meta_input' => array( '_kosei_img' => sprintf( 'case-%02d.jpg', $n ), '_kosei_top' => in_array( $n, $top, true ) ? '1' : '' ) ) );
			if ( $id && $tid ) { wp_set_object_terms( $id, $tid, 'kosei_work_cat' ); }
		}
	}
}
