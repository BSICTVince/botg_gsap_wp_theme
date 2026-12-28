<?php
/** One team member. */
$id    = $args['id'];
$name  = get_the_title( $id );
$photo = 'live/' . sanitize_title( strtok( $name, ' ' ) ) . '.jpg';
$certs = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $id, 'certifications', true ) ) ) );
$face  = has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, 'medium_large', array( 'class' => 'face' ) ) : ( is_file( BOTG_DIR . '/assets/images/' . $photo ) ? botg_img( $photo, 'face', $name ) : '<div></div>' );
?>
<article class="s-person reveal" id="<?php echo esc_attr( get_post_field( 'post_name', $id ) ); ?>"><?php echo $face; // phpcs:ignore ?>
	<div><h2><?php echo esc_html( $name ); ?></h2><p class="role"><?php echo esc_html( get_post_meta( $id, 'role', true ) ); ?></p>
	<div class="prose"><?php echo botg_tidy( apply_filters( 'the_content', get_post_field( 'post_content', $id ) ) ); // phpcs:ignore ?></div>
	<?php if ( $certs ) : ?><ul class="chips"><?php foreach ( $certs as $cert ) : ?><li><?php echo esc_html( $cert ); ?></li><?php endforeach; ?></ul><?php endif; ?></div>
</article>
