<?php /** Up to three numbered steps beside stacking ledgers and a rising line. */ ?>
<section<?php echo botg_anchor( $args, 'advice' ); // phpcs:ignore ?> data-advice class="bg-purple text-white overflow-hidden">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-screen py-20 grid lg:grid-cols-2 gap-10 items-center">
		<div>
			<h2 class="text-3xl sm:text-4xl font-extrabold mb-4"><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
			<p class="text-white/80 mb-8 max-w-xl"><?php echo esc_html( $args['text'] ?? '' ); ?></p>
			<ol class="space-y-4">
				<?php foreach ( array_values( (array) ( $args['items'] ?? array() ) ) as $i => $item ) : ?>
					<li class="point flex gap-4 items-start"><span class="shrink-0 w-9 h-9 rounded-full bg-gold text-purple font-bold flex items-center justify-center"><?php echo (int) $i + 1; ?></span><div><b><?php echo esc_html( $item['title'] ); ?></b><br><span class="text-white/70 text-sm"><?php echo esc_html( $item['text'] ); ?></span></div></li>
				<?php endforeach; ?>
			</ol>
		</div>
		<div>
			<svg viewBox="0 0 400 300" class="w-full" role="img" aria-label="Ledger books stacking up beside a rising line">
				<g transform="translate(30 270)">
					<g class="sbook"><rect y="-26" width="150" height="26" rx="4" fill="#F4EEF8"/><rect x="10" y="-20" width="130" height="4" rx="2" fill="#A80C7A"/></g>
					<g class="sbook"><rect x="10" y="-54" width="130" height="26" rx="4" fill="#F5B301"/><rect x="20" y="-48" width="110" height="4" rx="2" fill="#4B196F"/></g>
					<g class="sbook"><rect x="4" y="-82" width="142" height="26" rx="4" fill="#A80C7A"/><rect x="14" y="-76" width="122" height="4" rx="2" fill="#F4EEF8"/></g>
				</g>
				<path d="M200 280 H390 M200 280 V40" stroke="#ffffff55" stroke-width="2" fill="none"/>
				<path id="line" d="M210 250 C250 240 270 200 300 190 S350 130 385 60" stroke="#F5B301" stroke-width="5" fill="none" stroke-linecap="round"/>
			</svg>
		</div>
	</div>
</section>
