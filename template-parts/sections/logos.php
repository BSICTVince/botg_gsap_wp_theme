<?php
/** Logos: a moving strip on the homepage, a plain row on other pages. */
$items = array_filter( (array) ( $args['items'] ?? array() ), function ( $item ) {
	return ! empty( $item['image'] );
} );
if ( ! $items ) {
	return;
}
if ( ! is_front_page() ) : ?>
<section<?php echo botg_anchor( $args ); // phpcs:ignore ?> class="s-sec tint"><div class="wrap">
	<?php if ( ! empty( $args['title'] ) ) : ?><h2 class="center"><?php echo esc_html( $args['title'] ); ?></h2><?php endif; ?>
	<div class="logos"><?php foreach ( $items as $item ) { echo botg_img( $item['image'], '', $item['name'], 'medium' ); } // phpcs:ignore ?></div>
</div></section>
<?php return; endif; ?>
<section<?php echo botg_anchor( $args, 'partners' ); // phpcs:ignore ?> class="bg-lilac py-12 overflow-hidden">
	<p class="text-center uppercase text-xs font-bold tracking-[0.2em] mb-8 px-4"><?php echo esc_html( $args['title'] ?? '' ); ?></p>
	<div class="marquee">
		<?php for ( $i = 0; $i < 2; $i++ ) : foreach ( $items as $item ) : ?>
			<div class="w-40 h-20 shrink-0 flex items-center justify-center"<?php echo $i ? ' aria-hidden="true"' : ''; ?>><?php echo botg_img( $item['image'], 'max-h-20 w-auto mix-blend-multiply', $item['name'], 'medium', array( 'loading' => 'eager' ) ); // phpcs:ignore ?></div>
		<?php endforeach; endfor; ?>
	</div>
</section>
