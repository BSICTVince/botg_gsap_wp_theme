<?php
get_header();
the_post();
$botg_photo = botg_content( 'extras' )['services'][ get_post_field( 'post_name' ) ]['image'] ?? '';
get_template_part( 'template-parts/detail', null, array(
	'trail' => array( array( 'Services', '/services/' ) ),
	'side'  => 'Our services',
	'cover' => has_post_thumbnail() || ! $botg_photo ? botg_cover( get_the_ID(), 'cover', null, 'large' ) : botg_img( $botg_photo, 'cover' ),
) );
get_footer();
