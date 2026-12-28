<?php
get_header();
the_post();
get_template_part( 'template-parts/detail', null, array( 'trail' => array( array( 'Resources', '/resources/' ), array( 'Business Guides', '/guides/' ) ), 'side' => 'More guides', 'cover' => botg_cover( get_the_ID(), 'cover', null, 'large' ) ) );
get_footer();
