<?php
/**
 * Custom CSS and JavaScript per page.
 * Single pages: the "Custom CSS and JavaScript" box on their edit screen (fields page_css and page_js).
 * List pages: Theme options > List page CSS and JavaScript (service_css, service_js...).
 * An empty box uses the starting code in content/css/ and content/js/, when that page has some.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Code that ships with the theme: content/css/{name}.css or content/js/{name}.js */
function botg_starting_code( $name, $kind ) {
	$path = BOTG_DIR . '/content/' . $kind . '/' . sanitize_file_name( $name ) . '.' . $kind;
	return is_file( $path ) ? (string) file_get_contents( $path ) : '';
}

/** The list pages that have boxes: post type => name of the starting file. */
function botg_code_lists() {
	return array( 'service' => 'services', 'integration' => 'partners', 'guide' => 'guides', 'testimonial' => 'testimonials' );
}

/** {theme} becomes the theme address, and nothing can close the tag early. */
function botg_clean_code( $code, $kind ) {
	$code = trim( str_replace( '{theme}', BOTG_URI, (string) $code ) );
	return 'js' === $kind ? preg_replace( '#</(script)#i', '<\\/$1', $code ) : preg_replace( '#</style\s*>?#i', '', $code );
}

/** CSS ('css') or JavaScript ('js') of the page being viewed. */
function botg_page_code( $kind ) {
	foreach ( botg_code_lists() as $type => $file ) {
		if ( is_post_type_archive( $type ) ) {
			$code = botg_option( $type . '_' . $kind );
			return botg_clean_code( $code ? $code : botg_starting_code( $file, $kind ), $kind );
		}
	}
	$id = is_singular() || is_home() ? get_queried_object_id() : 0;
	if ( ! $id || post_password_required( $id ) ) {
		return '';
	}
	$code = botg_field( 'page_' . $kind, $id );
	if ( ! $code && is_page() ) {
		$code = botg_starting_code( is_front_page() ? 'home' : str_replace( '/', '-', get_page_uri( $id ) ), $kind );
	}
	return botg_clean_code( $code, $kind );
}

/** Printed inside the page, so there is no extra file to download. JavaScript runs last, after GSAP and the theme's scripts. */
add_action( 'wp_enqueue_scripts', function () {
	$css = botg_page_code( 'css' );
	$js  = botg_page_code( 'js' );
	if ( $css ) {
		wp_add_inline_style( 'botg-site', $css );
	}
	if ( $js ) {
		wp_add_inline_script( wp_script_is( 'botg-anim' ) ? 'botg-anim' : 'botg-site', $js );
	}
}, 30 );

/** For a section that needs one page's code but was added to another page. $sign: text that shows the code is there already. */
function botg_need_code( $name, $sign ) {
	if ( false === strpos( botg_page_code( 'css' ), $sign ) ) {
		echo '<style>' . botg_clean_code( botg_starting_code( $name, 'css' ), 'css' ) . '</style>'; // phpcs:ignore
	}
	if ( false === strpos( botg_page_code( 'js' ), $sign ) ) {
		wp_add_inline_script( 'botg-site', botg_clean_code( botg_starting_code( $name, 'js' ), 'js' ) );
	}
}

/** Puts the starting code into empty boxes. WordPress strips one level of backslashes when saving, so add it first. */
function botg_fill_code( $post_id, $name, $type = '' ) {
	$done = 0;
	foreach ( array( 'css', 'js' ) as $kind ) {
		$field = $type ? $type . '_' . $kind : 'page_' . $kind;
		$done += botg_fill( ( $type ? 'field_botg_options_' : 'field_botg_css_' ) . $field, $field, wp_slash( trim( botg_starting_code( $name, $kind ) ) ), $post_id );
	}
	return $done;
}

/* ----- Editing: only people WordPress trusts with code see the boxes or can change them ----- */

function botg_code_kind( $field ) {
	return preg_match( '/(?:^| )botg-(css|js)(?: |$)/', $field['wrapper']['class'] ?? '', $found ) ? $found[1] : '';
}

add_filter( 'acf/prepare_field', function ( $field ) {
	return $field && botg_code_kind( $field ) && ! current_user_can( 'edit_css' ) ? false : $field;
} );

add_filter( 'acf/update_value', function ( $value, $post_id, $field ) {
	if ( botg_code_kind( $field ) && is_user_logged_in() && ! current_user_can( 'edit_css' ) ) {
		return wp_slash( get_field( $field['name'], $post_id, false ) );
	}
	return $value;
}, 10, 3 );

/** Code editor with colours and line numbers. */
add_action( 'acf/input/admin_enqueue_scripts', function () {
	if ( ! current_user_can( 'edit_css' ) ) {
		return;
	}
	$settings = array();
	foreach ( array( 'css' => 'text/css', 'js' => 'text/javascript' ) as $kind => $type ) {
		$settings[ $kind ] = wp_enqueue_code_editor( array( 'type' => $type, 'codemirror' => array( 'lint' => false, 'gutters' => array(), 'lineWrapping' => true ) ) );
		if ( ! $settings[ $kind ] ) {
			return; // Code colours are switched off in this person's profile.
		}
	}
	wp_add_inline_script( 'acf-input', 'window.botgCode=' . wp_json_encode( $settings ) . ';' . <<<'JS'
(function ($) {
	var start = function (field) {
		var kind = field.$el.hasClass('botg-css') ? 'css' : field.$el.hasClass('botg-js') ? 'js' : '';
		var box = kind && field.$('textarea')[0];
		if (!box || box.botgEditor) return;
		var cm = box.botgEditor = wp.codeEditor.initialize(box, window.botgCode[kind]).codemirror;
		cm.on('change', function () { cm.save(); $(box).trigger('change'); });
		// A box inside a closed tab or panel has no size until it is shown.
		new IntersectionObserver(function (seen) { if (seen[0].isIntersecting) cm.refresh(); }).observe(field.$el[0]);
	};
	acf.addAction('ready_field/type=textarea', start);
	acf.addAction('append_field/type=textarea', start);
})(jQuery);
JS
	);
} );
