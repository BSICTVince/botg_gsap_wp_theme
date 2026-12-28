<?php
/** Business guides. */
get_header();
list( $botg_title, $botg_lead ) = botg_list_text( 'guide', 'Business Guides', 'Plain English guides for running and growing a small business.' );
botg_hero( $botg_title, $botg_lead, array( array( 'Resources', '/resources/' ) ), '<input class="s-filter" type="search" placeholder="Search guides" aria-label="Search guides" data-filter="#list">' );
echo '<section class="s-sec"><div class="wrap" id="list"><div class="grid g3">';
while ( have_posts() ) {
	the_post();
	botg_card( get_the_ID(), botg_cover( get_the_ID(), 'thumb', $GLOBALS['wp_query']->current_post ) );
}
echo '</div></div></section>';
botg_next_step();
get_footer();
