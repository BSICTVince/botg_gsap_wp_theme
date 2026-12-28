<?php
get_header();
botg_render_sections( botg_sections( get_queried_object_id() ) );
get_footer();
