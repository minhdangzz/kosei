<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php ob_start( 'kosei_name_html' ); // footer.php で終了 ?>
<a class="skip" href="#main">本文へ移動</a>
<header class="top"><div class="in">
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php
		$logo = get_theme_mod( 'custom_logo' );
		if ( $logo ) {
			echo wp_get_attachment_image( $logo, 'medium', false, array( 'class' => 'custom-logo', 'alt' => '皇盛' ) );
		} else {
			echo '<img src="' . esc_url( kosei_img( 'logo.svg' ) ) . '" width="124" height="62" alt="皇盛">';
		}
		?>
		<span><b><?php echo esc_html( kosei_opt( 'name' ) ); ?></b><small><?php echo esc_html( kosei_opt( 'name_en' ) ); ?></small></span>
	</a>
	<nav class="nav" id="nav" aria-label="メインメニュー"><?php kosei_menu(); ?></nav>
	<?php if ( kosei_tel() ) : ?><a class="tel" href="<?php echo esc_url( kosei_tel_href() ); ?>"><?php echo esc_html( kosei_tel() ); ?></a><?php endif; ?>
	<a class="btn btn-red" href="<?php echo esc_url( kosei_url( 'contact' ) ); ?>">お問い合わせ</a>
	<button class="burger" type="button" aria-controls="nav" aria-expanded="false" aria-label="メニューを開く"><i></i><i></i><i></i></button>
</div></header>
<main id="main">
