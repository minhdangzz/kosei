<?php
/** 外観 > カスタマイズ：セクションごとの編集項目 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** トップページで並べ替え・表示切替ができるセクション */
function kosei_home_sections() {
	return array( 'facts', 'message', 'services', 'cases', 'strengths', 'flow', 'area' );
}

/** セクション => array( 見出し, 説明, 項目 => array( ラベル, 種類, 初期値 ) ) */
function kosei_schema() {
	static $s = null;
	if ( null !== $s ) { return $s; }

	$facts = array( array( '設立', '2022年2月' ), array( '資本金', '1,000万円' ), array( '責任者の実務経験', '10年以上' ), array( '拠点', '埼玉県川越市' ) );
	$services = array(
		array( '左官・塗り仕上げ', "左官工事\nジョリパット工事\n漆喰（しっくい）\n薄塗り\nモルタルアート\nモルテックス", 'case-12.jpg' ),
		array( 'タイル', "タイル張り工事\nタイル床", 'case-14.jpg' ),
		array( 'ブロック・レンガ', "ブロック工事\n化粧ブロック\nレンガブロック", 'case-09.jpg' ),
		array( '床・コンクリート', "コンクリート\n土間床\nケミクリート\nタフクリート", 'case-10.jpg' ),
		array( '防水', '防水シート', 'mat-sheet.jpg' ),
		array( '', '', '' ),
	);
	$strengths = array(
		array( '技術力', 'これまで培ってきた知識と経験を活かし、現場の状況や施工内容に応じた確かな技術で、高品質な仕上がりを目指します。' ),
		array( '丁寧な施工', '下地づくりから仕上げまで、一つひとつの工程を大切にし、細部まで丁寧で美しい施工を心がけています。' ),
		array( '柔軟な対応', '工期や施工条件、お客様のご要望をしっかりと把握し、現場の状況に応じて柔軟かつ迅速に対応します。' ),
		array( '安全・品質管理', '安全を最優先に考え、現場のルールや施工手順を遵守し、品質の確保と安全管理の徹底に努めています。' ),
		array( '豊富な経験', '当社の責任者は、日本の建設現場で10年以上の実務経験を積んでいます。その経験を活かし、現場への理解と確かな判断力で、責任ある施工を行います。' ),
		array( '若い人材', '若く意欲のある人材が中心となり、チームワークと行動力を大切にしています。新しいことにも積極的に挑戦し、活気ある施工体制を目指しています。' ),
		array( '人材育成・技術向上', '社員一人ひとりの技術向上を大切にし、日々の現場経験や教育を通じて人材育成に取り組んでいます。技術の継承と品質向上を継続し、より信頼される施工会社を目指します。' ),
		array( '', '' ),
	);
	$flow = array(
		array( 'お問い合わせ', '工事のご依頼・ご相談をお伺いします。', '工事のご依頼やご相談など、お電話またはメールにてお気軽にお問い合わせください。ご希望の工事内容やご要望をお伺いします。' ),
		array( '現地調査', '状況や寸法、施工条件を確認します。', '必要に応じて現地へお伺いし、施工場所の状況や寸法、施工条件などを確認いたします。' ),
		array( 'お見積もり', '工事内容・施工方法・費用をご提示します。', '現地調査の内容やご要望をもとに、工事内容・施工方法・費用などを検討し、お見積もりをご提出いたします。' ),
		array( '施工', '工程と安全に配慮し、確実に進めます。', 'お見積もり内容と施工条件をご確認いただいたうえで、工程や安全に配慮しながら、丁寧かつ確実に施工を進めます。' ),
		array( '完了・お引き渡し', '仕上がりを確認し、お引き渡しします。', '施工完了後、仕上がりを確認し、必要な最終確認を行ったうえでお引き渡しいたします。' ),
		array( '', '', '' ),
	);
	$company = array(
		array( '会社名', "株式会社KŌSEI（皇盛）\nKŌSEI Co., Ltd." ),
		array( '取締役社長', '佐野ホアン' ),
		array( '住所', "〒350-1131\n埼玉県川越市岸町1-1-19" ),
		array( 'TEL', '[TEL]' ),
		array( '設立', '2022年2月17日' ),
		array( '資本金', '1,000万円' ),
		array( '事業内容', '左官工事・タイル張り工事・ジョリパット工事・モルタルアート・ブロック工事・タイル床・コンクリート・漆喰（しっくい）・薄塗り・モルテックス・防水シート・化粧ブロック・レンガブロック・土間床・ケミクリート・タフクリート 等' ),
		array( '', '' ),
		array( '', '' ),
		array( '', '' ),
	);
	// 繰り返し項目を「○○ 1」「○○ 2」…の入力欄に展開
	$rep = function ( $id, $rows, $cols ) {
		$o = array();
		foreach ( $rows as $i => $row ) {
			foreach ( $cols as $j => $c ) { $o[ $id . '_' . ( $i + 1 ) . '_' . $c[0] ] = array( ( $i + 1 ) . '. ' . $c[1], $c[2], $row[ $j ] ); }
		}
		return $o;
	};

	$s = array(
		'common'    => array( '会社情報・連絡先', '電話番号を入力すると、ヘッダー・スマホ下部・フッターに電話ボタンが表示されます。', array(
			'name'     => array( '会社名', 'text', '株式会社KŌSEI' ),
			'name_en'  => array( '会社名（英語）', 'text', 'KŌSEI Co., Ltd.' ),
			'addr'     => array( '住所（フッター）', 'text', '〒350-1131 埼玉県川越市岸町1-1-19' ),
			'map'      => array( '地図に表示する住所', 'text', '埼玉県川越市岸町1-1-19' ),
			'tel'      => array( '電話番号', 'text', '' ),
			'mail'     => array( 'お問い合わせの受信メール（空欄は管理者メール）', 'email', '' ),
			'seo_ttl'  => array( '検索結果に出るトップページの題名', 'text', '株式会社KŌSEI（皇盛）｜埼玉県川越市の左官・タイル・ブロック工事' ),
			'seo_desc' => array( '検索結果に出る説明文', 'textarea', '株式会社KŌSEI（皇盛）は埼玉県川越市を拠点に、関東エリアで左官工事・タイル工事・ブロック工事・土間床・防水などを承る施工会社です。' ),
		) ),
		'design'    => array( '色', 'サイト全体の色を変更できます。', array(
			'c_main'   => array( 'メインの青', 'color', '#1766ad' ),
			'c_pale'   => array( '淡い背景色', 'color', '#f1f7fd' ),
			'c_accent' => array( 'お問い合わせボタンの色', 'color', '#1766ad' ),
		) ),
		'hero'      => array( 'トップの大きな写真', '', array(
			'hero_img'  => array( '写真（横2000px以上を推奨）', 'image', 'hero.jpg' ),
			'hero_label'    => array( 'ロゴの上の文字（空欄で非表示）', 'text', '社長からのメッセージ' ),
			'hero_label_en' => array( 'ロゴの上の文字（英語）', 'text', 'Message from the President' ),
			'hero_sub'  => array( 'ロゴ横の文字', 'textarea', "左官・タイル・ブロック\n床・防水の専門施工" ),
			'hero_ttl'  => array( '見出し', 'text', '建設業界の課題に、確かな力で応える。' ),
			'hero_text' => array( '説明文', 'textarea', '経験豊富な人材と若い力、そして確かな技術で、日本建設業界の課題解決に貢献します。' ),
		) ),
		'facts'     => array( '数字で見る会社', '', $rep( 'facts', $facts, array( array( 'l', '項目', 'text' ), array( 'v', '内容', 'text' ) ) ) ),
		'services'  => array( '事業内容', '名前を空欄にするとその項目は表示されません。', array(
			'services_ttl'  => array( '見出し', 'text', '事業内容' ),
			'services_en' => array( '見出し横の英語（空欄で非表示）', 'text', 'Our Services' ),
			'services_lead' => array( '説明文', 'textarea', '塗る、張る、積む、打つ、防ぐ。下地づくりから仕上げまで、素材に合わせた施工を承ります。' ),
		) + $rep( 'services', $services, array( array( 't', '名前', 'text' ), array( 'x', '工事内容（1行に1つ）', 'textarea' ), array( 'i', '写真', 'image' ) ) ) ),
		'cases'     => array( '施工事例', '写真の追加・変更・削除は、管理画面左の「施工事例」から行えます。', array(
			'cases_ttl'  => array( '見出し', 'text', '施工事例' ),
			'cases_en' => array( '見出し横の英語（空欄で非表示）', 'text', 'Our Projects' ),
			'cases_lead' => array( '説明文', 'textarea', '' ),
			'cases_num'  => array( 'トップに表示する枚数', 'number', 6 ),
			'works_lead' => array( '施工事例ページの説明文', 'textarea', '写真をクリックすると拡大してご覧いただけます。' ),
		) ),
		'strengths' => array( '私たちの強み', 'トップには名前のみ、「私たちの強み」ページには説明も表示されます。', array(
			'strengths_ttl' => array( '見出し', 'text', '私たちの強み' ),
			'strengths_en' => array( '見出し横の英語（空欄で非表示）', 'text', 'Our Strengths' ),
			'strengths_img' => array( 'トップの写真', 'image', 'case-13.jpg' ),
		) + $rep( 'strengths', $strengths, array( array( 't', '名前', 'text' ), array( 'x', '説明', 'textarea' ) ) ) ),
		'message'   => array( '社長のメッセージ', '', array(
			'message_btn'   => array( 'トップのボタンの文字（空欄で非表示）', 'text', '社長からのメッセージ' ),
			'message_label' => array( 'トップの見出しの上の文字（空欄で非表示）', 'text', '社長からのメッセージ' ),
			'message_en' => array( '見出し横の英語（空欄で非表示）', 'text', 'Message from the President' ),
			'message_ttl'   => array( 'トップの見出し', 'text', '人材の力と確かな技術で、建設現場を支える。' ),
			'message_text'  => array( 'トップの文章', 'textarea', "日本建設業界は現在、職人の高齢化や若手人材の不足、現場の人手不足、技術継承など、さまざまな課題に直面しています。\n\n経験豊富な人材が培ってきた知識と技術、そして若い世代の力と柔軟な対応力を融合させることで、安定した施工体制づくりを目指しています。" ),
			'message_img'   => array( '写真', 'image', 'case-08.jpg' ),
			'message_pttl'  => array( 'メッセージページの見出し', 'text', '建設業界の課題に、確かな力で応える。' ),
			'message_ptext' => array( 'メッセージページの全文', 'textarea', "経験豊富な人材と若い力、そして確かな技術で、日本建設業界の課題解決に貢献します。\n\n日本建設業界は現在、職人の高齢化や若手人材の不足、現場の人手不足、技術継承など、さまざまな課題に直面しています。\n\n株式会社KŌSEIは、こうした業界の課題に向き合い、経験豊富な人材が培ってきた知識と技術、そして若い世代の力と柔軟な対応力を融合させることで、安定した施工体制づくりを目指しています。\n\n私たちは、一つひとつの現場に誠実に向き合い、安全と品質を大切にしながら、お客様の期待に応える信頼を積み重ねてまいります。\n\n人材の力と確かな技術を通じて、建設現場を支え、日本建設業界の課題解決に貢献する。\nそれが、株式会社KŌSEIの使命です。" ),
			'message_sign'  => array( '署名', 'textarea', "株式会社KŌSEI\n取締役社長　佐野ホアン" ),
		) ),
		'flow'      => array( '施工の流れ', '', array(
			'flow_ttl'   => array( '見出し', 'text', '施工の流れ' ),
			'flow_en' => array( '見出し横の英語（空欄で非表示）', 'text', 'Our Process' ),
			'flow_lead'  => array( 'トップの説明文', 'textarea', 'お問い合わせから施工完了まで、丁寧かつスムーズに対応いたします。' ),
			'flow_plead' => array( '施工の流れページの説明文', 'textarea', '株式会社KŌSEIでは、お問い合わせから現地調査、お見積もり、施工、完了・お引き渡しまで、一つひとつの工程を大切にし、責任を持って対応いたします。' ),
			'flow_close' => array( '施工の流れページの締めの文章', 'textarea', 'お問い合わせからお引き渡しまで、お客様に安心してお任せいただけるよう、誠実で丁寧な対応を心がけています。' ),
		) + $rep( 'flow', $flow, array( array( 't', '工程名', 'text' ), array( 's', '短い説明（トップ）', 'textarea' ), array( 'x', '詳しい説明（ページ）', 'textarea' ) ) ) ),
		'area'      => array( '対応エリア', '', array(
			'area_ttl'   => array( '見出し', 'text', '関東エリアを中心に、幅広い地域に対応。' ),
			'area_en' => array( '見出し横の英語（空欄で非表示）', 'text', 'Service Area' ),
			'area_text'  => array( 'トップの文章', 'textarea', '埼玉県を拠点に、関東エリアを中心として左官工事および建築関連工事を承っております。その他の地域につきましても、お気軽にご相談ください。' ),
			'area_ptext' => array( '対応エリアページの文章', 'textarea', "株式会社KŌSEIは、埼玉県を拠点に、関東エリアを中心として左官工事および建築関連工事を承っております。\n\n地域や現場の規模を問わず、ご依頼内容に応じて柔軟に対応いたします。その他の地域につきましても、お気軽にご相談ください。" ),
			'area_base'  => array( '拠点', 'text', '埼玉県（川越市・拠点）' ),
			'area_list'  => array( 'その他の地域（1行に1つ）', 'textarea', "東京都\n神奈川県\n千葉県\n群馬県\n栃木県\n茨城県" ),
		) ),
		'cta'       => array( 'お問い合わせの帯・フッター', '', array(
			'cta_ttl'   => array( '帯の見出し', 'text', '工事のご依頼・ご相談はお気軽に' ),
			'cta_en' => array( '見出し横の英語（空欄で非表示）', 'text', 'Contact Us' ),
			'cta_text'  => array( '帯の説明文', 'textarea', '現地調査やお見積もりのご相談も承っております。' ),
			'foot_copy' => array( 'コピーライト（空欄なら「© 今年 会社名（英語）」を自動表示。[year] と書くと今年の西暦になります）', 'text', '' ),
			'foot_note' => array( 'フッターの注記', 'text', '掲載写真の一部はイメージです。' ),
		) ),
		'company'   => array( '会社概要ページ', '項目名を空欄にすると表示されません。[TEL] は会社情報の電話番号に置き換わります。', $rep( 'company', $company, array( array( 'l', '項目名', 'text' ), array( 'v', '内容', 'textarea' ) ) ) + array(
			'company_map' => array( '地図を表示する', 'checkbox', true ),
		) ),
		'recruit'   => array( '採用情報ページ', '', array(
			'recruit_text' => array( '文章', 'textarea', '採用情報は現在準備中です。公開まで今しばらくお待ちください。' ),
		) ),
		'contact'   => array( 'お問い合わせページ', '', array(
			'contact_lead'   => array( '説明文', 'textarea', 'ご相談・お問い合わせは以下のフォームよりお願いいたします。' ),
			'contact_type'   => array( 'お問い合わせ内容の選択肢（1行に1つ）', 'textarea', "店舗開業のご相談\n店舗デザインを依頼したい\n施工・各種お見積り\n現地調査を依頼したい\nその他" ),
			'contact_source' => array( '「何を見て知りましたか」の選択肢（1行に1つ）', 'textarea', "ネット検索\nブログ・コラム記事\nInstagram\nご紹介\nその他" ),
			'contact_thanks' => array( '送信後のメッセージ', 'textarea', 'お問い合わせいただきありがとうございます。内容を確認のうえ、担当者よりご連絡いたします。' ),
		) ),
	);
	foreach ( kosei_home_sections() as $i => $k ) {
		$s[ $k ][2] = array(
			$k . '_show'  => array( 'トップページに表示する', 'checkbox', true ),
			$k . '_order' => array( 'トップでの表示順（小さい数字が上）', 'number', ( $i + 1 ) * 10 ),
		) + $s[ $k ][2];
	}
	return $s;
}

