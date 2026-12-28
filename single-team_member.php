<?php
get_header();
the_post();
botg_hero( get_the_title(), get_post_meta( get_the_ID(), 'role', true ), array( array( 'About Us', '/about/' ), array( 'Meet Our Team', '/team/' ) ) );
echo '<section class="s-sec"><div class="wrap narrow">';
get_template_part( 'template-parts/person', null, array( 'id' => get_the_ID() ) );
echo '</div></section>';
botg_next_step();
get_footer();
