<?php /** Booking card. */ ?>
<section<?php echo botg_anchor( $args ); // phpcs:ignore ?> class="book s-sec"><div class="wrap"><div class="book-card">
	<?php if ( ! empty( $args['small'] ) ) : ?><small><?php echo esc_html( $args['small'] ); ?></small><?php endif; ?>
	<h2><?php echo esc_html( $args['title'] ?? '' ); ?></h2><p><?php echo esc_html( $args['text'] ?? '' ); ?></p>
	<a class="btn gold" <?php echo botg_book_attrs(); // phpcs:ignore ?>><?php echo esc_html( ! empty( $args['button'] ) ? $args['button'] : 'Book a time' ); ?></a>
</div></div></section>
