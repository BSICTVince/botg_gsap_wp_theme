<?php
/** Clarity Check: one question at a time, from the Weavit form (see inc/clarity.php). */
$form_id = botg_clarity_form_id();
if ( ! $form_id ) {
	return;
}
$questions = array();
$details   = array();
foreach ( bootg_get_form_schema( $form_id ) as $field ) {
	if ( in_array( $field['type'], array( 'select', 'radio', 'textarea' ), true ) ) {
		$questions[] = $field;
	} else {
		$details[] = $field;
	}
}
wp_enqueue_script( 'botg-clarity', BOTG_URI . '/assets/js/clarity.js', array( 'botg-site' ), botg_ver( 'assets/js/clarity.js' ), true );
?>
<section<?php echo botg_anchor( $args ); // phpcs:ignore ?> class="cc"><div class="wrap"><div class="cc-card">
	<aside class="cc-desk" aria-hidden="true">
		<div class="cc-box"><?php echo botg_img( 'live/shoebox.jpg', '', null, 'large', array( 'width' => 720, 'height' => 540 ) ); // phpcs:ignore ?><div class="cc-slips"></div></div>
		<ul class="cc-trays"><?php foreach ( botg_content( 'clarity' )['trays'] as $key => $label ) : ?><li data-stop="<?php echo esc_attr( $key ); ?>"><span><?php echo esc_html( $label ); ?></span><div class="cc-pile"></div></li><?php endforeach; ?></ul>
	</aside>
	<div class="cc-main">
		<div class="cc-progress" role="progressbar" aria-label="Progress" aria-valuemin="0" aria-valuemax="100"><i></i></div>
		<p class="cc-count" aria-live="polite"></p>
		<form class="cc-form" novalidate method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-form-id="<?php echo esc_attr( $form_id ); ?>">
			<?php wp_nonce_field( 'bootg_form_submit_' . $form_id ); ?>
			<input type="hidden" name="action" value="bootg_form_submit"><input type="hidden" name="bootg_form_id" value="<?php echo esc_attr( $form_id ); ?>"><input type="hidden" name="redirect_to" value="<?php echo esc_url( get_permalink() ); ?>">
			<p style="position:absolute;left:-9999px" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
			<?php
			foreach ( $questions as $field ) :
				$name = 'bootg_field[' . $field['field_id'] . ']';
				$text = preg_replace( '/^\s*\d+[.)]\s*/', '', $field['label'] );
				$info = botg_clarity_question( $field['label'] );
				?>
				<fieldset class="cc-step" data-area="<?php echo esc_attr( $info['area'] ); ?>"<?php echo empty( $field['required'] ) ? ' data-optional' : ''; ?>><legend><?php echo esc_html( $text ); ?></legend>
				<?php if ( 'textarea' === $field['type'] ) : ?>
					<textarea name="<?php echo esc_attr( $name ); ?>" rows="4" placeholder="<?php echo empty( $field['required'] ) ? 'Optional' : ''; ?>" aria-label="<?php echo esc_attr( $text ); ?>"></textarea>
				<?php else : ?>
					<div class="cc-options"><?php foreach ( (array) $field['options'] as $answer ) : ?><label class="cc-opt"><input type="radio" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $answer ); ?>" data-score="<?php echo esc_attr( $info['scores'][ $answer ] ?? '' ); ?>"><span><?php echo esc_html( $answer ); ?></span></label><?php endforeach; ?></div>
				<?php endif; ?></fieldset>
			<?php endforeach; ?>
			<fieldset class="cc-step" data-area="you"><legend>Where should we send your result?</legend><div class="cc-fields">
				<?php foreach ( $details as $field ) : ?>
					<label><?php echo esc_html( $field['label'] ); ?><input type="<?php echo esc_attr( in_array( $field['type'], array( 'email', 'tel', 'checkbox' ), true ) ? $field['type'] : 'text' ); ?>" name="bootg_field[<?php echo esc_attr( $field['field_id'] ); ?>]"<?php echo ! empty( $field['required'] ) ? ' required' : ''; ?>></label>
				<?php endforeach; ?></div>
				<?php echo function_exists( 'bootg_render_recaptcha_field' ) ? bootg_render_recaptcha_field() : ''; // phpcs:ignore ?>
				<p class="cc-small">Your answers are only used to prepare your result and to contact you about it. We never share them. There is no obligation.</p>
			</fieldset>
			<p class="cc-error" role="alert" hidden></p>
			<div class="cc-nav"><button type="button" class="cc-back">Back</button><button type="submit" class="btn cc-next">Next</button></div>
		</form>
		<div class="cc-result" hidden tabindex="-1">
			<div class="cc-dial"><b></b><small>out of 100</small></div><h2></h2><p class="cc-verdict"></p><ul class="cc-areas"></ul>
			<p>A Perth bookkeeper reviews your answers and emails you a plain English result, usually within one business day.</p>
			<a class="btn" <?php echo botg_book_attrs(); // phpcs:ignore ?>>Book a free consultation</a> <button type="button" class="cc-again">Start again</button>
		</div>
	</div>
</div></div></section>
