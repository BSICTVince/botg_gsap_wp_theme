<?php
/** The calculators, from Weavit > Modules > Calculators. */
if ( function_exists( 'weavit_render_calc_desk' ) && weavit_calc_desk_enabled() ) {
	echo '<section' . botg_anchor( $args ) . ' class="s-sec"><div class="wrap">' . weavit_render_calc_desk( array( 'start' => $args['start'] ?? '', 'toolkits' => ! empty( $args['toolkits'] ) ) ) . '</div></section>'; // phpcs:ignore
}
