<form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input class="s-filter" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="Search the site" aria-label="Search the site">
	<button class="btn" type="submit">Search</button>
</form>
