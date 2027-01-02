<?php
/** Small helpers the templates share. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** A field's value, or null when Weavit Fields is off. */
function botg_field( $name, $post_id = false ) {
	return function_exists( 'get_field' ) ? get_field( $name, $post_id ) : null;
}

/** Appearance > Theme options. */
function botg_option( $name, $default = '' ) {
	$value = botg_field( $name, 'option' );
	return null === $value || '' === $value ? $default : $value;
}

/** A JSON file from content/. */
function botg_content( $file ) {
	static $cache = array();
	if ( ! isset( $cache[ $file ] ) ) {
		$cache[ $file ] = (array) json_decode( (string) @file_get_contents( BOTG_DIR . '/content/' . $file . '.json' ), true );
	}
	return $cache[ $file ];
}

/** The page's sections: its fields, or the starting content when nothing is saved yet. */
function botg_sections( $post_id ) {
	$rows = botg_field( 'sections', $post_id );
	if ( is_array( $rows ) && $rows ) {
		return $rows;
	}
	if ( (int) get_option( 'page_on_front' ) === (int) $post_id ) {
		return botg_content( 'home' );
	}
	return 'page' === get_post_type( $post_id ) ? ( botg_content( 'pages' )[ get_page_uri( $post_id ) ]['sections'] ?? array() ) : array();
}

/** Prints sections (parent blocks). Each layout has its own file in template-parts/sections/. */
function botg_render_sections( $rows ) {
	$own_css = array( 'hero', 'ticker', 'team', 'services', 'advice', 'photo', 'clarity_teaser', 'image_text', 'logos', 'stories' );
	foreach ( (array) $rows as $row ) {
		if ( empty( $row['acf_fc_layout'] ) || ! empty( $row['hide'] ) ) {
			continue;
		}
		$wrap = is_front_page() && ! in_array( $row['acf_fc_layout'], $own_css, true );
		echo $wrap ? '<div class="sub">' : '';
		get_template_part( 'template-parts/sections/' . sanitize_file_name( $row['acf_fc_layout'] ), null, $row );
		echo $wrap ? '</div>' : '';
	}
}

/** Prints child blocks. Each layout has its own file in template-parts/blocks/. */
function botg_render_blocks( $rows ) {
	foreach ( (array) $rows as $row ) {
		if ( ! empty( $row['acf_fc_layout'] ) ) {
			get_template_part( 'template-parts/blocks/' . sanitize_file_name( $row['acf_fc_layout'] ), null, $row );
		}
	}
}

/** id="..." for a section's link name. */
function botg_anchor( $row, $default = '' ) {
	$id = sanitize_title( ! empty( $row['anchor'] ) ? $row['anchor'] : $default );
	return $id ? ' id="' . esc_attr( $id ) . '"' : '';
}

/** An <img>. $image is a Media Library ID, or a file in assets/images/ (starting content). */
function botg_img( $image, $class = '', $alt = null, $size = 'large', $attrs = array() ) {
	if ( ! $image ) {
		return '';
	}
	$attrs = array_merge( array( 'class' => $class, 'loading' => 'lazy' ), $attrs );
	if ( is_numeric( $image ) ) {
		if ( $alt ) {
			$attrs['alt'] = $alt;
		}
		return wp_get_attachment_image( (int) $image, $size, false, $attrs );
	}
	$attrs['src'] = BOTG_URI . '/assets/images/' . $image;
	$attrs['alt'] = $alt ? $alt : ( botg_content( 'alts' )[ $image ] ?? '' );
	$html         = '';
	foreach ( $attrs as $key => $value ) {
		$html .= ' ' . $key . '="' . esc_attr( $value ) . '"';
	}
	return '<img' . $html . '>';
}

/** The service's own words, for its folder on the Services page. */
function botg_service_text( $post_id ) {
	$text = botg_lead_and_body( $post_id )[0];
	return $text ? wp_strip_all_tags( $text ) : botg_summary( $post_id, 400 );
}

