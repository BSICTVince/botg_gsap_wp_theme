<?php
/** Content section: the parent block that holds child blocks, in one or two columns. */
$two   = '2' === (string) ( $args['columns'] ?? '1' );
$wide  = $two || 'wide' === ( $args['width'] ?? 'narrow' );
$bg    = $args['background'] ?? 'white';
$class = in_array( $bg, array( 'tint', 'lilac', 'purple' ), true ) ? ' ' . $bg : '';
$title = trim( (string) ( $args['title'] ?? '' ) );
?>
<section<?php echo botg_anchor( $args ); // phpcs:ignore ?> class="s-sec<?php echo esc_attr( $class ); ?>">
	<?php if ( $two ) : ?>
		<div class="wrap split<?php echo ! empty( $args['flip'] ) ? ' flip' : ''; ?>">
			<div class="reveal"><?php echo $title ? '<h2>' . esc_html( $title ) . '</h2>' : ''; ?><?php botg_render_blocks( $args['blocks'] ?? array() ); ?></div>
			<div class="reveal"><?php botg_render_blocks( $args['blocks_right'] ?? array() ); ?></div>
		</div>
	<?php else : ?>
		<div class="wrap<?php echo $wide ? '' : ' narrow reveal' . ( $title ? '' : ' prose' ); ?>">
			<?php echo $title ? '<h2' . ( $wide ? ' class="center"' : '' ) . '>' . esc_html( $title ) . '</h2>' : ''; ?>
			<?php botg_render_blocks( $args['blocks'] ?? array() ); ?>
		</div>
	<?php endif; ?>
</section>
