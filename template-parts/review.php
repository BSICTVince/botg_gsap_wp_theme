<?php
/** One Google review. args: review, class, cut (letters to show before "Read the full review"; 0 shows it all). */
$review = $args['review'];
$slug   = 'review-' . sanitize_title( $review['name'] );
$text   = trim( $review['text'] );
$cut    = (int) ( $args['cut'] ?? 0 );
$short  = $cut && mb_strlen( $text ) > $cut;
if ( $short ) {
	$text = preg_replace( '/\s+\S*$/u', '', mb_substr( $text, 0, $cut ) ) . '...';
}
?>
<figure class="gr-card <?php echo esc_attr( $args['class'] ?? '' ); ?>"<?php echo $cut ? '' : ' id="' . esc_attr( $slug ) . '"'; ?>>
	<div class="stars" role="img" aria-label="<?php echo (int) $review['rating']; ?> out of 5"><?php echo esc_html( str_repeat( "\u{2605}", min( 5, (int) $review['rating'] ) ) ); ?></div>
	<blockquote><?php echo wpautop( esc_html( $text ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php if ( $short ) : ?><a class="gr-more" href="<?php echo esc_url( get_post_type_archive_link( 'testimonial' ) . '#' . $slug ); ?>">Read the full review</a><?php endif; ?></blockquote>
	<figcaption><b><?php echo esc_html( $review['name'] ); ?></b><small>Google review, <?php echo esc_html( $review['when'] ); ?></small></figcaption>
</figure>
