<?php
/** Contact details and map beside a form. Details come from Weavit > Site Options. */
$form = (int) ( $args['form'] ?? 0 );
if ( ! $form && function_exists( 'bootg_get_system_form_id' ) ) {
	$form = (int) bootg_get_system_form_id( 'contact-form' );
}
$place = botg_site( 'address' );
?>
<section<?php echo botg_anchor( $args ); // phpcs:ignore ?> class="s-sec"><div class="wrap split top">
	<div class="reveal">
		<h2><?php echo esc_html( ! empty( $args['title'] ) ? $args['title'] : 'Contact details' ); ?></h2>
		<dl class="contact">
			<dt>Phone</dt><dd><a href="tel:<?php echo esc_attr( botg_site( 'phone_link' ) ); ?>"><?php echo esc_html( botg_site( 'phone' ) ); ?></a></dd>
			<dt>Email</dt><dd><a href="mailto:<?php echo esc_attr( botg_site( 'email' ) ); ?>"><?php echo esc_html( botg_site( 'email' ) ); ?></a></dd>
			<dt>Address</dt><dd><?php echo esc_html( $place ); ?></dd>
		</dl>
		<?php if ( ! empty( $args['map'] ) ) : ?>
			<iframe class="map" title="Map showing <?php echo esc_attr( $place ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="<?php echo esc_url( 'https://www.google.com/maps?q=' . rawurlencode( $place ) . '&z=16&output=embed' ); ?>"></iframe>
			<p><a class="btn" target="_blank" rel="noopener" href="<?php echo esc_url( 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $place ) ); ?>">Get directions</a></p>
		<?php endif; ?>
	</div>
	<div class="reveal"><h2>Send Us a Message</h2><p>Tell us a little about your business and what you need help with.</p>
		<?php echo $form && function_exists( 'bootg_render_form' ) ? bootg_render_form( $form ) : ''; // phpcs:ignore ?>
	</div>
</div></section>
