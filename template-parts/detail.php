<?php
/** A service or guide: text on the left, its siblings on the right. args: trail, side, cover. */
list( $lead, $body ) = botg_lead_and_body( get_the_ID() );
botg_hero( get_the_title(), $lead, $args['trail'] );
$siblings = get_posts( array( 'post_type' => get_post_type(), 'numberposts' => 8, 'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) ) );
?>
<section class="s-sec"><div class="wrap aside">
	<article class="prose reveal"><?php echo $args['cover'] . $body; // phpcs:ignore ?></article>
	<aside><div class="box"><h4><?php echo esc_html( $args['side'] ); ?></h4>
		<?php foreach ( $siblings as $item ) : ?><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"<?php echo get_the_ID() === $item->ID ? ' aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $item ) ); ?></a><?php endforeach; ?></div>
		<?php botg_consult_box(); ?></aside>
</div></section>
<?php botg_next_step(); ?>
