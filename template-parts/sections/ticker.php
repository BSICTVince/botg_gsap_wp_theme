<?php /** Scrolling text strip. Decorative, so screen readers skip it. Printed twice for a seamless loop. */ ?>
<section class="bg-purple text-white py-4 overflow-hidden" aria-hidden="true">
	<div class="marquee text-lg font-bold whitespace-nowrap">
		<?php for ( $i = 0; $i < 2; $i++ ) : foreach ( (array) ( $args['items'] ?? array() ) as $item ) : ?><span><?php echo esc_html( $item['text'] ); ?></span><span class="text-gold">&#10022;</span><?php endforeach; endfor; ?>
	</div>
</section>