/** Is this picture taller than it is wide? Same input as botg_img(). */
function botg_is_tall( $image ) {
	$size = is_numeric( $image ) ? wp_get_attachment_metadata( (int) $image ) : @getimagesize( BOTG_DIR . '/assets/images/' . $image );
	$wide = $size['width'] ?? $size[0] ?? 0;
	return $wide && ( $size['height'] ?? $size[1] ?? 0 ) > $wide;
}

/** A service's photo: its Photo field, then the theme's own photo for it, then the featured image. */
function botg_service_photo( $post_id, $class = '' ) {
	$photo = botg_field( 'photo', $post_id );
	$photo = $photo ? $photo : ( botg_content( 'extras' )['services'][ get_post_field( 'post_name', $post_id ) ]['image'] ?? '' );
	return $photo ? botg_img( $photo, $class ) : botg_cover( $post_id, $class, null, 'large' );
}

/** Featured image, or a stock photo picked by position so cards are never blank. */
function botg_cover( $post_id, $class = 'thumb', $index = null, $size = 'medium_large' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, array( 'class' => $class ) );
	}
	$photos = array( 359, 357, 366, 362, 358, 364, 352, 360, 353, 363, 351, 356 );
	return botg_img( 'photos/' . $photos[ ( null === $index ? (int) $post_id : $index ) % count( $photos ) ] . '.jpg', $class, get_the_title( $post_id ) );
}

/** Attributes for a link that opens the booking popup. */
function botg_book_attrs() {
	return 'href="' . esc_url( botg_option( 'booking_url', 'https://calendly.com/bookkeepingonthego/20min' ) ) . '" data-book target="_blank" rel="noopener"';
}

/** Attributes for a link field; the booking popup when it is empty. */
function botg_link_attrs( $link ) {
	if ( empty( $link['url'] ) ) {
		return botg_book_attrs();
	}
	return 'href="' . esc_url( botg_local_url( $link['url'] ) ) . '"' . ( ! empty( $link['target'] ) ? ' target="_blank" rel="noopener"' : '' );
}

/** /about/ becomes this site's address, so content moves between local, staging and live. */
function botg_local_url( $url ) {
	return 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ? home_url( $url ) : $url;
}

/** One line of text about a post, for cards. */
function botg_summary( $post_id, $length = 130 ) {
	$text = get_post_meta( $post_id, 'card_summary', true );
	if ( ! $text && 'post' === get_post_type( $post_id ) ) {
		$text = botg_field( 'summary', $post_id );
	}
	if ( ! $text ) {
		$post = get_post( $post_id );
		$text = $post->post_excerpt ? $post->post_excerpt : botg_tidy( strip_shortcodes( do_blocks( $post->post_content ) ) );
	}
	$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( preg_replace( '/<\/(p|h\d|li)>/', '$0 ', $text ) ), ENT_QUOTES, 'UTF-8' ) ) );
	return mb_strlen( $text ) <= $length ? $text : preg_replace( '/\s+\S*$/u', '', mb_substr( $text, 0, $length ) ) . '...';
}

/** A card linking to a post. */
function botg_card( $post_id, $media = null, $meta = '' ) {
	printf(
		'<a class="s-card reveal" href="%s">%s<h3>%s</h3><p>%s%s</p><span class="more">Read more</span></a>',
		esc_url( get_permalink( $post_id ) ),
		null === $media ? botg_cover( $post_id ) : $media, // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html( get_the_title( $post_id ) ),
		$meta ? esc_html( $meta ) . ' &middot; ' : '',
		esc_html( botg_summary( $post_id ) )
	);
}

/** A partner's logo, or '' when it has none. */
function botg_partner_image( $post_id, $alt = '' ) {
	$logos = array( 'xero' => 'xero-gold-partner.png', 'myob' => 'myob-diamond-partner.png', 'cin7' => 'cin7-partner.png', 'dext' => 'dext-partner.png', 'hubdoc' => 'hubdoc-partner.png', 'quickbooks-online' => 'quickbooks-proadvisor.png' );
	$slug  = get_post_field( 'post_name', $post_id );
	if ( isset( $logos[ $slug ] ) ) {
		return botg_img( 'partners/' . $logos[ $slug ], '', $alt ? $alt : get_the_title( $post_id ) . ' logo' );
	}
	return has_post_thumbnail( $post_id ) ? get_the_post_thumbnail( $post_id, 'medium' ) : '';
}

