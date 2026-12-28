<?php
get_header();
the_post();
get_template_part( 'template-parts/detail', null, array(
	'trail' => array( array( 'Services', '/services/' ) ),
	'side'  => 'Our services',
	'cover' => botg_service_photo( get_the_ID(), 'cover' ),
) );
get_footer();
