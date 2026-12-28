<?php
/** Cleans older page content (breadcrumbs and chapter tags typed into the text) so it fits the new layouts. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function botg_tidy( $html ) {
	$html = preg_replace( '#<p[^>]*>\s*<a [^>]*>\s*Home\s*</a>.*?</p>#s', '', (string) $html, 1 );
	$html = preg_replace( '#<p[^>]*>\s*0\d[^<]{0,30}</p>#', '', $html );
	$html = preg_replace( '#<p[^>]*>\s*</p>#', '', $html );
	$html = preg_replace( '#\[/?bootg_[^\]]*\]#', '', $html ); // Shortcodes that belonged to the previous theme.
	return trim( $html );
}

/** array( lead, body ): the first paragraph moves up into the page header. */
function botg_lead_and_body( $post_id ) {
	$post = get_post( $post_id );
	$html = botg_tidy( apply_filters( 'the_content', $post->post_content ) );
	$html = preg_replace( '#^(\s*<div[^>]*>)*\s*<h1[^>]*>.*?</h1>#s', '', $html, 1 );
	if ( preg_match( '#^\s*<p[^>]*>(.*?)</p>#s', $html, $match ) ) {
		$lead = trim( html_entity_decode( wp_strip_all_tags( $match[1] ), ENT_QUOTES, 'UTF-8' ) );
		if ( mb_strlen( $lead ) <= 320 ) {
			return array( preg_replace( '/\s*[\x{2013}\x{2014}]\s*(?=\p{L})/u', ', ', $lead ), trim( substr( $html, strlen( $match[0] ) ) ) );
		}
	}
	return array( '', $html );
}
