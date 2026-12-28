<?php
/**
 * Weavit > Starter Sites: builds the whole site on an empty WordPress. Every step skips what is already there,
 * so running it on a site with content only adds what is missing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function botg_starter_json( $name ) {
	return bootg_load_json( BOTG_DIR . '/content/starter/' . $name . '.json' );
}

/** Services, partners, team and guides. */
function botg_starter_items() {
	$done = 0;
	foreach ( array( 'services' => 'service', 'integrations' => 'integration', 'team-members' => 'team_member', 'guides' => 'guide' ) as $file => $type ) {
		if ( post_type_exists( $type ) ) {
			$items = botg_starter_json( $file );
			if ( 'team_member' === $type ) { // "Natalie" and "Natalie Adams" are the same person.
				$names = array_map( function ( $person ) {
					return strtolower( strtok( $person->post_title, ' ' ) );
				}, get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'numberposts' => -1 ) ) );
				$items = array_filter( $items, function ( $item ) use ( $names ) {
					return ! in_array( strtolower( strtok( $item['title'], ' ' ) ), $names, true );
				} );
			}
			$done += bootg_import_cpt_items( $type, $items );
		}
	}
	bootg_import_content_fixes( 'service', botg_starter_json( 'service-content-fixes' ) );
	bootg_import_content_fixes( 'integration', botg_starter_json( 'integration-content-fixes' ) );
	return $done . ' items created.';
}

/** Creates a page when its address is free. Returns array( page ID, 1 when it is new ). */
function botg_starter_page( $path, $title ) {
	$post = get_page_by_path( $path );
	if ( $post ) {
		// WordPress makes an unpublished sample privacy policy on every new site: use that page.
		if ( 'draft' === $post->post_status && (int) get_option( 'wp_page_for_privacy_policy' ) === $post->ID ) {
			wp_update_post( array( 'ID' => $post->ID, 'post_status' => 'publish', 'post_content' => '' ) );
			return array( $post->ID, 1 );
		}
		return array( $post->ID, 0 );
	}
	$parent = false !== strpos( $path, '/' ) ? get_page_by_path( dirname( $path ) ) : null;
	$id     = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => basename( $path ), 'post_parent' => $parent ? $parent->ID : 0 ) );
	return array( $id, $id ? 1 : 0 );
}

/** The pages, plus the homepage and blog settings when the site has none. */
function botg_starter_pages() {
	if ( ! get_option( 'permalink_structure' ) ) {
		$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
	}
	$done = 0;
	foreach ( array( 'page_on_front' => array( 'home', 'Home' ), 'page_for_posts' => array( 'blog', 'Blog' ) ) as $option => $page ) {
		if ( ! get_option( $option ) ) {
			list( $id, $new ) = botg_starter_page( $page[0], $page[1] );
			update_option( $option, $id );
			$done += $new;
		}
	}
	update_option( 'show_on_front', 'page' );
	// Parents first. "reporting-to-public-trustees" and "payroll-specialists" are older addresses of two pages below.
	$pages = array(
		'about'                           => 'About Us',
		'team'                            => 'Meet Our Team',
		'contact'                         => 'Contact',
		'resources'                       => 'Resources',
		'calculators'                     => 'Calculators',
		'clarity-check'                   => 'Free Business Clarity Check',
		'key-dates'                       => 'Key Dates',
		'dates-to-remember'               => 'Dates to Remember',
		'ato-compliance'                  => 'ATO Compliance',
		'public-trustee-reporting'        => 'Public Trustee Reporting',
		'payroll-specialists-perth'       => 'Payroll Specialists in Perth',
		'nonprofit-compliance-accounting' => 'Not for Profit Compliance Bookkeeping',
		'privacy-policy'                  => 'Privacy Policy',
		'terms-and-conditions'            => 'Terms and Conditions',
		'resources/how-to-nominate-us-as-your-authorised-agent' => 'How to nominate us as your authorised agent',
	);
	foreach ( $pages as $path => $title ) {
		$done += botg_starter_page( $path, $title )[1];
	}
	flush_rewrite_rules();
	return $done . ' pages created.';
}

