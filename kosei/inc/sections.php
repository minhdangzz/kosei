<?php
/** 各セクションの表示。文章・写真はすべてカスタマイズの設定値 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function kosei_br( $t ) { return nl2br( esc_html( $t ) ); }
/** 空行で段落に分ける */
function kosei_paras( $t, $class = '' ) {
	foreach ( preg_split( '/\R\s*\R/u', trim( (string) $t ) ) as $p ) { if ( '' !== $p ) { echo '<p' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . kosei_br( $p ) . '</p>'; } }
}
/** 見出し横の英語 */
function kosei_en( $id ) { return $id && kosei_opt( $id ) ? '<span class="gp"> </span><span class="en" lang="en">' . esc_html( kosei_opt( $id ) ) . '</span>' : ''; }
function kosei_h2( $id, $en = '' ) {
	if ( ! kosei_opt( $id ) ) { return; }
	// 「、」の後で改行されるように区切る
	echo '<h2>' . preg_replace( '/[^、]+、?/u', '<span class="ph">$0</span>', esc_html( kosei_opt( $id ) ) ) . kosei_en( $en ) . '</h2>';
}
function kosei_btn( $t, $slug ) { echo '<p class="more"><a class="btn btn-soft" href="' . esc_url( kosei_url( $slug ) ) . '">' . esc_html( $t ) . '</a></p>'; }
function kosei_photo( $id ) { if ( kosei_opt( $id ) ) { echo '<figure><img src="' . esc_url( kosei_opt( $id ) ) . '" alt="" loading="lazy" decoding="async"></figure>'; } }
/** トップページでは並べ替えても背景色が交互になるように自動で切り替える */
function kosei_open( $k, $c = '' ) {
	static $n = 0;
	if ( is_front_page() ) { $c = 0 === $n++ % 2 ? 'pale' : ''; }
	echo '<section class="sec ' . esc_attr( $c ) . '" data-edit="' . esc_attr( $k ) . '">';
}

/* ---- トップページ ---- */
function kosei_s_facts() {
	echo '<section class="facts" data-edit="facts">';
	foreach ( kosei_rows( 'facts', array( 'l', 'v' ) ) as $r ) { echo '<div class="fact"><p>' . esc_html( $r['l'] ) . '</p><p class="n">' . esc_html( $r['v'] ) . '</p></div>'; }
	echo '</section>';
}
function kosei_s_services() {
	kosei_open( 'services' ); kosei_h2( 'services_ttl', 'services_en' ); kosei_paras( kosei_opt( 'services_lead' ), 'lead' );
	echo '<div class="board">';
	foreach ( kosei_rows( 'services', array( 't', 'x', 'i' ) ) as $r ) {
		echo '<div class="mat">' . ( $r['i'] ? '<img src="' . esc_url( $r['i'] ) . '" alt="" loading="lazy" decoding="async">' : '' ) . '<h3>' . esc_html( $r['t'] ) . '</h3><ul>';
		foreach ( kosei_lines( "services_{$r['n']}_x" ) as $l ) { echo '<li>' . esc_html( $l ) . '</li>'; }
		echo '</ul></div>';
	}
	echo '</div></section>';
}
function kosei_s_cases() {
	$p = kosei_works( array( 'numberposts' => max( 1, (int) kosei_opt( 'cases_num' ) ), 'meta_key' => '_kosei_top', 'meta_value' => '1' ) );
	if ( ! $p ) { return; }
	kosei_open( 'cases', 'pale' ); kosei_h2( 'cases_ttl', 'cases_en' ); kosei_paras( kosei_opt( 'cases_lead' ), 'lead' );
	kosei_gallery( $p ); kosei_btn( '施工事例をすべて見る', 'works' );
	echo '</section>';
}
function kosei_s_strengths() {
	kosei_open( 'strengths' ); echo '<div class="half">'; kosei_photo( 'strengths_img' ); echo '<div>'; kosei_h2( 'strengths_ttl', 'strengths_en' ); echo '<ol class="points">';
	foreach ( kosei_rows( 'strengths', array( 't' ) ) as $r ) { echo '<li>' . esc_html( $r['t'] ) . '</li>'; }
	echo '</ol>'; kosei_btn( '強みを詳しく見る', 'strengths' ); echo '</div></div></section>';
}
function kosei_s_message() {
	kosei_open( 'message', 'pale' ); kosei_h2( 'message_label', 'message_en' ); echo '<div class="half"><div>';
	$tag = kosei_opt( 'message_label' ) ? 'h3' : 'h2';
	if ( kosei_opt( 'message_ttl' ) ) { echo "<$tag class=\"catch\">" . esc_html( kosei_opt( 'message_ttl' ) ) . "</$tag>"; }
	kosei_paras( kosei_opt( 'message_text' ) );
	$sign = kosei_lines( 'message_sign' );
	if ( $sign ) { echo '<p><b>' . esc_html( end( $sign ) ) . '</b></p>'; }
	if ( kosei_opt( 'message_btn' ) ) { kosei_btn( kosei_opt( 'message_btn' ), 'message' ); } echo '</div>'; kosei_photo( 'message_img' ); echo '</div></section>';
}
function kosei_s_flow() {
	kosei_open( 'flow' ); kosei_h2( 'flow_ttl', 'flow_en' ); kosei_paras( kosei_opt( 'flow_lead' ), 'lead' ); echo '<ol class="steps">';
	foreach ( kosei_rows( 'flow', array( 't', 's' ) ) as $r ) { echo '<li class="step"><h3>' . esc_html( $r['t'] ) . '</h3><p>' . kosei_br( $r['s'] ) . '</p></li>'; }
	echo '</ol>'; kosei_btn( '施工の流れを詳しく見る', 'flow' ); echo '</section>';
}
function kosei_area_map() {
	echo '<ul class="kanto">';
	if ( kosei_opt( 'area_base' ) ) { echo '<li class="base">' . esc_html( kosei_opt( 'area_base' ) ) . '</li>'; }
	foreach ( kosei_lines( 'area_list' ) as $l ) { echo '<li>' . esc_html( $l ) . '</li>'; }
	echo '</ul>';
}
function kosei_s_area() {
	kosei_open( 'area', 'pale' ); echo '<div class="half"><div>'; kosei_h2( 'area_ttl', 'area_en' ); kosei_paras( kosei_opt( 'area_text' ) ); kosei_btn( '対応エリアを見る', 'area' ); echo '</div>'; kosei_area_map(); echo '</div></section>';
}

