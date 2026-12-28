<?php
/** Blog, categories, tags and search results. */
get_header();
if ( is_search() ) {
	$botg_title = 'Search';
	$botg_lead  = have_posts() ? sprintf( 'Results for "%s".', get_search_query( false ) ) : sprintf( 'Nothing found for "%s". Try another word.', get_search_query( false ) );
	$botg_trail = array();
} elseif ( is_archive() ) {
	$botg_title = single_term_title( '', false );
	$botg_title = $botg_title ? $botg_title : wp_strip_all_tags( get_the_archive_title() );
	$botg_lead  = wp_strip_all_tags( get_the_archive_description() );
	$botg_trail = array( array( 'Blog', '/blog/' ) );
} else {
	list( $botg_title, $botg_lead ) = botg_list_text( 'blog', 'Blog', 'Practical advice from your bookkeepers.' );
	$botg_trail = array( array( 'Resources', '/resources/' ) );
}
botg_hero( $botg_title, $botg_lead, $botg_trail, get_search_form( array( 'echo' => false ) ) );
if ( have_posts() ) {
	echo '<section class="s-sec"><div class="wrap"><div class="grid g3">';
	while ( have_posts() ) {
		the_post();
		$botg_media = 'integration' === get_post_type() ? botg_partner_logo( get_the_ID() ) : botg_cover( get_the_ID(), 'thumb', $GLOBALS['wp_query']->current_post );
		botg_card( get_the_ID(), $botg_media, 'post' === get_post_type() ? get_the_date( 'j F Y' ) : '' );
	}
	echo '</div><nav class="pages" aria-label="Pages">' . paginate_links( array( 'prev_text' => 'Newer', 'next_text' => 'Older' ) ) . '</nav></div></section>'; // phpcs:ignore
}
botg_next_step();
get_footer();
