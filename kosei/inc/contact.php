<?php
/** お問い合わせフォーム：メール送信＋管理画面への保存 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	register_post_type( 'kosei_inquiry', array(
		'labels'       => array( 'name' => 'お問い合わせ', 'singular_name' => 'お問い合わせ', 'edit_item' => 'お問い合わせの詳細' ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => false,
		'menu_icon'    => 'dashicons-email-alt',
		'supports'     => array( 'title', 'editor' ),
		// 個人情報を含むため管理者のみ
		'capabilities' => array_merge( array_fill_keys( array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts' ), 'manage_options' ), array( 'create_posts' => 'do_not_allow' ) ),
		'map_meta_cap' => false,
	) );
} );

function kosei_fields() {
	return array(
		'type'    => array( 'お問い合わせ内容', 'radio', true, kosei_lines( 'contact_type' ) ?: array( 'その他' ), '' ),
		'name'    => array( 'お名前', 'text', true, 'name', '' ),
		'kana'    => array( 'フリガナ', 'text', true, 'off', '' ),
		'email'   => array( 'メールアドレス', 'email', true, 'email', '' ),
		'tel'     => array( '電話番号', 'tel', true, 'tel', '' ),
		'address' => array( 'ご住所', 'text', true, 'street-address', '' ),
		'source'  => array( '何を見て当社HPを知りましたか？', 'checkbox', false, kosei_lines( 'contact_source' ), '' ),
		'message' => array( 'お問い合わせ内容の詳細', 'textarea', true, '', '' ),
	);
}

function kosei_contact_state( $set = null ) {
	static $s = array( 'values' => array(), 'errors' => array() );
	if ( null !== $set ) { $s = $set; }
	return $s;
}

add_action( 'template_redirect', function () {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_POST['kc_send'] ) ) { return; }
	$post = wp_unslash( $_POST );
	$v = array();
	$e = array();
	foreach ( kosei_fields() as $k => $f ) {
		$raw = $post[ 'kc_' . $k ] ?? '';
		if ( 'checkbox' === $f[1] ) {
			$v[ $k ] = array_values( array_intersect( $f[3], array_filter( (array) $raw, 'is_string' ) ) );
			continue;
		}
		$raw = is_string( $raw ) ? $raw : '';
		$v[ $k ] = 'textarea' === $f[1] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		if ( 'radio' === $f[1] && ! in_array( $v[ $k ], $f[3], true ) ) { $v[ $k ] = ''; }
		if ( $f[2] && '' === $v[ $k ] ) { $e[ $k ] = $f[0] . ( 'radio' === $f[1] ? 'を選択してください。' : 'を入力してください。' ); }
		elseif ( mb_strlen( $v[ $k ] ) > ( 'textarea' === $f[1] ? 5000 : 200 ) ) { $e[ $k ] = $f[0] . 'が長すぎます。'; }
	}
	if ( empty( $e['email'] ) && ! is_email( $v['email'] ) ) { $e['email'] = 'メールアドレスの形式をご確認ください。'; }
	if ( empty( $e['tel'] ) && ! preg_match( '/^[0-9+\-() ]{9,20}$/', mb_convert_kana( $v['tel'], 'as' ) ) ) { $e['tel'] = '電話番号の形式をご確認ください。'; }
	if ( empty( $post['kc_agree'] ) ) { $e['agree'] = '個人情報の取扱いへの同意が必要です。'; }

	$done = add_query_arg( 'sent', '1', get_permalink( get_queried_object_id() ) ) . '#contact-form';
	if ( ! empty( $post['kc_website'] ) ) { wp_safe_redirect( $done ); exit; } // bot

	$key = 'kosei_rl_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
	$hit = (int) get_transient( $key );
	if ( ! $e && $hit >= 5 ) { $e['form'] = '短時間に多くの送信がありました。しばらく時間をおいてお試しください。'; }
	if ( $e ) { kosei_contact_state( array( 'values' => $v, 'errors' => $e ) ); return; }

	$body = '';
	foreach ( kosei_fields() as $k => $f ) { $body .= '【' . $f[0] . "】\n" . ( is_array( $v[ $k ] ) ? ( implode( '、', $v[ $k ] ) ?: '未回答' ) : $v[ $k ] ) . "\n\n"; }
	$saved = wp_insert_post( wp_slash( array( 'post_type' => 'kosei_inquiry', 'post_status' => 'private', 'post_title' => $v['name'] . ' 様：' . $v['type'], 'post_content' => $body ) ) );
	$to    = kosei_opt( 'mail' ) ?: get_option( 'admin_email' );
	$mail  = wp_mail( $to, '【HPお問い合わせ】' . $v['type'] . '／' . $v['name'] . ' 様', $body, array( 'Reply-To: ' . sanitize_email( $v['email'] ) ) );
	if ( ! $mail && ( ! $saved || is_wp_error( $saved ) ) ) {
		kosei_contact_state( array( 'values' => $v, 'errors' => array( 'form' => '送信できませんでした。お手数ですが、時間をおいて再度お試しください。' ) ) );
		return;
	}
	set_transient( $key, $hit + 1, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( $done );
	exit;
} );

add_shortcode( 'kosei_contact', function () {
	if ( isset( $_GET['sent'] ) ) {
		return '<div class="note ok" id="contact-form" role="status"><h2>お問い合わせを受け付けました</h2><p>' . kosei_br( kosei_opt( 'contact_thanks' ) ) . '</p></div>';
	}
	$s = kosei_contact_state();
	$v = $s['values'];
	$e = $s['errors'];
	$err = function ( $k ) use ( $e ) { return isset( $e[ $k ] ) ? '<p class="err" id="err_' . $k . '">' . esc_html( $e[ $k ] ) . '</p>' : ''; };
	ob_start();
	?>
<form class="form" id="contact-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>#contact-form">
	<?php if ( $e ) : ?><div class="note" role="alert"><?php echo esc_html( $e['form'] ?? '入力内容をご確認ください。未入力または修正が必要な項目があります。' ); ?></div><?php endif; ?>
	<?php foreach ( kosei_fields() as $k => $f ) :
		if ( array() === $f[3] ) { continue; }
		$n    = 'kc_' . $k;
		$cur  = $v[ $k ] ?? ( 'checkbox' === $f[1] ? array() : '' );
		$tag  = $f[2] ? '<span class="req">必須</span>' : '<span class="opt">任意</span>';
		$aria = isset( $e[ $k ] ) ? ' aria-invalid="true" aria-describedby="err_' . $k . '"' : '';
		if ( is_array( $f[3] ) ) : ?>
	<div class="row" role="<?php echo 'radio' === $f[1] ? 'radiogroup' : 'group'; ?>" aria-labelledby="l_<?php echo esc_attr( $k ); ?>">
		<div class="l" id="l_<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $f[0] ) . $tag; ?></div>
		<div><div class="ch"><?php foreach ( $f[3] as $o ) : ?>
			<label><input type="<?php echo esc_attr( $f[1] ); ?>" name="<?php echo esc_attr( $n . ( 'checkbox' === $f[1] ? '[]' : '' ) ); ?>" value="<?php echo esc_attr( $o ); ?>"<?php checked( in_array( $o, (array) $cur, true ) ); echo $f[2] ? ' required' : ''; ?>><?php echo esc_html( $o ); ?></label>
		<?php endforeach; ?></div><?php echo $err( $k ); ?></div>
	</div>
		<?php else : ?>
	<div class="row">
		<label class="l" for="<?php echo esc_attr( $n ); ?>"><?php echo esc_html( $f[0] ) . $tag; ?></label>
		<div><?php if ( 'textarea' === $f[1] ) : ?>
			<textarea id="<?php echo esc_attr( $n ); ?>" name="<?php echo esc_attr( $n ); ?>" maxlength="5000" required<?php echo $aria; ?>><?php echo esc_textarea( $cur ); ?></textarea>
		<?php else : ?>
			<input type="<?php echo esc_attr( $f[1] ); ?>" id="<?php echo esc_attr( $n ); ?>" name="<?php echo esc_attr( $n ); ?>" value="<?php echo esc_attr( $cur ); ?>" autocomplete="<?php echo esc_attr( $f[3] ); ?>" maxlength="200" required<?php echo $aria; ?>>
		<?php endif; echo $err( $k ); ?></div>
	</div>
		<?php endif; endforeach; ?>
	<div class="hp" aria-hidden="true"><label>Website<input type="text" name="kc_website" tabindex="-1" autocomplete="off"></label></div>
	<div class="agree">
		<div><label><input type="checkbox" name="kc_agree" value="1" required>個人情報の取扱いに同意する</label>
		<a href="<?php echo esc_url( kosei_url( 'privacy' ) ); ?>" target="_blank" rel="noopener">個人情報の取扱いについて</a><?php echo $err( 'agree' ); ?></div>
		<button class="btn btn-red" type="submit" name="kc_send" value="1">送信する</button>
	</div>
</form>
	<?php
	return ob_get_clean();
} );
