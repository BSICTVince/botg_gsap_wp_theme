<?php
/** Testimonials. */
get_header();
list( $botg_title, $botg_lead ) = botg_list_text( 'testimonial', 'Client stories', 'What working with us looks like.' );
botg_hero( $botg_title, $botg_lead, array( array( 'About Us', '/about/' ) ), '', 'Testimonials' );
$botg_google = botg_reviews();
if ( $botg_google ) {
	echo '<section class="s-sec"><div class="wrap">';
	botg_reviews_head();
	echo '<div class="gr-wall">';
	foreach ( $botg_google['reviews'] as $botg_review ) {
		get_template_part( 'template-parts/review', null, array( 'review' => $botg_review, 'class' => 's-quote' ) );
	}
	echo '</div></div></section>';
}
if ( have_posts() ) {
	echo '<section class="s-sec"><div class="wrap"><div class="grid g3">';
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/quote', null, array( 'id' => get_the_ID() ) );
	}
	echo '</div></div></section>';
}
botg_next_step();
get_footer();
