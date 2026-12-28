<?php
get_header();
the_post();
$botg_start = botg_content( 'extras' )['services'][ get_post_field( 'post_name' ) ] ?? array();
$botg_ticks = botg_field( 'ticks', get_the_ID() );
get_template_part( 'template-parts/detail', null, array(
	'trail' => array( array( 'Services', '/services/' ) ),
	'side'  => 'Our services',
	'ticks' => $botg_ticks ? wp_list_pluck( $botg_ticks, 'text' ) : ( $botg_start['lines'] ?? array() ),
	'cover' => botg_service_photo( get_the_ID(), 'cover' ),
) );
get_footer();
