<?php
/** Blog post: its own text in the editor, plus the "Blog post" fields. */
get_header();
the_post();
$botg_id      = get_the_ID();
$botg_text    = apply_filters( 'the_content', get_the_content() );
$botg_minutes = max( 1, (int) round( str_word_count( wp_strip_all_tags( $botg_text ) ) / 220 ) );
$botg_points  = botg_field( 'key_points' );
$botg_related = botg_field( 'related' );
$botg_more    = get_posts( $botg_related ? array( 'post__in' => $botg_related, 'orderby' => 'post__in' ) : array( 'numberposts' => 4, 'post__not_in' => array( $botg_id ) ) );
$botg_summary = botg_field( 'summary' );
botg_hero(
	get_the_title(),
	$botg_summary ? $botg_summary : ( has_excerpt() ? get_the_excerpt() : '' ),
	array( array( 'Resources', '/resources/' ), array( 'Blog', '/blog/' ) ),
	'<p>By ' . esc_html( botg_author( $botg_id ) ) . ' &middot; <time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date( 'j F Y' ) ) . '</time> &middot; ' . $botg_minutes . ' minute read</p>'
);
?>
<section class="s-sec"><div class="wrap aside">
	<article class="prose reveal">
		<?php echo has_post_thumbnail() ? get_the_post_thumbnail( null, 'large', array( 'class' => 'cover' ) ) : ''; ?>
		<?php if ( $botg_points ) : ?><div class="keypoints"><h2>Key points</h2><ul><?php foreach ( $botg_points as $botg_point ) : ?><li><?php echo esc_html( $botg_point['text'] ); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
		<?php echo $botg_text; // phpcs:ignore ?>
	</article>
	<aside>
		<?php if ( $botg_more ) : ?><div class="box"><h4>More posts</h4><?php foreach ( $botg_more as $botg_post ) : ?><a href="<?php echo esc_url( get_permalink( $botg_post ) ); ?>"><?php echo esc_html( get_the_title( $botg_post ) ); ?></a><?php endforeach; ?></div><?php endif; ?>
		<?php botg_consult_box(); ?>
	</aside>
</div></section>
<?php
botg_render_sections( botg_field( 'sections' ) );
$botg_show = botg_field( 'show_cta' );
if ( null === $botg_show || $botg_show ) {
	botg_next_step();
}
get_footer();
