<?php
/** 固定ページの一覧と、個人情報ページの初期文章 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function kosei_pages() {
	return array(
		'home'      => array( 'title' => 'トップページ', 'menu' => false ),
		'company'   => array( 'title' => '会社概要', 'menu' => true ),
		'message'   => array( 'title' => '社長のメッセージ', 'menu' => true ),
		'works'     => array( 'title' => '施工事例', 'menu' => true ),
		'strengths' => array( 'title' => '私たちの強み', 'menu' => true ),
		'flow'      => array( 'title' => '施工の流れ', 'menu' => true ),
		'area'      => array( 'title' => '対応エリア', 'menu' => true ),
		'recruit'   => array( 'title' => '採用情報', 'menu' => true ),
		'contact'   => array( 'title' => 'お問い合わせ', 'menu' => true ),
		'privacy'   => array( 'title' => '個人情報の取扱いについて', 'menu' => false ),
	);
}

function kosei_privacy_text() {
	$d = array(
		'' => '株式会社KŌSEI（以下「当社」）は、お問い合わせフォームよりお預かりする個人情報を、以下のとおり取り扱います。',
		'取得する情報' => 'お名前、フリガナ、メールアドレス、電話番号、ご住所、お問い合わせ内容',
		'利用目的' => 'お問い合わせへの回答、現地調査・お見積もりのご連絡、ご依頼いただいた工事に関するご連絡のために利用します。',
		'第三者への提供' => '法令に基づく場合を除き、ご本人の同意なく第三者に提供することはありません。',
		'安全管理' => '個人情報への不正アクセス、紛失、漏えい等を防ぐため、適切な管理に努めます。',
		'開示・訂正・削除' => 'ご本人から個人情報の開示、訂正、削除等のご請求があった場合は、ご本人であることを確認のうえ対応いたします。お問い合わせフォームよりご連絡ください。',
		'事業者' => '株式会社KŌSEI　取締役社長　佐野ホアン<br>〒350-1131 埼玉県川越市岸町1-1-19',
	);
	$h = '';
	foreach ( $d as $t => $p ) {
		if ( $t ) { $h .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->\n\n"; }
		$h .= "<!-- wp:paragraph -->\n<p>$p</p>\n<!-- /wp:paragraph -->\n\n";
	}
	return $h;
}