function botg_partner_logo( $post_id ) {
	$logo = botg_partner_image( $post_id );
	return '<div class="logo">' . ( $logo ? $logo : '<b>' . esc_html( get_the_title( $post_id ) ) . '</b>' ) . '</div>';
}

/** A field that was never saved uses the starting content. Saved but empty stays empty, so a section can be removed. */
function botg_saved_or( $name, $post_id, $start ) {
	$value = metadata_exists( 'post', $post_id, $name ) ? botg_field( $name, $post_id ) : null;
	return null === $value ? $start : $value;
}

/** Part of a service page. Starting content: content/services.json. */
function botg_service_part( $name, $post_id ) {
	return botg_saved_or( $name, $post_id, botg_content( 'services' )[ get_post_field( 'post_name', $post_id ) ][ $name ] ?? '' );
}

/** A partner's group ('job') or short line ('line') on the Partners page. */
function botg_partner_part( $name, $post_id ) {
	return botg_saved_or( $name, $post_id, botg_content( 'extras' )['partner_list'][ get_post_field( 'post_name', $post_id ) ][ $name ] ?? '' );
}

/** Trail of array( label, url ); the last one has no url. */
function botg_crumbs( $trail ) {
	echo '<nav class="s-crumbs" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">Home</a>';
	foreach ( $trail as $item ) {
		echo ' / ' . ( empty( $item[1] ) ? '<span>' . esc_html( $item[0] ) . '</span>' : '<a href="' . esc_url( botg_local_url( $item[1] ) ) . '">' . esc_html( $item[0] ) . '</a>' );
	}
	echo '</nav>';
}

/** The top band of every inner page. $extra is ready-made HTML. $crumb is the short name in the trail, if not the title. */
function botg_hero( $title, $lead = '', $trail = array(), $extra = '', $crumb = '' ) {
	echo '<section class="s-hero"><i class="blob a"></i><i class="blob b"></i><div class="wrap">';
	botg_crumbs( array_merge( $trail, array( array( $crumb ? $crumb : $title, '' ) ) ) );
	echo '<h1>' . esc_html( $title ) . '</h1>';
	echo $lead ? '<p class="lead">' . esc_html( $lead ) . '</p>' : '';
	echo $extra . '</div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/** The "next step" band; wording in Appearance > Theme options. */
function botg_next_step() {
	get_template_part( 'template-parts/sections/cta', null, array(
		'title'  => botg_option( 'cta_title', "Let's talk about your next step." ),
		'text'   => botg_option( 'cta_text', 'Free consultation. Response within one business day.' ),
		'button' => botg_option( 'cta_button', 'Book a free consultation' ),
	) );
}

/** Partners in list order: Xero and MYOB first, then A to Z. */
function botg_partner_order( $posts ) {
	$first = array( 'xero' => 0, 'myob' => 1 );
	usort( $posts, function ( $a, $b ) use ( $first ) {
		$rank = ( $first[ $a->post_name ] ?? 2 ) <=> ( $first[ $b->post_name ] ?? 2 );
		return $rank ? $rank : strcasecmp( $a->post_title, $b->post_title );
	} );
	return $posts;
}

/** Heading and intro of a list page, from Theme options. */
function botg_list_text( $key, $title, $lead ) {
	return array( botg_option( $key . '_title', $title ), botg_option( $key . '_lead', $lead ) );
}

/** The sidebar card shown beside services, guides and posts. */
function botg_consult_box() {
	echo '<div class="box solid"><h4>Free consultation</h4><p>Tell us where you are. We reply within one business day.</p><a class="btn gold" ' . botg_book_attrs() . '>Get in touch</a></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

function botg_author( $post_id ) {
	$name = get_post_meta( $post_id, 'byline', true );
	return $name ? $name : get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) );
}
