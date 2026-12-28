<?php
/** Every page: header text, then its sections. A page with no sections yet shows its own text. */
get_header();
the_post();
$botg_start = botg_content( 'pages' )[ get_page_uri() ] ?? array();
$botg_rows  = botg_sections( get_the_ID() );
$botg_body  = '';
$botg_lead  = botg_field( 'hero_lead' );
if ( ! $botg_rows ) {
	list( $botg_first, $botg_body ) = botg_lead_and_body( get_the_ID() );
	$botg_lead = $botg_lead ? $botg_lead : $botg_first;
}
$botg_trail = array();
foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $botg_parent ) {
	$botg_trail[] = array( get_the_title( $botg_parent ), get_permalink( $botg_parent ) );
}
$botg_title = botg_field( 'hero_title' );
botg_hero(
	$botg_title ? $botg_title : ( $botg_start['title'] ?? get_the_title() ),
	$botg_lead ? $botg_lead : ( $botg_start['lead'] ?? '' ),
	$botg_trail ? $botg_trail : ( $botg_start['parent'] ?? array() ),
	'',
	get_the_title()
);
if ( $botg_rows ) {
	botg_render_sections( $botg_rows );
} elseif ( $botg_body ) {
	echo '<section class="s-sec"><div class="wrap narrow prose reveal">' . $botg_body . '</div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content.
}
$botg_show = botg_field( 'show_cta' );
if ( null === $botg_show || '' === $botg_show ? ( $botg_start['cta'] ?? true ) : $botg_show ) {
	botg_next_step();
}
get_footer();
