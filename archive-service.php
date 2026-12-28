<?php
/** Services: each one is a client file folder. Tab, timing and ticks are on the service itself. */
get_header();
list( $botg_title, $botg_lead ) = botg_list_text( 'service', 'What we do', 'Your books have a rhythm. Here is who looks after each part of it.' );
$botg_start = botg_content( 'extras' )['services'];
$botg_files = array();
foreach ( $GLOBALS['wp_query']->posts as $botg_post ) {
	$start        = $botg_start[ $botg_post->post_name ] ?? array();
	$ticks        = botg_field( 'ticks', $botg_post->ID );
	$tab          = botg_field( 'tab', $botg_post->ID );
	$when         = botg_field( 'when', $botg_post->ID );
	$position     = array_search( $botg_post->post_name, array_keys( $botg_start ), true );
	$botg_files[] = array(
		'post'  => $botg_post,
		'tab'   => $tab ? $tab : ( $start['tab'] ?? $botg_post->post_title ),
		'when'  => $when ? $when : ( $start['when'] ?? '' ),
		'ticks' => $ticks ? wp_list_pluck( $ticks, 'text' ) : ( $start['lines'] ?? array() ),
		'order' => $botg_post->menu_order * 100 + ( false === $position ? 50 : $position ),
	);
}
$botg_files = wp_list_sort( $botg_files, 'order' );
$botg_jump  = '';
foreach ( $botg_files as $file ) {
	$botg_jump .= '<a href="#' . esc_attr( $file['post']->post_name ) . '"><small>' . esc_html( $file['when'] ) . '</small>' . esc_html( $file['tab'] ) . '</a>';
}
botg_hero( $botg_title, $botg_lead, array(), '<nav class="sv-jump" aria-label="Jump to a service">' . $botg_jump . '</nav>', 'Services' );
?>
<section class="sv"><div class="wrap">
	<?php foreach ( $botg_files as $i => $file ) : $id = $file['post']->ID; ?>
	<article class="sv-file v<?php echo (int) $i % 3; ?>" id="<?php echo esc_attr( $file['post']->post_name ); ?>" style="--i:<?php echo (int) $i; ?>">
		<div class="sv-tab"><b><?php printf( '%02d', (int) $i + 1 ); ?></b><?php echo esc_html( $file['tab'] ); ?></div>
		<div class="sv-sheet"><div class="sv-text"><p class="sv-when"><?php echo esc_html( $file['when'] ); ?></p><h2><?php echo esc_html( get_the_title( $id ) ); ?></h2>
			<p><?php echo esc_html( botg_service_text( $id ) ); ?></p>
			<?php if ( $file['ticks'] ) : ?><ul class="sv-ticks"><?php foreach ( $file['ticks'] as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul><?php endif; ?>
			<a class="btn" href="<?php echo esc_url( get_permalink( $id ) ); ?>">See <?php echo esc_html( $file['tab'] ); ?></a></div>
			<figure><?php echo botg_service_photo( $id ); // phpcs:ignore ?></figure></div>
	</article>
	<?php endforeach; ?>
</div></section>
<?php
get_template_part( 'template-parts/sections/cta', null, array(
	'title'  => botg_option( 'service_cta_title', 'Not sure which you need?' ),
	'text'   => botg_option( 'service_cta_text', 'Answer nine quick questions and see where your books stand.' ),
	'button' => botg_option( 'service_cta_button', 'Take the Clarity Check' ),
	'link'   => array( 'url' => botg_option( 'service_cta_link', '/clarity-check/' ) ),
) );
get_footer();