/* ---- 下層ページ（スラッグごと） ---- */
function kosei_v_company() {
	kosei_open( 'company' ); echo '<div class="wp-block-table"><table><tbody>';
	foreach ( kosei_rows( 'company', array( 'l', 'v' ) ) as $r ) {
		echo '<tr><th scope="row">' . esc_html( $r['l'] ) . '</th><td>' . str_replace( '[TEL]', do_shortcode( '[kosei_tel]' ), kosei_br( $r['v'] ) ) . '</td></tr>';
	}
	echo '</tbody></table></div></section>';
	if ( kosei_opt( 'company_map' ) && kosei_opt( 'map' ) ) {
		echo '<section class="sec pale"><h2>アクセス</h2><p>' . esc_html( kosei_opt( 'map' ) ) . '</p><div class="map"><iframe title="地図" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="' . esc_url( 'https://www.google.com/maps?q=' . rawurlencode( kosei_opt( 'map' ) ) . '&hl=ja&z=16&output=embed' ) . '"></iframe></div></section>';
	}
}
function kosei_v_message() {
	kosei_open( 'message' ); echo '<div class="half top-al"><div class="msg">'; kosei_h2( 'message_pttl' ); kosei_paras( kosei_opt( 'message_ptext' ) ); kosei_paras( kosei_opt( 'message_sign' ), 'sign' ); echo '</div>'; kosei_photo( 'message_img' ); echo '</div></section>';
}
function kosei_v_works() {
	kosei_open( 'cases' ); kosei_paras( kosei_opt( 'works_lead' ), 'lead' );
	$shown = array();
	$terms = get_terms( array( 'taxonomy' => 'kosei_work_cat', 'orderby' => 'term_id' ) );
	foreach ( is_wp_error( $terms ) ? array() : $terms as $t ) {
		$p = kosei_works( array( 'exclude' => $shown, 'tax_query' => array( array( 'taxonomy' => 'kosei_work_cat', 'terms' => $t->term_id ) ) ) );
		if ( ! $p ) { continue; }
		echo '<h2>' . esc_html( $t->name ) . '</h2>'; kosei_gallery( $p );
		$shown = array_merge( $shown, wp_list_pluck( $p, 'ID' ) );
	}
	$p = kosei_works( array( 'exclude' => $shown ) );
	if ( $p ) { if ( $shown ) { echo '<h2>その他</h2>'; } kosei_gallery( $p ); }
	echo '</section>';
}
function kosei_v_strengths() {
	kosei_open( 'strengths' ); echo '<div class="items">';
	foreach ( kosei_rows( 'strengths', array( 't', 'x' ) ) as $r ) { echo '<div class="item"><h3>' . esc_html( $r['t'] ) . '</h3><p>' . kosei_br( $r['x'] ) . '</p></div>'; }
	echo '</div></section>';
}
function kosei_v_flow() {
	kosei_open( 'flow' ); kosei_h2( 'flow_lead' ); kosei_paras( kosei_opt( 'flow_plead' ), 'lead' ); echo '<div class="flow">';
	foreach ( kosei_rows( 'flow', array( 't', 'x' ) ) as $r ) { echo '<div class="fl"><h3>' . esc_html( $r['t'] ) . '</h3><p>' . kosei_br( $r['x'] ) . '</p></div>'; }
	echo '</div>'; kosei_paras( kosei_opt( 'flow_close' ), 'close' ); echo '</section>';
}
function kosei_v_area() {
	kosei_open( 'area' ); echo '<div class="half"><div>'; kosei_h2( 'area_ttl' ); kosei_paras( kosei_opt( 'area_ptext' ) ); echo '</div>'; kosei_area_map(); echo '</div></section>';
}
function kosei_v_recruit() { kosei_open( 'recruit' ); kosei_paras( kosei_opt( 'recruit_text' ) ); echo '</section>'; }
function kosei_v_contact() { kosei_open( 'contact' ); kosei_paras( kosei_opt( 'contact_lead' ), 'lead' ); echo do_shortcode( '[kosei_contact]' ) . '</section>'; }

/** 固定ページ本体：設定から表示し、編集画面で書いた本文があれば下に追加 */
function kosei_page_body() {
	$raw  = get_post()->post_content;
	$view = 'kosei_v_' . get_post()->post_name;
	$old  = false !== strpos( $raw, '"className":"sec' ); // 旧バージョンの本文
	if ( function_exists( $view ) && ! $old ) {
		$view();
		if ( '' === trim( $raw ) ) { return; }
	}
	if ( $old ) { the_content(); } else { echo '<div class="sec"><div class="entry">'; the_content(); echo '</div></div>'; }
}
