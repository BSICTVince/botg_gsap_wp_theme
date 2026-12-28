<?php /** Call to action band. */ ?>
<section<?php echo botg_anchor( $args ); // phpcs:ignore ?> class="s-band reveal"><div class="wrap">
	<h2><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
	<?php if ( ! empty( $args['text'] ) ) : ?><p><?php echo esc_html( $args['text'] ); ?></p><?php endif; ?>
	<?php if ( ! empty( $args['button'] ) ) : ?><a class="btn magnetic gold" <?php echo botg_link_attrs( $args['link'] ?? array() ); // phpcs:ignore ?>><?php echo esc_html( $args['button'] ); ?></a><?php endif; ?>
</div></section>
