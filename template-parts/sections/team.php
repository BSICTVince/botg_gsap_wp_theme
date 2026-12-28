<?php /** Team photos beside text. */ ?>
<section<?php echo botg_anchor( $args, 'about' ); // phpcs:ignore ?> class="py-16 lg:py-24">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-10 items-center">
		<div class="clip"><div class="grid grid-cols-3 gap-3">
			<?php foreach ( (array) ( $args['people'] ?? array() ) as $person ) : ?>
				<figure class="m-0"><?php echo botg_img( $person['image'], 'w-full aspect-[3/4] object-cover object-[50%_20%] rounded-2xl', $person['name'], 'medium_large' ); // phpcs:ignore ?><figcaption class="mt-2 text-center font-bold text-purple"><?php echo esc_html( $person['name'] ); ?></figcaption></figure>
			<?php endforeach; ?>
		</div></div>
		<div>
			<h2 class="reveal-lines text-3xl sm:text-4xl font-extrabold text-purple mb-4"><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
			<div class="reveal space-y-4"><?php echo wp_kses_post( $args['text'] ?? '' ); ?></div>
		</div>
	</div>
</section>
