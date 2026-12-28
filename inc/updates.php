<?php
/**
 * Update notices for this theme, from the version tags in its GitHub repo (push a tag such as v0.1.1 to release).
 * Uses the update checker and the notice card that come with the Weavit Engine plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	$factory = 'YahnisElsts\PluginUpdateChecker\v5\PucFactory';
	if ( ! class_exists( $factory ) ) {
		return; // Weavit Engine is not active.
	}
	$checker = $factory::buildUpdateChecker( 'https://github.com/BSICTVince/botg_gsap_wp_theme', BOTG_DIR . '/style.css', 'botg-gsap' );
	$checker->setBranch( 'main' );
	// Only needed if the repo is private. Set in wp-config.php, never in the theme.
	if ( defined( 'WEAVIT_GITHUB_TOKEN' ) && WEAVIT_GITHUB_TOKEN ) {
		$checker->setAuthentication( WEAVIT_GITHUB_TOKEN );
	}
} );

add_action( 'admin_notices', function () {
	if ( function_exists( 'bootg_render_update_notice_card' ) ) {
		bootg_render_update_notice_card( 'theme', get_template(), 'BOTG GSAP', BOTG_URI . '/assets/images/logo.png' );
	}
} );
