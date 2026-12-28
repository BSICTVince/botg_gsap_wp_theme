<div class="btns"><?php foreach ( (array) ( $args['items'] ?? array() ) as $item ) :
	$booking = ! empty( $item['booking'] );
	if ( ! $booking && empty( $item['link']['url'] ) ) {
		continue;
	}
	?><a class="btn<?php echo 'gold' === ( $item['style'] ?? '' ) ? ' gold' : ''; ?>" <?php echo $booking ? botg_book_attrs() : botg_link_attrs( $item['link'] ); // phpcs:ignore ?>><?php echo esc_html( ! empty( $item['link']['title'] ) ? $item['link']['title'] : 'Book a free consultation' ); ?></a><?php endforeach; ?></div>
