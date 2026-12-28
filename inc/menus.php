<?php
/** Header and footer menus. Until a menu is chosen in Appearance > Menus, the approved one is shown. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Starting menu items whose pages exist here: array( label, url, children ). */
function botg_default_menu( $location ) {
	$exists = function ( $url ) {
		if ( '/' === $url || 0 === strpos( $url, 'http' ) ) {
			return true;
		}
		if ( preg_match( '/\.pdf$/', $url ) ) {
			return file_exists( ABSPATH . ltrim( $url, '/' ) );
		}
		foreach ( array( 'service', 'integration', 'guide', 'testimonial' ) as $type ) {
			if ( post_type_exists( $type ) && wp_make_link_relative( (string) get_post_type_archive_link( $type ) ) === $url ) {
				return true;
			}
		}
		$page = get_page_by_path( trim( $url, '/' ) );
		$id   = $page ? $page->ID : url_to_postid( home_url( $url ) );
		return $id && 'publish' === get_post_status( $id );
	};
	// A PDF that is not at its usual address: use the copy in Weavit > Downloads.
	$fix = function ( $url ) use ( $exists ) {
		if ( preg_match( '/\.pdf$/', $url ) && ! $exists( $url ) && function_exists( 'weavit_download_url_by_slug' ) ) {
			$file = weavit_download_url_by_slug( basename( $url, '.pdf' ) );
			return $file ? wp_make_link_relative( $file ) : $url;
		}
		return $url;
	};
	$items = array();
	foreach ( botg_content( 'menu' )[ $location ] ?? array() as $item ) {
		foreach ( $item[2] as $i => $kid ) {
			$item[2][ $i ][1] = $fix( $kid[1] );
		}
		$kids = array_values( array_filter( $item[2], function ( $kid ) use ( $exists ) {
			return $exists( $kid[1] );
		} ) );
		if ( $kids || $exists( $item[1] ) ) {
			$items[] = array( $item[0], $item[1], $kids );
		}
	}
	return $items;
}

/** A menu as a simple tree: array( label, url, children, current, new_tab ). */
function botg_menu( $location ) {
	static $cache = array();
	if ( isset( $cache[ $location ] ) ) {
		return $cache[ $location ];
	}
	$tree = array();
	$menu = get_nav_menu_locations()[ $location ] ?? 0;
	$rows = $menu ? wp_get_nav_menu_items( $menu ) : array();
	if ( $rows ) {
		_wp_menu_item_classes_by_context( $rows );
		foreach ( $rows as $row ) {
			$item = array( 'label' => $row->title, 'url' => botg_local_url( $row->url ), 'kids' => array(), 'current' => (bool) array_intersect( array( 'current-menu-item', 'current-menu-ancestor' ), $row->classes ), 'blank' => '_blank' === $row->target );
			if ( $row->menu_item_parent && isset( $tree[ $row->menu_item_parent ] ) ) {
				$tree[ $row->menu_item_parent ]['kids'][] = $item;
			} elseif ( ! $row->menu_item_parent ) {
				$tree[ $row->ID ] = $item;
			}
		}
	} else {
		$here = home_url( add_query_arg( array() ) );
		$make = function ( $label, $url ) use ( $here ) {
			$url = botg_local_url( $url );
			return array( 'label' => $label, 'url' => $url, 'kids' => array(), 'current' => untrailingslashit( $url ) === untrailingslashit( $here ), 'blank' => 0 !== strpos( $url, home_url() ) );
		};
		foreach ( botg_default_menu( $location ) as $item ) {
			$row = $make( $item[0], $item[1] );
			foreach ( $item[2] as $kid ) {
				$kid            = $make( $kid[0], $kid[1] );
				$row['kids'][]  = $kid;
				$row['current'] = $row['current'] || $kid['current'];
			}
			$tree[] = $row;
		}
	}
	$cache[ $location ] = array_values( $tree );
	return $cache[ $location ];
}

function botg_menu_link( $item, $class = '' ) {
	return sprintf(
		'<a%s href="%s"%s%s>%s</a>',
		$class ? ' class="' . esc_attr( $class ) . '"' : '',
		esc_url( $item['url'] ),
		$item['current'] && ! $item['kids'] ? ' aria-current="page"' : '',
		$item['blank'] ? ' target="_blank" rel="noopener"' : '',
		esc_html( $item['label'] )
	);
}

/** The links of a menu, one after another (footer columns). */
function botg_menu_links( $location ) {
	return implode( '', array_map( 'botg_menu_link', botg_menu( $location ) ) );
}
