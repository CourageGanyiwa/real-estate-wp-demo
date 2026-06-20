<?php get_header(); ?>

<div class="error-404">
	<div class="container">
		<h1 class="page-title">404</h1>
		<p><?php esc_html_e( 'Oops! The page you are looking for could not be found.', 'premium-estates' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Back to Home', 'premium-estates' ); ?></a>
	</div>
</div>

<?php
get_footer();
