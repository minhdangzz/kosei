</main>
<?php $contact = kosei_url( 'contact' ); ?>
<?php if ( ! is_page( 'contact' ) ) : ?>
<section class="cta" data-edit="cta"><div class="wrap">
	<div><h2><?php echo esc_html( kosei_opt( 'cta_ttl' ) ) . kosei_en( 'cta_en' ); ?></h2><p><?php echo kosei_br( kosei_opt( 'cta_text' ) ); ?></p></div>
	<div class="acts">
		<?php if ( kosei_tel() ) : ?><a class="btn btn-line" href="<?php echo esc_url( kosei_tel_href() ); ?>"><?php echo esc_html( kosei_tel() ); ?></a><?php endif; ?>
		<a class="btn" href="<?php echo esc_url( $contact ); ?>">お問い合わせフォームへ</a>
	</div>
</div></section>
<?php endif; ?>
<footer class="foot"><div class="wrap">
	<div>
		<img class="fm" src="<?php echo esc_url( kosei_img( 'logo.svg' ) ); ?>" width="150" height="75" alt="皇盛">
		<p><b><?php echo esc_html( kosei_opt( 'name' ) ); ?></b><br><?php echo esc_html( kosei_opt( 'addr' ) ); ?>
		<?php if ( kosei_tel() ) : ?><br>TEL <a href="<?php echo esc_url( kosei_tel_href() ); ?>"><?php echo esc_html( kosei_tel() ); ?></a><?php endif; ?></p>
	</div>
	<nav aria-label="フッターメニュー"><?php
	wp_nav_menu( array(
		'theme_location' => 'footer',
		'container'      => false,
		'menu_class'     => 'foot-menu',
		'depth'          => 1,
		'fallback_cb'    => function () {
			echo '<ul>';
			foreach ( kosei_pages() as $slug => $p ) {
				if ( 'home' !== $slug ) { echo '<li><a href="' . esc_url( kosei_url( $slug ) ) . '">' . esc_html( $p['title'] ) . '</a></li>'; }
			}
			echo '</ul>';
		},
	) );
	?></nav>
	<div class="copy"><span><?php echo esc_html( str_replace( '[year]', wp_date( 'Y' ), trim( kosei_opt( 'foot_copy' ) ) ?: '© [year] ' . kosei_opt( 'name_en' ) ) ); ?></span><span><?php echo esc_html( kosei_opt( 'foot_note' ) ); ?></span></div>
</div></footer>
<div class="bar">
	<?php if ( kosei_tel() ) : ?><a href="<?php echo esc_url( kosei_tel_href() ); ?>">電話する</a><?php endif; ?>
	<a href="<?php echo esc_url( is_page( 'contact' ) ? '#contact-form' : $contact ); ?>">お問い合わせ</a>
</div>
<?php ob_end_flush(); ?>
<?php wp_footer(); ?>
</body>
</html>