function kosei_default( $f ) { return 'image' === $f[1] ? ( $f[2] ? kosei_img( $f[2] ) : '' ) : $f[2]; }

/** 設定値を取得 */
function kosei_opt( $id ) {
	static $d = null;
	if ( null === $d ) {
		$d = array();
		foreach ( kosei_schema() as $sec ) { foreach ( $sec[2] as $k => $f ) { $d[ $k ] = kosei_default( $f ); } }
	}
	return get_theme_mod( 'kosei_' . $id, $d[ $id ] ?? '' );
}
/** 複数行を配列に */
function kosei_lines( $id ) { return array_values( array_filter( array_map( 'trim', explode( "\n", (string) kosei_opt( $id ) ) ), 'strlen' ) ); }
/** 繰り返し項目を配列に（先頭の列が空なら除外） */
function kosei_rows( $id, $cols ) {
	$out = array();
	for ( $i = 1; isset( kosei_schema()[ $id ][2][ "{$id}_{$i}_{$cols[0]}" ] ); $i++ ) {
		$r = array();
		foreach ( $cols as $c ) { $r[ $c ] = kosei_opt( "{$id}_{$i}_{$c}" ); }
		if ( '' !== trim( $r[ $cols[0] ] ) ) { $r['n'] = $i; $out[] = $r; }
	}
	return $out;
}

