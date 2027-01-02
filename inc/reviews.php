<?php
/**
 * Google reviews in the theme's own cards. Uses whichever source has more reviews:
 * Weavit > Google Reviews (live from Google), or the ones already saved by "Widgets for Google Reviews" (Trustindex).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** array( rating, count, url, reviews ), or array() when there are none. Only 4 and 5 star reviews with text are listed; the score counts them all. */
function botg_reviews() {
	static $best = null;
	if ( null === $best ) {
		$live  = botg_reviews_live();
		$saved = botg_reviews_saved();
		$best  = count( $live['reviews'] ?? array() ) >= count( $saved['reviews'] ?? array() ) ? $live : $saved;
		$best  = empty( $best['reviews'] ) ? array() : $best;
	}
	return $best;
}

/** From Weavit > Google Reviews. */
function botg_reviews_live() {
	$data = function_exists( 'weavit_google_reviews' ) ? weavit_google_reviews() : false;
	if ( ! $data ) {
		return array();
	}
	$list = array();
	foreach ( weavit_google_reviews_list( 50 ) as $review ) {
		$list[] = array( 'name' => $review['author'], 'when' => $review['when'], 'rating' => $review['rating'], 'text' => $review['text'] );
	}
	return array( 'rating' => $data['rating'], 'count' => $data['count'], 'url' => $data['maps_url'], 'reviews' => $list );
}

/** From the Trustindex plugin's own table, newest first. */
function botg_reviews_saved() {
	global $wpdb;
	$page  = get_option( 'trustindex-google-page-details' );
	$table = $wpdb->prefix . 'trustindex_google_reviews';
	if ( empty( $page['id'] ) || $table !== $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) ) {
		return array();
	}
	$list = array();
	foreach ( $wpdb->get_results( "SELECT user, text, rating, date FROM `$table` WHERE hidden = 0 AND rating >= 4 AND text <> '' ORDER BY date DESC, id" ) as $row ) { // phpcs:ignore WordPress.DB
		$list[] = array( 'name' => $row->user, 'when' => mysql2date( 'F Y', $row->date ), 'rating' => (int) $row->rating, 'text' => html_entity_decode( wp_strip_all_tags( $row->text ), ENT_QUOTES, 'UTF-8' ) );
	}
	return array( 'rating' => (float) ( $page['rating_score'] ?? 0 ), 'count' => (int) ( $page['rating_number'] ?? 0 ), 'url' => 'https://search.google.com/local/reviews?placeid=' . rawurlencode( $page['id'] ), 'reviews' => $list );
}

/** The first review whose name starts with $name. */
function botg_review_by( $name ) {
	foreach ( $name ? botg_reviews()['reviews'] ?? array() : array() as $review ) {
		if ( 0 === stripos( $review['name'], trim( $name ) ) ) {
			return $review;
		}
	}
	return array();
}

/** "4.8 from 20 Google reviews" and a link to them. */
function botg_reviews_head() {
	$data = botg_reviews();
	if ( ! $data || ! $data['rating'] ) {
		return;
	}
	$score = number_format( $data['rating'], 1 );
	printf(
		'<div class="gr-head reveal"><b>%1$s</b><span class="gr-stars" style="--w:%2$s%%" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span><span>out of 5 from %3$s Google reviews</span><a href="%4$s" target="_blank" rel="noopener">Read them all on Google</a></div>',
		esc_html( $score ),
		esc_attr( round( $data['rating'] * 20 ) ),
		esc_html( number_format_i18n( $data['count'] ) ),
		esc_url( $data['url'] )
	);
}
