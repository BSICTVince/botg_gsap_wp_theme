<?php
/** /calculators/gst/ and the rest: the same calculator, opened at that one. */
get_header();
the_post();
$botg_calc = function_exists( 'bootg_calculators_definitions' ) ? ( bootg_calculators_definitions()[ get_post_field( 'post_name' ) ] ?? array() ) : array();
botg_hero( get_the_title(), $botg_calc['description'] ?? '', array( array( 'Resources', '/resources/' ), array( 'Calculators', '/calculators/' ) ) );
get_template_part( 'template-parts/sections/calculators', null, array( 'start' => get_post_field( 'post_name' ), 'toolkits' => 0 ) );
botg_next_step();
get_footer();