add_action( 'customize_register', function ( $c ) {
	$san = array( 'text' => 'sanitize_text_field', 'textarea' => 'sanitize_textarea_field', 'email' => 'sanitize_email', 'number' => 'absint', 'image' => 'esc_url_raw', 'color' => 'sanitize_hex_color', 'checkbox' => 'rest_sanitize_boolean' );
	$c->add_panel( 'kosei', array( 'title' => 'サイト内容の編集', 'description' => '編集したいセクションを選んでください。右側にすぐ反映され、「公開」を押すと保存されます。', 'priority' => 5 ) );
	foreach ( kosei_schema() as $key => $s ) {
		$c->add_section( 'kosei_' . $key, array( 'title' => $s[0], 'description' => $s[1], 'panel' => 'kosei' ) );
		foreach ( $s[2] as $id => $f ) {
			$id = 'kosei_' . $id;
			$c->add_setting( $id, array( 'default' => kosei_default( $f ), 'sanitize_callback' => $san[ $f[1] ] ) );
			$a = array( 'label' => $f[0], 'section' => 'kosei_' . $key );
			if ( 'image' === $f[1] ) { $c->add_control( new WP_Customize_Image_Control( $c, $id, $a ) ); }
			elseif ( 'color' === $f[1] ) { $c->add_control( new WP_Customize_Color_Control( $c, $id, $a ) ); }
			else { $c->add_control( $id, $a + array( 'type' => $f[1] ) ); }
		}
		// プレビュー画面に鉛筆アイコンを表示
		if ( isset( $c->selective_refresh ) && ! in_array( $key, array( 'common', 'design' ), true ) ) {
			$ids = array_map( function ( $i ) { return 'kosei_' . $i; }, array_keys( $s[2] ) );
			$c->selective_refresh->add_partial( 'kosei_' . $key, array( 'selector' => '[data-edit="' . $key . '"]', 'settings' => $ids, 'primary_setting' => $ids[0] ) );
		}
	}
} );

