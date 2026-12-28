<div class="grid g3"><?php foreach ( (array) ( $args['items'] ?? array() ) as $item ) :
	$linked = ! empty( $item['link']['url'] );
	?>
	<<?php echo $linked ? 'a ' . botg_link_attrs( $item['link'] ) : 'div'; // phpcs:ignore ?> class="s-card reveal"><?php echo botg_img( $item['image'] ?? '', 'thumb', null, 'medium_large' ); // phpcs:ignore ?><h3><?php echo esc_html( $item['title'] ); ?></h3><p><?php echo esc_html( $item['text'] ); ?></p><?php if ( $linked ) : ?><span class="more"><?php echo esc_html( ! empty( $item['link']['title'] ) ? $item['link']['title'] : 'Read more' ); ?></span><?php endif; ?></<?php echo $linked ? 'a' : 'div'; ?>>
<?php endforeach; ?></div>
