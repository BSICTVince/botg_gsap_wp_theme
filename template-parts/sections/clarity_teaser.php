<?php
/** Invitation to the free Clarity Check: text, ticks and a button beside the shoebox. */
$items = array_filter( array_column( array_filter( (array) ( $args['items'] ?? array() ), 'is_array' ), 'title' ) );
?>
<section<?php echo botg_anchor( $args, 'clarity' ); // phpcs:ignore ?> class="bg-lilac py-16 lg:py-24">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center bg-white rounded-3xl p-6 sm:p-10 lg:p-14">
			<div>
				<?php if ( ! empty( $args['eyebrow'] ) ) : ?><p class="reveal text-magenta font-bold text-sm mb-3"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
				<h2 class="reveal text-3xl sm:text-4xl font-extrabold text-purple mb-4"><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
				<p class="reveal mb-6"><?php echo esc_html( $args['text'] ?? '' ); ?></p>
				<?php if ( $items ) : ?>
					<ul class="reveal space-y-3 mb-8">
						<?php foreach ( $items as $item ) : ?>
							<li class="flex gap-3 items-start"><span class="shrink-0 w-6 h-6 rounded-full bg-gold text-purple text-sm font-bold flex items-center justify-center" aria-hidden="true">&#10003;</span><span><?php echo esc_html( $item ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( ! empty( $args['link']['url'] ) ) : ?><a <?php echo botg_link_attrs( $args['link'] ); // phpcs:ignore ?> class="btn inline-block rounded-full bg-magenta text-white font-semibold px-7 py-3.5"><?php echo esc_html( $args['link']['title'] ); ?></a><?php endif; ?>
			</div>
			<div class="reveal bg-lilac rounded-2xl p-6 flex items-center justify-center"><?php echo botg_img( $args['image'] ?? '', 'w-full max-w-md h-auto mix-blend-multiply' ); // phpcs:ignore ?></div>
		</div>
	</div>
</section>
