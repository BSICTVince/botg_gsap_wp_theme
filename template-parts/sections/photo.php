<?php /** Photo that starts small and grows to the whole screen, then shows the message. */ ?>
<section<?php echo botg_anchor( $args ); // phpcs:ignore ?> data-family>
	<div class="fam-stage">
		<figure class="fam-frame"><?php echo botg_img( $args['image'] ?? '', '', null, 'full' ); // phpcs:ignore ?></figure>
		<div class="fam-text">
			<h2><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
			<p><?php echo esc_html( $args['text'] ?? '' ); ?></p>
			<?php if ( ! empty( $args['button'] ) ) : ?><a <?php echo botg_book_attrs(); // phpcs:ignore ?> class="btn magnetic inline-block rounded-full bg-gold text-purple font-bold px-8 py-4"><?php echo esc_html( $args['button'] ); ?></a><?php endif; ?>
		</div>
	</div>
</section>
