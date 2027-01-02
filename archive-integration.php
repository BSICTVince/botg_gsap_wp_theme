<?php
/**
 * Partners: a scroll story of how the apps feed the books, then every partner by group, then the certifications.
 * Each partner picks its own group. The picture has room for two receipt apps, one staff app and two stock or job apps.
 */
get_header();
list( $botg_title, $botg_lead ) = botg_list_text( 'integration', 'Software we work with', 'We set up your apps, connect them and keep them working together.' );
botg_hero( $botg_title, $botg_lead, array(), '', 'Partners' );

$botg_groups = array( 'accounting' => 'Accounting', 'receipts' => 'Receipts and bills', 'staff' => 'Staff and rosters', 'stock' => 'Stock and jobs' );
$botg_jobs   = array_fill_keys( array_keys( $botg_groups ), array() );
foreach ( $GLOBALS['wp_query']->posts as $botg_post ) {
	$botg_job                 = botg_partner_part( 'job', $botg_post->ID );
	$botg_jobs[ isset( $botg_groups[ $botg_job ] ) ? $botg_job : 'accounting' ][] = $botg_post;
}
$botg_story = botg_option( 'partner_story', botg_content( 'extras' )['partner_story'] );

// Places in the picture: group, step, class, line to the middle.
$botg_map = array();
foreach ( array(
	array( 'receipts', 0, 1, 'n1', 'M95 100 C95 200 180 260 300 280' ),
	array( 'receipts', 1, 1, 'n2', 'M95 400 C95 330 180 300 300 280' ),
	array( 'staff', 0, 2, 'n3', 'M300 70 L300 280' ),
	array( 'stock', 0, 3, 'n4', 'M505 100 C505 200 420 260 300 280' ),
	array( 'stock', 1, 3, 'n5', 'M505 400 C505 330 420 300 300 280' ),
) as $botg_place ) {
	if ( isset( $botg_jobs[ $botg_place[0] ][ $botg_place[1] ] ) ) {
		$botg_map[] = array( 'post' => $botg_jobs[ $botg_place[0] ][ $botg_place[1] ], 'step' => $botg_place[2], 'class' => $botg_place[3], 'line' => $botg_place[4] );
	}
}
$botg_lines   = $botg_map;
$botg_lines[] = array( 'step' => 4, 'line' => 'M300 280 L300 505' );
$botg_names   = implode( ', ', array_map( function ( $place ) {
	return get_the_title( $place['post'] );
}, $botg_map ) );
?>
<section class="pf"><div class="wrap pf-in">
	<div class="pf-steps"><?php foreach ( $botg_story as $botg_i => $botg_row ) : ?><div class="pf-step"><span><?php echo (int) $botg_i + 1; ?></span><h2><?php echo esc_html( $botg_row['title'] ); ?></h2><p><?php echo esc_html( $botg_row['text'] ); ?></p></div><?php endforeach; ?></div>
	<div class="pf-stick"><div class="pf-map" role="img" aria-label="<?php echo esc_attr( $botg_names . ' feed your accounting file, which feeds your BAS' ); ?>">
		<svg viewBox="0 0 600 560" aria-hidden="true"><?php foreach ( $botg_lines as $botg_row ) : ?><path class="pf-base" d="<?php echo esc_attr( $botg_row['line'] ); ?>"/><path class="pf-line" data-step="<?php echo (int) $botg_row['step']; ?>" d="<?php echo esc_attr( $botg_row['line'] ); ?>"/><?php endforeach; foreach ( $botg_lines as $botg_row ) : ?><circle class="pf-dot" data-step="<?php echo (int) $botg_row['step']; ?>" r="7"/><?php endforeach; ?></svg>
		<?php foreach ( $botg_map as $botg_row ) : $botg_logo = botg_partner_image( $botg_row['post']->ID ); ?><div class="pf-node <?php echo esc_attr( $botg_row['class'] ); ?>" data-step="<?php echo (int) $botg_row['step']; ?>"><?php echo $botg_logo ? $botg_logo : '<b>' . esc_html( get_the_title( $botg_row['post'] ) ) . '</b>'; // phpcs:ignore ?></div><?php endforeach; ?>
		<div class="pf-node hub" data-step="0"><small>Your accounting file</small><b><?php echo esc_html( botg_option( 'partner_hub', 'Xero, MYOB or QuickBooks' ) ); ?></b></div>
		<div class="pf-node bas" data-step="4"><b><?php echo esc_html( botg_option( 'partner_end', 'BAS ready' ) ); ?> &#10003;</b></div>
	</div></div>
</div></section>
<section class="s-sec"><div class="wrap"><h2 class="center">Find your software</h2><div class="pf-groups">
	<?php foreach ( array_filter( $botg_jobs ) as $botg_job => $botg_posts ) : ?><div class="pf-group"><h3><?php echo esc_html( $botg_groups[ $botg_job ] ); ?></h3>
		<?php foreach ( $botg_posts as $botg_post ) : $botg_name = get_the_title( $botg_post ); $botg_logo = botg_partner_image( $botg_post->ID ); ?><a class="pf-row" href="<?php echo esc_url( get_permalink( $botg_post ) ); ?>"><span class="pf-logo" aria-hidden="true"><?php echo $botg_logo ? $botg_logo : '<b>' . esc_html( mb_substr( $botg_name, 0, 1 ) ) . '</b>'; // phpcs:ignore ?></span><span><b><?php echo esc_html( $botg_name ); ?></b><small><?php echo esc_html( botg_partner_part( 'line', $botg_post->ID ) ); ?></small></span><i aria-hidden="true">&rarr;</i></a>
		<?php endforeach; ?></div>
	<?php endforeach; ?>
</div></div></section>
<?php
$botg_certs = array_filter( (array) botg_option( 'certs', array() ), function ( $item ) {
	return ! empty( $item['image'] );
} );
if ( $botg_certs ) : ?>
<section class="s-sec tint pf-certs"><div class="wrap"><h2 class="center">Certifications and memberships</h2></div><div class="pf-strip"><?php foreach ( $botg_certs as $botg_row ) { echo botg_img( $botg_row['image'], '', $botg_row['name'], 'medium' ); } // phpcs:ignore ?></div></section>
<?php endif;
get_template_part( 'template-parts/sections/cta', null, array(
	'title'  => botg_option( 'integration_cta_title', 'Not sure which one suits you?' ),
	'text'   => botg_option( 'integration_cta_text', 'Tell us how you work and we will recommend what fits.' ),
	'button' => botg_option( 'cta_button', 'Book a free consultation' ),
) );
get_footer();
