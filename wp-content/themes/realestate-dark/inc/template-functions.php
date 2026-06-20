<?php

function premium_estates_body_classes( $classes ) {
	if ( is_singular() ) {
		$classes[] = 'singular';
	}

	if ( is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'has-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'premium_estates_body_classes' );

function premium_estates_excerpt_length( $length ) {
	return 25;
}
add_filter( 'excerpt_length', 'premium_estates_excerpt_length' );

function premium_estates_excerpt_more( $more ) {
	return '...';
}
add_filter( 'excerpt_more', 'premium_estates_excerpt_more' );

function premium_estates_add_google_fonts() {
	?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
	<?php
}
add_action( 'wp_head', 'premium_estates_add_google_fonts', 5 );
