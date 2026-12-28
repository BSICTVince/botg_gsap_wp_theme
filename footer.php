</main>
<footer class="s-footer">
	<div class="s-cols">
		<div>
			<img class="s-footlogo" src="<?php echo esc_url( BOTG_URI . '/assets/images/logo.png' ); ?>" alt="Bookkeeping On The Go" width="500" height="250" loading="lazy">
			<p><?php echo esc_html( botg_site( 'address' ) ); ?></p>
			<p><a href="tel:<?php echo esc_attr( botg_site( 'phone_link' ) ); ?>"><?php echo esc_html( botg_site( 'phone' ) ); ?></a><a href="mailto:<?php echo esc_attr( botg_site( 'email' ) ); ?>"><?php echo esc_html( botg_site( 'email' ) ); ?></a></p>
			<p><?php
			foreach ( array( 'facebook_url' => 'Facebook', 'instagram_url' => 'Instagram', 'linkedin_url' => 'LinkedIn', 'twitter_url' => 'X' ) as $key => $label ) {
				echo botg_site( $key ) ? '<a href="' . esc_url( botg_site( $key ) ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>' : '';
			}
			?></p>
		</div>
		<?php
		foreach ( array( 'footer' => 'Quick links', 'specialist' => 'Specialist areas', 'client-area' => 'Client area' ) as $location => $title ) {
			if ( botg_menu( $location ) ) {
				echo '<div><h4>' . esc_html( $title ) . '</h4>' . botg_menu_links( $location ) . '</div>'; // phpcs:ignore
			}
		}
		?>
	</div>
	<p class="s-legal"><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a> &middot; <a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>">Terms and Conditions</a> &middot; &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Bookkeeping On The Go</p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
