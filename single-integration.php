<?php
/** Partner: how the software plugs into your books. */
get_header();
the_post();
$botg_id    = get_the_ID();
$botg_slug  = get_post_field( 'post_name' );
$botg_extra = botg_content( 'extras' );
list( $botg_lead, $botg_body ) = botg_lead_and_body( $botg_id );
$botg_login = get_post_meta( $botg_id, 'login_url', true );
$botg_login = $botg_login ? $botg_login : ( $botg_extra['partner_login'][ $botg_slug ] ?? '' );
$botg_steps = array();
foreach ( array( 'goes_in' => 'Goes in', 'we_do' => 'We do', 'you_get' => 'You get' ) as $botg_name => $botg_label ) {
	$botg_value = botg_field( $botg_name );
	$botg_steps[ $botg_label ] = $botg_value ? $botg_value : ( $botg_extra['partner_flow'][ $botg_slug ][ count( $botg_steps ) ] ?? '' );
}
?>
<section class="pt-hero"><div class="wrap">
	<div><?php botg_crumbs( array( array( 'Partners', '/partners/' ), array( get_the_title(), '' ) ) ); ?>
		<h1><?php the_title(); ?></h1><p class="lead"><?php echo esc_html( $botg_lead ); ?></p>
		<div class="pt-actions"><a class="btn gold" <?php echo botg_book_attrs(); // phpcs:ignore ?>>Free consultation</a><?php if ( $botg_login ) : ?><a class="pt-login" href="<?php echo esc_url( $botg_login ); ?>" target="_blank" rel="noopener"><?php the_title(); ?> login</a><?php endif; ?></div></div>
	<div class="pt-plug"><div class="pt-node"><?php echo botg_partner_logo( $botg_id ); // phpcs:ignore ?></div><span class="pt-wire" aria-hidden="true"><i></i></span><div class="pt-node"><img src="<?php echo esc_url( BOTG_URI . '/assets/images/logo.png' ); ?>" alt="Bookkeeping On The Go"></div></div>
</div></section>
<section class="s-sec"><div class="wrap">
	<?php if ( array_filter( $botg_steps ) ) : ?><h2 class="center">How it works with your books</h2>
	<ol class="pt-flow"><?php foreach ( array_filter( $botg_steps ) as $botg_label => $botg_value ) : ?><li><small><?php echo esc_html( $botg_label ); ?></small><p><?php echo esc_html( $botg_value ); ?></p></li><?php endforeach; ?></ol><?php endif; ?>
	<?php echo $botg_body ? '<div class="prose">' . $botg_body . '</div>' : ''; // phpcs:ignore ?>
</div></section>
<section class="s-sec tint"><div class="wrap"><h2 class="center">Other tools we work with</h2><div class="pt-others">
	<?php foreach ( get_posts( array( 'post_type' => 'integration', 'numberposts' => 20, 'post__not_in' => array( $botg_id ), 'orderby' => 'title', 'order' => 'ASC' ) ) as $botg_item ) : ?><a href="<?php echo esc_url( get_permalink( $botg_item ) ); ?>"><?php echo esc_html( get_the_title( $botg_item ) ); ?></a><?php endforeach; ?>
</div></div></section>
<?php
botg_next_step();
get_footer();
