<?php
/**
 * Clarity Check. The questions come from the "Business Clarity Check" form in Weavit > Forms, so entries, emails and
 * settings stay where they are. content/clarity.json says which tray each question belongs to and how answers score.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function botg_clarity_form_id() {
	$form = post_type_exists( 'bootg_form' ) ? get_page_by_path( 'business-clarity-check', OBJECT, 'bootg_form' ) : null;
	return $form && 'publish' === $form->post_status ? (int) $form->ID : 0;
}

/** "3. How are your bank accounts..." => "how are your bank accounts" style key, so renumbering is safe. */
function botg_clarity_key( $label ) {
	return sanitize_title( preg_replace( '/^\s*\d+[.)]\s*/', '', $label ) );
}

function botg_clarity_question( $label ) {
	foreach ( botg_content( 'clarity' )['questions'] as $question ) {
		if ( botg_clarity_key( $question['question'] ) === botg_clarity_key( $label ) ) {
			return $question;
		}
	}
	return array( 'area' => 'setup', 'scores' => array() );
}
