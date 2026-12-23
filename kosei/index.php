<?php
/** 固定ページ・投稿・一覧・404 */
get_header();
if ( is_404() ) { $title = 'ページが見つかりません'; }
elseif ( is_singular() ) { $title = get_the_title( get_queried_object_id() ); }
elseif ( is_search() ) { $title = '検索結果'; }
elseif ( is_archive() ) { $title = get_the_archive_title(); }
else { $title = 'お知らせ'; }
?>
<div class="phead"><div class="wrap">
	<nav class="crumb" aria-label="パンくずリスト"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a><span aria-hidden="true">&gt;</span><?php echo esc_html( wp_strip_all_tags( $title ) ); ?></nav>
	<h1><?php echo esc_html( wp_strip_all_tags( $title ) ); ?></h1>
</div></div>
<?php if ( is_404() ) : ?>
	<div class="sec"><p>お探しのページは移動または削除された可能性があります。</p><p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページへ戻る</a></p></div>
<?php elseif ( is_page() ) : while ( have_posts() ) : the_post(); kosei_page_body(); endwhile; ?>
<?php elseif ( is_singular() ) : while ( have_posts() ) : the_post(); ?>
	<article class="sec"><div class="entry"><p><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p><?php the_content(); ?></div></article>
<?php endwhile; else : ?>
	<div class="sec"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<p><?php echo esc_html( get_the_date() ); ?>　<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
	<?php endwhile; the_posts_pagination(); else : ?><p>記事はまだありません。</p><?php endif; ?></div>
<?php endif;
get_footer();
