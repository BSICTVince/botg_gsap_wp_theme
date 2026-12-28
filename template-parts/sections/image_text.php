<?php /** Photo beside text. */ $flip = ! empty( $args['flip'] ); ?>
<section<?php echo botg_anchor( $args ); // phpcs:ignore ?> class="py-16 lg:py-24">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-10 items-center">
		<div class="order-2 <?php echo $flip ? 'lg:order-2' : 'lg:order-1'; ?>">
			<h2 class="reveal text-3xl sm:text-4xl font-extrabold text-purple mb-4"><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
			<div class="reveal mb-6 space-y-4"><?php echo wp_kses_post( $args['text'] ?? '' ); ?></div>
			<?php if ( ! empty( $args['link']['url'] ) ) : ?><a <?php echo botg_link_attrs( $args['link'] ); // phpcs:ignore ?> class="reveal text-magenta font-semibold underline"><?php echo esc_html( $args['link']['title'] ); ?></a><?php endif; ?>
		</div>
		<div class="order-1 <?php echo $flip ? 'lg:order-1' : 'lg:order-2'; ?> clip"><div class="ph ar-16x9"><div class="inner"><?php echo botg_img( $args['image'] ?? '', 'w-full h-full object-cover' ); // phpcs:ignore ?></div></div></div>
	</div>
</section>