/** Contact, newsletter and Clarity Check forms. */
function botg_starter_forms() {
	if ( ! function_exists( 'bootg_save_form_schema' ) ) {
		return 'Forms is off in Weavit > Modules, skipped.';
	}
	return count( array_filter( bootg_import_forms( botg_starter_json( 'forms' ) ) ) ) . ' forms ready.';
}

/** Compliance PDFs. */
function botg_starter_documents() {
	if ( ! post_type_exists( 'weavit_download' ) ) {
		return 'Downloads is off in Weavit > Modules, skipped.';
	}
	foreach ( array( 'policy-statement' => 'Policy Statement', 'tasa-2009-disclosure' => 'Tax Agent Services Act 2009 Disclosure Statement' ) as $slug => $title ) {
		$made = weavit_create_download_from_url( $slug, $title, 'downloads/documents/' . $slug . '.pdf' );
		if ( is_wp_error( $made ) ) {
			return $made;
		}
	}
	return 'Documents ready.';
}

/** Blog posts, by Natalie. */
function botg_starter_posts() {
	$done = 0;
	foreach ( botg_starter_json( 'blog-posts' ) as $item ) {
		if ( get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'title' => $item['title'], 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
			continue;
		}
		$id = wp_insert_post( wp_slash( array( 'post_type' => 'post', 'post_status' => 'publish', 'post_title' => $item['title'], 'post_excerpt' => $item['excerpt'], 'post_content' => $item['content'], 'post_date' => $item['date'] . ' 09:00:00', 'post_author' => get_current_user_id() ? get_current_user_id() : 1 ) ) );
		if ( ! $id ) {
			continue;
		}
		wp_set_object_terms( $id, $item['category'], 'category' );
		update_post_meta( $id, 'byline', 'Natalie Adams' );
		update_post_meta( $id, 'callout', wp_slash( $item['callout'] ) );
		update_post_meta( $id, 'cta_heading', wp_slash( $item['cta'] ) );
		if ( ! empty( $item['image'] ) ) {
			$image = weavit_sideload_file( $item['image'], $id, $item['title'] );
			if ( ! is_wp_error( $image ) ) {
				set_post_thumbnail( $id, $image );
			}
		}
		$done++;
	}
	return $done . ' blog posts created.';
}

function botg_starter_groups() {
	return botg_sync_field_groups() . ' field groups added to the Weavit Fields menu.';
}

/** In order: key => array( label, function ). */
function botg_starter_steps() {
	return array(
		'groups'    => array( 'Add the custom fields', 'botg_starter_groups' ),
		'items'     => array( 'Import services, partners, team and guides', 'botg_starter_items' ),
		'pages'     => array( 'Create the pages', 'botg_starter_pages' ),
		'forms'     => array( 'Create the forms', 'botg_starter_forms' ),
		'documents' => array( 'Add the compliance PDFs', 'botg_starter_documents' ),
		'posts'     => array( 'Import the blog posts', 'botg_starter_posts' ),
		'home'      => array( 'Fill in the homepage sections', 'botg_setup_home' ),
		'inner'     => array( 'Fill in the page sections', 'botg_setup_pages' ),
		'details'   => array( 'Fill in service and partner details', 'botg_setup_details' ),
		'options'   => array( 'Fill in the theme options', 'botg_setup_options' ),
		'menus'     => array( 'Build the menus', 'botg_setup_menus' ),
	);
}

add_filter( 'weavit_starter_sites', function ( $sites ) {
	$steps = array();
	foreach ( botg_starter_steps() as $key => $step ) {
		$steps[] = array( 'key' => $key, 'label' => $step[0] );
	}
	$sites[] = array( 'id' => 'botg-gsap', 'steps' => $steps );
	return $sites;
} );

add_filter( 'weavit_starter_site_run_step', function ( $result, $site, $step ) {
	if ( 'botg-gsap' !== $site ) {
		return $result;
	}
	$steps = botg_starter_steps();
	if ( ! isset( $steps[ $step ] ) ) {
		return new WP_Error( 'unknown_step', 'Unknown step.' );
	}
	if ( ! function_exists( 'update_field' ) ) {
		return new WP_Error( 'fields_off', 'Weavit Fields is off. Turn it on in Weavit > Modules, then import again.' );
	}
	$message = call_user_func( $steps[ $step ][1] );
	return is_wp_error( $message ) ? $message : array( 'message' => $message );
}, 10, 3 );
