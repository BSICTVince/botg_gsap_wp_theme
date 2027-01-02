<?php
/** One service, in short sections. Each part is a field on the service; an empty part is not shown. */
get_header();
the_post();
$botg_id = get_the_ID();
$botg    = array();
foreach ( array( 'intro', 'facts', 'care_title', 'care', 'kinds_title', 'kinds', 'kinds_note', 'steps_title', 'steps', 'dates_title', 'dates_text', 'dates', 'faqs', 'review_name' ) as $botg_name ) {
	$botg[ $botg_name ] = botg_service_part( $botg_name, $botg_id );
}
list( $botg_lead, $botg_body ) = botg_lead_and_body( $botg_id );
if ( $botg['intro'] && $botg['care'] && ! $botg_lead ) {
	$botg_body = trim( preg_replace( '#^\s*<p[^>]*>.*?</p>#s', '', $botg_body, 1 ) ); // The sections below say the same as this first paragraph.
}
$botg_review = botg_review_by( $botg['review_name'] );
$botg_others = get_posts( array( 'post_type' => 'service', 'numberposts' => 3, 'post__not_in' => array( $botg_id ), 'orderby' => 'title', 'order' => 'ASC' ) );
?>
<section class="s-hero sd-hero"><i class="blob a"></i><i class="blob b"></i><div class="wrap sd-top">
	<div><?php botg_crumbs( array( array( 'Services', '/services/' ), array( get_the_title(), '' ) ) ); ?>
		<h1><?php the_title(); ?></h1><p class="lead"><?php echo esc_html( $botg['intro'] ? $botg['intro'] : $botg_lead ); ?></p>
		<div class="sd-act"><a class="btn gold" <?php echo botg_book_attrs(); // phpcs:ignore ?>><?php echo esc_html( botg_option( 'cta_button', 'Book a free consultation' ) ); ?></a><a class="sd-call" href="tel:<?php echo esc_attr( botg_site( 'phone_link' ) ); ?>">Call <?php echo esc_html( botg_site( 'phone' ) ); ?></a></div></div>
	<?php echo str_replace( 'loading="lazy"', 'fetchpriority="high"', botg_service_photo( $botg_id, 'sd-photo' ) ); // phpcs:ignore ?>
</div></section>
<?php if ( $botg['facts'] ) : ?>
<div class="wrap"><dl class="sd-glance"><?php foreach ( $botg['facts'] as $botg_row ) : ?><div><dt><?php echo esc_html( $botg_row['label'] ); ?></dt><dd><?php echo esc_html( $botg_row['text'] ); ?></dd></div><?php endforeach; ?></dl></div>
<?php endif; if ( $botg['care'] ) : ?>
<section class="s-sec"><div class="wrap"><h2 class="center"><?php echo esc_html( $botg['care_title'] ? $botg['care_title'] : 'What we take care of' ); ?></h2><div class="sd-care">
	<?php foreach ( $botg['care'] as $botg_row ) : ?><div class="s-card"><b><?php echo esc_html( $botg_row['title'] ); ?></b><p><?php echo esc_html( $botg_row['text'] ); ?></p></div><?php endforeach; ?>
</div></div></section>
<?php endif; if ( $botg_body || ( ! $botg['care'] && $botg['intro'] && $botg_lead ) ) : ?>
<section class="s-sec"><div class="wrap narrow prose reveal"><?php echo $botg_body ? $botg_body : '<p>' . esc_html( $botg_lead ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content. ?></div></section>
<?php endif; if ( $botg['kinds'] ) : ?>
<section class="s-sec tint"><div class="wrap"><h2 class="center"><?php echo esc_html( $botg['kinds_title'] ); ?></h2><div class="sd-two">
	<?php foreach ( $botg['kinds'] as $botg_i => $botg_row ) : ?><div class="s-card"><span class="sd-tag<?php echo $botg_i % 2 ? ' alt' : ''; ?>"><?php echo esc_html( $botg_row['tag'] ); ?></span><h3><?php echo esc_html( $botg_row['title'] ); ?></h3><p><?php echo esc_html( $botg_row['text'] ); ?></p><ul class="ticks"><?php foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $botg_row['points'] ) ) ) as $botg_point ) : ?><li><?php echo esc_html( $botg_point ); ?></li><?php endforeach; ?></ul></div><?php endforeach; ?>
</div><?php if ( $botg['kinds_note'] ) : ?><p class="center sd-note"><?php echo esc_html( $botg['kinds_note'] ); ?> <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact us</a></p><?php endif; ?></div></section>
<?php endif; if ( $botg['steps'] ) : ?>
<section class="s-sec<?php echo $botg['kinds'] ? '' : ' tint'; ?>"><div class="wrap"><h2 class="center"><?php echo esc_html( $botg['steps_title'] ? $botg['steps_title'] : 'How it works' ); ?></h2><ol class="sd-steps">
	<?php foreach ( $botg['steps'] as $botg_row ) : ?><li><b><?php echo esc_html( $botg_row['title'] ); ?></b><p><?php echo esc_html( $botg_row['text'] ); ?></p></li><?php endforeach; ?>
</ol></div></section>
<?php endif; if ( $botg['dates'] ) : ?>
<section class="sd-dates"><div class="wrap"><h2><?php echo esc_html( $botg['dates_title'] ); ?></h2><p><?php echo esc_html( $botg['dates_text'] ); ?></p><div class="sd-q">
	<?php foreach ( $botg['dates'] as $botg_row ) : ?><div><small><?php echo esc_html( $botg_row['label'] ); ?></small><b><?php echo esc_html( $botg_row['date'] ); ?></b></div><?php endforeach; ?>
</div><a href="<?php echo esc_url( home_url( '/key-dates/' ) ); ?>">See all key dates</a></div></section>
<?php endif; if ( $botg['faqs'] || $botg_review ) : ?>
<section class="s-sec"><div class="wrap<?php echo $botg['faqs'] && $botg_review ? ' sd-half' : ' narrow'; ?>">
	<?php if ( $botg['faqs'] ) : ?><div><h2>Common questions</h2><?php get_template_part( 'template-parts/blocks/faq', null, array( 'items' => $botg['faqs'] ) ); ?></div><?php endif; ?>
	<?php if ( $botg_review ) { get_template_part( 'template-parts/review', null, array( 'review' => $botg_review, 'class' => 's-quote sd-say' ) ); } ?>
</div></section>
<?php endif; if ( $botg_others ) : ?>
<section class="s-sec tint"><div class="wrap"><h2 class="center">Other ways we help</h2><div class="sd-more">
	<?php foreach ( $botg_others as $botg_item ) : ?><a href="<?php echo esc_url( get_permalink( $botg_item ) ); ?>"><?php echo botg_service_photo( $botg_item->ID ); // phpcs:ignore ?><b><?php echo esc_html( get_the_title( $botg_item ) ); ?></b></a><?php endforeach; ?>
</div></div></section>
<?php endif;
botg_next_step();
get_footer();
