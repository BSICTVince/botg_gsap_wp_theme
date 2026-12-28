<?php /** Hero. Layout: hero. */ ?>
<section id="top" class="relative bg-lilac overflow-hidden pt-20">
	<div class="layer absolute -top-20 -left-20 w-72 h-72 rounded-full bg-magenta/10" data-depth="0.4"></div>
	<div class="layer absolute bottom-0 right-0 w-96 h-96 rounded-full bg-purple/10" data-depth="0.7"></div>
	<div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-24 grid lg:grid-cols-2 gap-10 items-center">
		<div>
			<?php if ( ! empty( $args['eyebrow'] ) ) : ?><p class="hero-fade text-magenta font-bold uppercase tracking-widest text-xs mb-4"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
			<h1 id="hero-title" class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-purple leading-[1.1]"><?php echo esc_html( $args['title'] ?? '' ); ?></h1>
			<p class="hero-fade mt-6 text-lg max-w-xl"><?php echo esc_html( $args['text'] ?? '' ); ?></p>
			<div class="hero-fade mt-8 flex flex-wrap gap-3">
				<?php if ( ! empty( $args['button'] ) ) : ?><a <?php echo botg_book_attrs(); // phpcs:ignore ?> class="btn magnetic rounded-full bg-magenta text-white font-semibold px-7 py-3.5"><?php echo esc_html( $args['button'] ); ?></a><?php endif; ?>
				<?php if ( ! empty( $args['link']['url'] ) ) : ?><a <?php echo botg_link_attrs( $args['link'] ); // phpcs:ignore ?> class="btn magnetic rounded-full border-2 border-purple text-purple font-semibold px-7 py-3.5"><?php echo esc_html( $args['link']['title'] ); ?></a><?php endif; ?>
			</div>
		</div>
		<div id="scene" class="relative mx-auto w-full max-w-xl">
			<div class="layer" data-depth="0.5"><?php echo botg_img( $args['image'] ?? '', 'hero-photo w-full h-auto rounded-3xl shadow-2xl', null, 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore ?></div>
			<div class="layer absolute -bottom-5 -left-3" data-depth="1.8" aria-hidden="true"><span class="float coin">$</span></div>
			<div class="layer absolute -top-5 -right-3" data-depth="1.2" aria-hidden="true"><span class="float coin">&#10003;</span></div>
		</div>
	</div>
</section>
