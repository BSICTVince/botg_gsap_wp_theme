<?php
/** Client stories: typed in here, else Google reviews, else the published Testimonials. Hidden when there are none. */
$items = array_filter( (array) ( $args['items'] ?? array() ), function ( $item ) {
	return ! empty( $item['text'] );
} );
$google = $items ? array() : array_slice( botg_reviews()['reviews'] ?? array(), 0, 3 );
if ( ! $items && ! $google && post_type_exists( 'testimonial' ) ) {
	foreach ( get_posts( array( 'post_type' => 'testimonial', 'numberposts' => 3 ) ) as $story ) {
		$name    = get_post_meta( $story->ID, 'author_name', true );
		$items[] = array( 'text' => get_post_meta( $story->ID, 'quote', true ), 'name' => $name ? $name : $story->post_title, 'business' => get_post_meta( $story->ID, 'author_business', true ) );
	}
}
if ( ! $items && ! $google ) {
	return;
}
?>
<section<?php echo botg_anchor( $args, 'stories' ); // phpcs:ignore ?> class="py-16 lg:py-24">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<h2 class="reveal text-3xl sm:text-4xl font-extrabold text-purple mb-10"><?php echo esc_html( $args['title'] ?? 'Client stories' ); ?></h2>
		<?php if ( $google ) { botg_reviews_head(); } ?>
		<div class="stories grid gap-6 <?php echo count( $google ? $google : $items ) > 1 ? 'md:grid-cols-2 lg:grid-cols-3' : 'max-w-3xl'; ?>">
			<?php foreach ( $google as $review ) { get_template_part( 'template-parts/review', null, array( 'review' => $review, 'class' => 'tilt', 'cut' => 230 ) ); } ?>
			<?php foreach ( $items as $item ) : ?>
				<figure class="tilt rounded-2xl border border-purple/10 p-6"><div class="s-mark" aria-hidden="true">&ldquo;</div><blockquote><?php echo esc_html( $item['text'] ); ?></blockquote><figcaption class="mt-3 font-semibold text-purple text-sm"><?php echo esc_html( implode( ', ', array_filter( array( $item['name'], $item['business'] ) ) ) ); ?></figcaption></figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
