<?php
/** A list pulled from the site: services, partners, posts, guides, testimonials or team. */
$type = $args['source'] ?? 'post';
if ( ! post_type_exists( $type ) ) {
	return;
}
$team  = 'team_member' === $type;
$order = in_array( $type, array( 'post', 'guide', 'testimonial' ), true ) ? array( 'orderby' => 'date', 'order' => 'DESC' ) : array( 'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) );
$posts = get_posts( array_merge( array( 'post_type' => $type, 'numberposts' => max( 1, (int) ( $args['count'] ?? 3 ) ) ), $order ) );
if ( ! $posts ) {
	return;
}
$bg = $args['background'] ?? 'white';
?>
<section<?php echo botg_anchor( $args ); // phpcs:ignore ?> class="s-sec<?php echo in_array( $bg, array( 'tint', 'lilac', 'purple' ), true ) ? ' ' . esc_attr( $bg ) : ''; ?>"><div class="wrap<?php echo $team ? ' narrow' : ''; ?>">
	<?php if ( ! empty( $args['title'] ) ) : ?><h2 class="center"><?php echo esc_html( $args['title'] ); ?></h2><?php endif; ?>
	<?php if ( ! empty( $args['text'] ) ) : ?><p class="center"><?php echo esc_html( $args['text'] ); ?></p><?php endif; ?>
	<?php
	if ( $team ) {
		foreach ( $posts as $item ) {
			get_template_part( 'template-parts/person', null, array( 'id' => $item->ID ) );
		}
	} else {
		echo '<div class="grid g3">';
		foreach ( $posts as $i => $item ) {
			if ( 'testimonial' === $type ) {
				get_template_part( 'template-parts/quote', null, array( 'id' => $item->ID ) );
			} elseif ( 'integration' === $type ) {
				botg_card( $item->ID, botg_partner_logo( $item->ID ) );
			} else {
				botg_card( $item->ID, botg_cover( $item->ID, 'thumb', $i ), 'post' === $type ? get_the_date( 'j F Y', $item ) : '' );
			}
		}
		echo '</div>';
	}
	if ( ! empty( $args['link']['url'] ) ) :
		?>
		<p class="center"><a class="btn" <?php echo botg_link_attrs( $args['link'] ); // phpcs:ignore ?>><?php echo esc_html( $args['link']['title'] ); ?></a></p>
	<?php endif; ?>
</div></section>
