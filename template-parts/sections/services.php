<?php /** Services: a sideways slideshow on computers (the JavaScript box of the homepage), a grid on phones. */ ?>
<section<?php echo botg_anchor( $args, 'services' ); // phpcs:ignore ?> data-deck class="py-16 lg:py-24 bg-lilac">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<h2 class="reveal text-3xl sm:text-4xl font-extrabold text-purple mb-3"><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
		<p class="reveal max-w-2xl mb-10"><?php echo esc_html( $args['text'] ?? '' ); ?></p>
		<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6" id="cards">
			<?php foreach ( (array) ( $args['items'] ?? array() ) as $item ) : $url = ! empty( $item['link']['url'] ) ? botg_local_url( $item['link']['url'] ) : ''; ?>
				<article class="card tilt bg-white rounded-2xl p-4 shadow-sm" data-link="<?php echo esc_url( $url ); ?>">
					<div class="clip"><div class="ph ar-3x2"><div class="inner"><?php echo botg_img( $item['image'], '', $item['title'], 'large', array( 'loading' => 'eager' ) ); // phpcs:ignore ?></div></div></div>
					<h3 class="font-bold text-purple mt-4"><?php echo $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $item['title'] ) . '</a>' : esc_html( $item['title'] ); ?></h3>
					<p class="text-sm mt-1"><?php echo esc_html( $item['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