/* セクションを開くと、対応するページをプレビューに表示 */
add_action( 'customize_controls_enqueue_scripts', function () {
	$u = array();
	foreach ( kosei_schema() as $k => $s ) { $u[ 'kosei_' . $k ] = in_array( $k, array( 'company', 'recruit', 'contact' ), true ) ? kosei_url( $k ) : home_url( '/' ); }
	wp_add_inline_script( 'customize-controls', 'wp.customize.bind("ready",function(){var u=' . wp_json_encode( $u ) . ';Object.keys(u).forEach(function(k){wp.customize.section(k,function(s){s.expanded.bind(function(o){if(o&&(/(company|recruit|contact)$/.test(k)))wp.customize.previewer.previewUrl.set(u[k])})})})});' );
} );

/* 管理画面の入口：セクション一覧 */
add_action( 'admin_menu', function () {
	add_menu_page( 'サイト編集', 'サイト編集', 'edit_theme_options', 'kosei-edit', 'kosei_edit_page', 'dashicons-layout', 3 );
} );
function kosei_edit_page() {
	$btn = function ( $url, $t, $d ) { echo '<a href="' . esc_url( $url ) . '" style="display:block;padding:18px 20px;background:#fff;border:1px solid #c9dbea;border-radius:6px;text-decoration:none"><strong style="font-size:15px">' . esc_html( $t ) . '</strong><br><span style="color:#50575e">' . esc_html( $d ) . '</span></a>'; };
	$grid = '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:12px;max-width:1100px;margin:12px 0 28px">';
	echo '<div class="wrap"><h1>サイト編集</h1><p>編集したい場所を選んでください。実際の画面を見ながら編集できます。</p>' . $grid;
	foreach ( kosei_schema() as $k => $s ) {
		$page = in_array( $k, array( 'company', 'recruit', 'contact' ), true ) ? kosei_url( $k ) : home_url( '/' );
		$btn( add_query_arg( array( 'autofocus[section]' => 'kosei_' . $k, 'url' => rawurlencode( $page ) ), admin_url( 'customize.php' ) ), $s[0], in_array( $k, kosei_home_sections(), true ) ? ( kosei_opt( $k . '_show' ) ? 'トップに表示中' : 'トップで非表示' ) : '編集する' );
	}
	echo '</div><h2>その他</h2>' . $grid;
	$btn( admin_url( 'edit.php?post_type=kosei_work' ), '施工事例の写真', '追加・変更・並べ替え・削除' );
	$btn( admin_url( 'edit.php?post_type=kosei_inquiry' ), '届いたお問い合わせ', '内容を確認する' );
	$btn( admin_url( 'nav-menus.php' ), 'メニュー', '項目の追加・並べ替え' );
	$btn( add_query_arg( 'autofocus[section]', 'title_tagline', admin_url( 'customize.php' ) ), 'ロゴ', 'ロゴ画像とサイトアイコン' );
	$p = get_page_by_path( 'privacy' );
	if ( $p ) { $btn( get_edit_post_link( $p->ID, 'raw' ), '個人情報の取扱い', '文章を編集する' ); }
	echo '</div></div>';
}
