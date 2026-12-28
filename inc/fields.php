<?php
/**
 * Weavit Fields: options page and choices. The field groups are in acf-json/. Sync one in wp-admin > Weavit Fields
 * to edit it there; saving writes the change back to acf-json/, so it travels with the theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', function () {
	acf_add_options_page( array(
		'page_title'  => 'Theme options',
		'menu_title'  => 'Theme options',
		'menu_slug'   => 'botg-options',
		'parent_slug' => 'themes.php',
		'capability'  => 'edit_theme_options',
	) );
} );

// "Form" lists the forms in Weavit > Forms.
add_filter( 'acf/load_field/name=form', function ( $field ) {
	if ( 0 === strpos( $field['key'], 'field_botg_' ) ) {
		$field['choices'] = array();
		foreach ( get_posts( array( 'post_type' => 'bootg_form', 'numberposts' => 100, 'orderby' => 'title', 'order' => 'ASC' ) ) as $form ) {
			$field['choices'][ $form->ID ] = $form->post_title;
		}
	}
	return $field;
} );

// Collapsed rows show what is inside: "Content section: Our story".
add_filter( 'acf/fields/flexible_content/layout_title', function ( $title, $field ) {
	if ( 0 !== strpos( $field['key'], 'field_botg_' ) ) {
		return $title;
	}
	foreach ( array( 'title', 'text' ) as $name ) {
		$value = get_sub_field( $name );
		if ( is_string( $value ) && '' !== trim( wp_strip_all_tags( $value ) ) ) {
			$hidden = get_sub_field( 'hide' ) ? ' (hidden)' : '';
			return $title . ': <strong>' . esc_html( wp_trim_words( wp_strip_all_tags( $value ), 8, '...' ) ) . '</strong>' . $hidden;
		}
	}
	return $title;
}, 10, 2 );

// Pages built from sections do not need the main editor. It stays for pages that have no sections yet.
add_filter( 'use_block_editor_for_post', function ( $use, $post ) {
	return 'page' === $post->post_type && function_exists( 'get_field' ) && get_post_meta( $post->ID, 'sections', true ) ? false : $use;
}, 10, 2 );

// On those pages the empty text box is hidden too. Any older text in it is kept, just not shown.
add_action( 'edit_form_after_title', function ( $post ) {
	if ( 'page' === $post->post_type && function_exists( 'get_field' ) && get_post_meta( $post->ID, 'sections', true ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
} );

add_action( 'admin_notices', function () {
	if ( function_exists( 'get_field' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$text = function_exists( 'bootg_module_enabled' )
		? 'BOTG GSAP uses Weavit Fields to edit pages. Turn it on in Weavit > Modules.'
		: 'BOTG GSAP needs the Weavit Engine plugin. Install and activate it to edit pages.';
	echo '<div class="notice notice-warning"><p>' . esc_html( $text ) . '</p></div>';
} );
