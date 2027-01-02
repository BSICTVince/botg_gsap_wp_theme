<?php
/**
 * BOTG GSAP. Page content lives in Weavit Fields (field groups in acf-json/), printed by template-parts/.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BOTG_VERSION', '0.1.2' );
define( 'BOTG_DIR', get_template_directory() );
define( 'BOTG_URI', get_template_directory_uri() );

foreach ( array( 'setup', 'helpers', 'reviews', 'content', 'fields', 'page-code', 'menus', 'clarity', 'importer', 'starter', 'redirects', 'updates' ) as $botg_file ) {
	require_once BOTG_DIR . '/inc/' . $botg_file . '.php';
}
