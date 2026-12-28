<?php
/** Testimonials. */
get_header();
list( $botg_title, $botg_lead ) = botg_list_text( 'testimonial', 'Client stories', 'What working with us looks like.' );
botg_hero( $botg_title, $botg_lead, array( array( 'About Us', '/about/' ) ) );
echo '<section class="s-sec"><div class="wrap"><div class="grid g3">';
while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/quote', null, array( 'id' => get_the_ID() ) );
}
echo '</div></div></section>';
botg_next_step();
get_footer();
