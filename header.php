<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( is_front_page() ? 'bg-white' : '' ); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<?php if ( is_front_page() ) : ?>
<div id="progress" class="fixed top-0 left-0 right-0 h-1 bg-magenta z-50"></div>
<?php endif; ?>
<header id="nav" class="s-header">
	<div class="s-top"><div>
		<a href="tel:<?php echo esc_attr( botg_site( 'phone_link' ) ); ?>"><?php echo esc_html( botg_site( 'phone' ) ); ?></a>
		<?php if ( botg_menu( 'client-area' ) ) : ?>
		<div class="s-item s-has s-client"><button type="button" class="s-caret" aria-expanded="false">Client Area</button>
			<ul class="s-drop"><?php foreach ( botg_menu( 'client-area' ) as $item ) : ?><li><?php echo botg_menu_link( $item ); // phpcs:ignore ?></li><?php endforeach; ?></ul>
		</div>
		<?php endif; ?>
	</div></div>
	<div class="s-bar">
		<a class="s-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( BOTG_URI . '/assets/images/logo.png' ); ?>" alt="Bookkeeping On The Go, BAS and Bookkeeping Services" width="500" height="250"></a>
		<nav aria-label="Main"><ul class="s-menu">
			<?php foreach ( botg_menu( 'primary' ) as $item ) : ?>
				<li class="s-item<?php echo $item['kids'] ? ' s-has' : ''; ?>"><?php echo botg_menu_link( $item, 's-link' . ( $item['current'] ? ' is-active' : '' ) ); // phpcs:ignore ?>
				<?php if ( $item['kids'] ) : ?>
					<button type="button" class="s-caret" aria-expanded="false" aria-label="Show <?php echo esc_attr( $item['label'] ); ?> menu"></button>
					<ul class="s-drop<?php echo count( $item['kids'] ) > 6 ? ' s-wide' : ''; ?>"><?php foreach ( $item['kids'] as $kid ) : ?><li><?php echo botg_menu_link( $kid ); // phpcs:ignore ?></li><?php endforeach; ?></ul>
				<?php endif; ?></li>
			<?php endforeach; ?>
		</ul></nav>
		<a class="s-cta" <?php echo botg_book_attrs(); // phpcs:ignore ?>><?php echo esc_html( botg_option( 'header_button', 'Free consultation' ) ); ?></a>
		<button type="button" class="s-burger" aria-label="Open menu" aria-expanded="false"><i></i><i></i><i></i></button>
	</div>
	<div class="s-mobile" hidden>
		<?php foreach ( botg_menu( 'primary' ) as $item ) : ?>
			<?php if ( ! $item['kids'] ) : ?>
				<?php echo botg_menu_link( $item ); // phpcs:ignore ?>
			<?php else : ?>
				<details><summary><?php echo esc_html( $item['label'] ); ?></summary>
				<?php if ( '#' !== $item['url'] && ! in_array( $item['url'], wp_list_pluck( $item['kids'], 'url' ), true ) ) : ?><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?> overview</a><?php endif; ?>
				<?php foreach ( $item['kids'] as $kid ) { echo botg_menu_link( $kid ); } // phpcs:ignore ?></details>
			<?php endif; ?>
		<?php endforeach; ?>
		<a <?php echo botg_book_attrs(); // phpcs:ignore ?>><?php echo esc_html( botg_option( 'header_button', 'Free consultation' ) ); ?></a>
	</div>
</header>
<main id="main">
