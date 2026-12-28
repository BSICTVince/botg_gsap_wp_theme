<?php
/** One testimonial. */
$id     = $args['id'];
$name   = get_post_meta( $id, 'author_name', true );
$rating = min( 5, (int) get_post_meta( $id, 'rating', true ) );
?>
<figure class="s-quote reveal">
	<?php if ( $rating ) : ?><div class="stars" role="img" aria-label="<?php echo esc_attr( $rating ); ?> out of 5"><?php echo esc_html( str_repeat( "\u{2605}", $rating ) ); ?></div><?php endif; ?>
	<blockquote><?php echo esc_html( get_post_meta( $id, 'quote', true ) ); ?></blockquote>
	<figcaption><b><?php echo esc_html( $name ? $name : get_the_title( $id ) ); ?></b><br><?php echo esc_html( get_post_meta( $id, 'author_business', true ) ); ?></figcaption>
</figure>
