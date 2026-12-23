<?php get_header(); ?>
<section class="hero" data-edit="hero">
	<img class="bg" src="<?php echo esc_url( kosei_opt( 'hero_img' ) ?: kosei_img( 'hero.jpg' ) ); ?>" alt="" fetchpriority="high">
	<div class="panel">
		<?php if ( kosei_opt( 'hero_label' ) || kosei_opt( 'hero_label_en' ) ) : ?>
		<div class="label"><b><?php echo esc_html( kosei_opt( 'hero_label' ) ); ?></b> <span lang="en"><?php echo esc_html( kosei_opt( 'hero_label_en' ) ); ?></span></div>
		<?php endif; ?>
		<div class="mark"><img src="<?php echo esc_url( kosei_img( 'logo.svg' ) ); ?>" width="172" height="86" alt="皇盛"><span><?php echo kosei_br( kosei_opt( 'hero_sub' ) ); ?></span></div>
		<h1><?php echo esc_html( kosei_opt( 'hero_ttl' ) ); ?></h1>
		<?php kosei_paras( kosei_opt( 'hero_text' ) ); ?>
		<div class="acts">
			<a class="btn btn-red" href="<?php echo esc_url( kosei_url( 'contact' ) ); ?>">お問い合わせ</a>
			<a class="btn btn-soft" href="<?php echo esc_url( kosei_url( 'works' ) ); ?>">施工事例を見る</a>
		</div>
	</div>
</section>
<?php
$order = array();
foreach ( kosei_home_sections() as $i => $k ) {
	if ( kosei_opt( $k . '_show' ) ) { $order[ $k ] = (int) kosei_opt( $k . '_order' ) * 100 + $i; }
}
asort( $order );
foreach ( array_keys( $order ) as $k ) { call_user_func( 'kosei_s_' . $k ); }

// 固定ページ「トップページ」に書いた本文があれば追加表示
if ( is_page() ) {
	while ( have_posts() ) {
		the_post();
		if ( '' !== trim( get_post()->post_content ) && false === strpos( get_post()->post_content, '"className":"sec' ) ) { kosei_page_body(); }
	}
}
get_footer();
