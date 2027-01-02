<?php
/**
 * Appearance > BOTG setup: puts the approved words and photos into the fields so they can be edited.
 * Only fills what is empty. It never changes a page's own text, and running it again changes nothing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The theme edits pages with Weavit Fields, so switch that module on with the theme (unless ACF is already there).
add_action( 'after_switch_theme', 'botg_enable_fields' );
function botg_enable_fields() {
	if ( function_exists( 'weavit_fields_other_plugin' ) && ! class_exists( 'ACF' ) ) {
		$modules           = (array) get_option( BOOTG_ENABLED_MODULES_OPTION, array() );
		$modules['fields'] = 1;
		update_option( BOOTG_ENABLED_MODULES_OPTION, $modules );
	}
}

/** Copies a theme image into the Media Library once and returns its ID. */
function botg_import_image( $file ) {
	$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_botg_source', 'meta_value' => $file ) );
	if ( $found ) {
		return $found[0];
	}
	$path = BOTG_DIR . '/assets/images/' . $file;
	if ( ! is_file( $path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$alt    = botg_content( 'alts' )[ $file ] ?? ucwords( str_replace( '-', ' ', pathinfo( $file, PATHINFO_FILENAME ) ) );
	$upload = wp_upload_bits( sanitize_file_name( 'botg-' . sanitize_title( mb_substr( $alt, 0, 50 ) ) . '.' . pathinfo( $file, PATHINFO_EXTENSION ) ), null, file_get_contents( $path ) );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment( array( 'post_mime_type' => $type['type'], 'post_title' => $alt, 'post_status' => 'inherit' ), $upload['file'] );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_botg_source', $file );
	return $id;
}

/** Points text at files this site really has: this theme's images, and the PDFs in Weavit > Downloads. */
function botg_fix_files( $text ) {
	$text = str_replace( 'themes/bookkeeping-on-the-go/assets/images/ato-', 'themes/botg-gsap/assets/images/ato-', $text );
	return preg_replace_callback( '#/wp-content/uploads/[\w/-]+/([\w-]+)\.pdf#', function ( $found ) {
		$file = function_exists( 'weavit_download_url_by_slug' ) && ! file_exists( ABSPATH . ltrim( $found[0], '/' ) ) ? weavit_download_url_by_slug( $found[1] ) : '';
		return $file ? wp_make_link_relative( $file ) : $found[0];
	}, $text );
}

/** Starting content => field values: image files become Media Library IDs. Links stay as /about/, so they work on every copy of the site. */
function botg_prepare_rows( $data ) {
	foreach ( $data as $key => $value ) {
		if ( 'image' === $key && is_string( $value ) ) {
			$data[ $key ] = botg_import_image( $value );
		} elseif ( is_array( $value ) ) {
			$data[ $key ] = botg_prepare_rows( $value );
		} elseif ( is_string( $value ) ) {
			$data[ $key ] = botg_fix_files( $value );
		}
	}
	return $data;
}

/** Fills one field when it is empty. Returns 1 when it wrote something. */
function botg_fill( $key, $name, $value, $post_id ) {
	$now = get_field( $name, $post_id, false );
	if ( ! empty( $now ) || empty( $value ) ) {
		return 0;
	}
	update_field( $key, is_array( $value ) ? botg_prepare_rows( $value ) : $value, $post_id );
	return 1;
}

/** Lists this theme's field groups in the Weavit Fields menu, ready to edit, and updates the ones that are older than the theme's file. */
function botg_sync_field_groups() {
	$done = 0;
	foreach ( acf_get_field_groups() as $group ) {
		if ( 0 === strpos( $group['key'], 'group_botg_' ) ) {
			$data  = json_decode( (string) @file_get_contents( BOTG_DIR . '/acf-json/' . $group['key'] . '.json' ), true );
			$saved = acf_get_field_group_post( $group['key'] );
			if ( $data && ( ! $saved || $data['modified'] > get_post_modified_time( 'U', true, $saved ) ) ) {
				$data['ID'] = $saved ? $saved->ID : 0;
				acf_import_field_group( $data );
				$done++;
			}
		}
	}
	return $done;
}

/** Homepage sections. */
function botg_setup_home() {
	$home = (int) get_option( 'page_on_front' );
	if ( $home ) {
		botg_fill_code( $home, 'home' );
	}
	return $home && botg_fill( 'field_botg_home_sections', 'sections', botg_content( 'home' ), $home ) ? 'Homepage: sections filled.' : 'Homepage: already filled, left alone.';
}

/** Sections, heading and intro of the inner pages. */
function botg_setup_pages() {
	$home = (int) get_option( 'page_on_front' );
	$done = 0;
	foreach ( botg_content( 'pages' ) as $path => $page ) {
		$post = get_page_by_path( $path );
		if ( $post && (int) $post->ID !== $home ) {
			$wrote = botg_fill( 'field_botg_page_sections', 'sections', $page['sections'], $post->ID );
			if ( $wrote ) {
				botg_fill( 'field_botg_page_hero_title', 'hero_title', $page['title'], $post->ID );
				botg_fill( 'field_botg_page_hero_lead', 'hero_lead', $page['lead'], $post->ID );
				if ( isset( $page['cta'] ) ) {
					update_field( 'field_botg_page_show_cta', (int) $page['cta'], $post->ID );
				}
			}
			$done += $wrote;
			botg_fill_code( $post->ID, str_replace( '/', '-', $path ) );
		}
	}
	return $done . ' pages filled.';
}

/** Extra details on services and partners. */
function botg_setup_details() {
	$extras = botg_content( 'extras' );
	$done   = 0;
	foreach ( $extras['services'] as $slug => $service ) {
		$post = get_page_by_path( $slug, OBJECT, 'service' );
		if ( $post ) {
			$done += botg_fill( 'field_botg_service_tab', 'tab', $service['tab'], $post->ID );
			botg_fill( 'field_botg_service_when', 'when', $service['when'], $post->ID );
			botg_fill( 'field_botg_service_ticks', 'ticks', array_map( function ( $line ) {
				return array( 'text' => $line );
			}, $service['lines'] ), $post->ID );
			botg_fill( 'field_botg_service_photo', 'photo', botg_import_image( $service['image'] ), $post->ID );
			if ( ! has_post_thumbnail( $post->ID ) ) {
				set_post_thumbnail( $post->ID, botg_import_image( $service['image'] ) );
			}
		}
	}
	foreach ( botg_content( 'services' ) as $slug => $parts ) {
		$post = get_page_by_path( $slug, OBJECT, 'service' );
		foreach ( $post ? $parts : array() as $name => $value ) {
			$done += botg_fill( 'field_botg_service_' . $name, $name, $value, $post->ID );
		}
	}
	foreach ( $extras['partner_list'] as $slug => $parts ) {
		$post = get_page_by_path( $slug, OBJECT, 'integration' );
		foreach ( $post ? $parts : array() as $name => $value ) {
			$done += botg_fill( 'field_botg_partner_' . $name, $name, $value, $post->ID );
		}
	}
	foreach ( $extras['partner_flow'] as $slug => $flow ) {
		$post = get_page_by_path( $slug, OBJECT, 'integration' );
		if ( $post ) {
			foreach ( array( 'goes_in', 'we_do', 'you_get' ) as $i => $name ) {
				$done += botg_fill( 'field_botg_partner_' . $name, $name, $flow[ $i ], $post->ID );
			}
		}
	}
	return $done . ' service and partner details filled.';
}

/** Theme options: booking link, buttons, badges. */
function botg_setup_options() {
	$options = array( 'booking_url' => 'https://calendly.com/bookkeepingonthego/20min', 'header_button' => 'Free consultation', 'cta_title' => "Let's talk about your next step.", 'cta_text' => 'Free consultation. Response within one business day.', 'cta_button' => 'Book a free consultation' );
	foreach ( $options as $name => $value ) {
		botg_fill( 'field_botg_options_' . $name, $name, $value, 'option' );
	}
	botg_fill( 'field_botg_options_partner_story', 'partner_story', botg_content( 'extras' )['partner_story'], 'option' );
	$certs = array( 'xero-gold-partner', 'xero-certified-advisor', 'myob-diamond-partner', 'myob-certified-consultant', 'quickbooks-proadvisor', 'dext-partner', 'hubdoc-partner', 'cin7-partner', 'tpb-bas-agent', 'icb-member' );
	botg_fill( 'field_botg_options_certs', 'certs', array_map( function ( $file ) {
		return array( 'image' => 'partners/' . $file . ( 'icb-member' === $file ? '.jpg' : '.png' ), 'name' => ucwords( str_replace( '-', ' ', $file ) ) );
	}, $certs ), 'option' );
	foreach ( botg_code_lists() as $type => $file ) {
		botg_fill_code( 'option', $file, $type );
	}
	return 'Theme options checked.';
}

/** New menus for this theme. Menus that already exist are not touched. */
function botg_setup_menus() {
	$done      = 0;
	$locations = get_nav_menu_locations();
	foreach ( array( 'primary' => 'BOTG GSAP: main menu', 'client-area' => 'BOTG GSAP: client area', 'footer' => 'BOTG GSAP: quick links', 'specialist' => 'BOTG GSAP: specialist areas' ) as $location => $name ) {
		if ( wp_get_nav_menu_object( $name ) ) {
			continue;
		}
		$menu = wp_create_nav_menu( $name );
		$add  = function ( $label, $url, $parent = 0 ) use ( $menu ) {
			return wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $label, 'menu-item-url' => $url, 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent, 'menu-item-target' => 0 === strpos( $url, 'http' ) ? '_blank' : '' ) );
		};
		foreach ( botg_default_menu( $location ) as $item ) {
			$parent = $add( $item[0], $item[1] );
			foreach ( $item[2] as $kid ) {
				$add( $kid[0], $kid[1], $parent );
			}
		}
		$locations[ $location ] = $menu;
		$done++;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	return $done . ' menus created.';
}

/** Appearance > BOTG setup: fills the fields of pages that already exist. Returns the lines to show. */
function botg_run_setup() {
	if ( ! function_exists( 'update_field' ) ) {
		return array( 'Weavit Fields is off. Turn it on in Weavit > Modules, then run this again.' );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 );
	}
	return array(
		botg_sync_field_groups() . ' field groups added to the Weavit Fields menu.',
		botg_setup_home(),
		botg_setup_pages(),
		botg_setup_details(),
		botg_setup_options(),
		botg_setup_menus(),
	);
}

add_action( 'admin_menu', function () {
	add_theme_page( 'BOTG setup', 'BOTG setup', 'manage_options', 'botg-setup', function () {
		echo '<div class="wrap"><h1>BOTG setup</h1><p>Puts the approved words, photos and menus into the fields so you can edit them. It only fills what is empty, so it is safe to run again.</p>';
		if ( isset( $_POST['botg_setup'] ) && check_admin_referer( 'botg_setup' ) ) {
			echo '<div class="notice notice-success"><p>' . implode( '<br>', array_map( 'esc_html', botg_run_setup() ) ) . '</p></div>';
		}
		echo '<form method="post">';
		wp_nonce_field( 'botg_setup' );
		submit_button( 'Fill empty fields', 'primary', 'botg_setup' );
		echo '</form></div>';
	} );
} );
