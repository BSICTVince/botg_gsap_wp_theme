<?php
/** Partners. */
get_header();
list( $botg_title, $botg_lead ) = botg_list_text( 'integration', 'Software we work with', 'Cloud tools we set up, connect and support.' );
botg_hero( $botg_title, $botg_lead, array(), '', 'Partners' );
echo '<section class="s-sec"><div class="wrap"><div class="grid g3">';
while ( have_posts() ) {
	the_post();
	botg_card( get_the_ID(), botg_partner_logo( get_the_ID() ) );
}
echo '</div></div></section>';
get_template_part( 'template-parts/sections/logos', null, array( 'title' => 'Certifications and memberships', 'items' => botg_option( 'certs', array() ) ) );
botg_next_step();
get_footer();
