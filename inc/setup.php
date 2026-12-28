<?php
/** Theme supports, styles and scripts, and this site's own details. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'weavit-engine' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'weavit-calculators-desk' ); // The redesigned calculators in Weavit Engine.
	register_nav_menus( array(
		'primary'     => 'Main menu',
		'client-area' => 'Client Area (top bar and footer)',
		'footer'      => 'Footer: quick links',
		'specialist'  => 'Footer: specialist areas',
	) );
} );

add_filter( 'weavit_form_submit_class', function () {
	return 'btn';
} );

/** File version for the browser cache: changes whenever the file does. */
function botg_ver( $file ) {
	return BOTG_VERSION . '.' . (int) @filemtime( BOTG_DIR . '/' . $file );
}

/** Long legal reading stays still. */
function botg_has_motion() {
	return botg_option( 'motion', 1 ) && ! is_page( array( 'privacy-policy', 'terms-and-conditions' ) );
}

add_action( 'wp_enqueue_scripts', function () {
	$js = function ( $handle, $file, $deps = array() ) {
		wp_enqueue_script( $handle, BOTG_URI . '/assets/js/' . $file, $deps, botg_ver( 'assets/js/' . $file ), true );
	};
	if ( is_front_page() ) {
		wp_enqueue_style( 'botg-home', BOTG_URI . '/assets/css/home.css', array(), botg_ver( 'assets/css/home.css' ) );
	}
	wp_enqueue_style( 'botg-site', BOTG_URI . '/assets/css/site.css', array(), botg_ver( 'assets/css/site.css' ) );

	$deps = array();
	if ( botg_has_motion() ) {
		$js( 'botg-gsap', 'gsap/gsap.min.js' );
		$js( 'botg-scrolltrigger', 'gsap/ScrollTrigger.min.js', array( 'botg-gsap' ) );
		$deps = array( 'botg-scrolltrigger' );
	}
	$js( 'botg-site', 'site.js', $deps );
	if ( $deps && ! is_front_page() ) {
		$js( 'botg-anim', 'anim.js', array( 'botg-site' ) );
	}
}, 20 );

add_filter( 'body_class', function ( $classes ) {
	if ( ! is_front_page() ) {
		$classes[] = 'sub';
	}
	return $classes;
} );

// Guides, partners and services show everything on one page.
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( array( 'guide', 'integration', 'service', 'testimonial' ) ) ) {
		$query->set( 'posts_per_page', 100 );
		if ( $query->is_post_type_archive( 'guide' ) && ! $query->get( 'orderby' ) ) {
			$query->set( 'orderby', 'title' );
			$query->set( 'order', 'ASC' );
		}
	}
} );
add_filter( 'the_posts', function ( $posts, $query ) {
	return ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'integration' ) ? botg_partner_order( $posts ) : $posts;
}, 10, 2 );

/* ---- This site's details. Starting values only: anything saved in Weavit > Site Options wins. ---- */

function botg_site_defaults() {
	return array(
		'phone'         => '08 6249 0115',
		'phone_link'    => '0862490115',
		'email'         => 'info@bookkeepingonthego.net.au',
		'address'       => '25A Dorothy St, Gosnells WA 6110',
		'map_query'     => '-32.073381,116.0004536',
		'facebook_url'  => 'https://www.facebook.com/bookkeeperperthwa/',
		'twitter_url'   => 'https://x.com/go_bookkeeping',
		'instagram_url' => 'https://www.instagram.com/bookkeeping_on_the_go_perth',
		'linkedin_url'  => 'https://www.linkedin.com/in/natalie-adams-0159b582',
	);
}
add_filter( 'bootg_default_options', function ( $defaults ) {
	return array_merge( $defaults, botg_site_defaults() );
} );
add_filter( 'weavit_seo_defaults', function ( $defaults ) {
	return array_merge( $defaults, array( 'schema_type' => 'AccountingService', 'locality' => 'Perth', 'region' => 'WA', 'country' => 'AU', 'area_served' => "Perth, Western Australia\nAustralia" ) );
} );

/** Phone, email, address and social links, from Weavit > Site Options. */
function botg_site( $key ) {
	$value = function_exists( 'bootg_get_option' ) ? bootg_get_option( $key ) : '';
	return $value ? $value : ( botg_site_defaults()[ $key ] ?? '' );
}
