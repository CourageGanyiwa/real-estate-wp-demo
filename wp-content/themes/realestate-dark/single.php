<?php get_header(); ?>

<div class="page-header">
	<div class="container">
		<?php
		the_title( '<h1 class="page-title">', '</h1>' );
		?>
		<div class="post-meta">
			<span class="posted-on"><?php echo get_the_date(); ?></span>
			<span class="byline"> <?php esc_html_e( 'by', 'premium-estates' ); ?> <?php the_author(); ?></span>
			<span class="cat-links"> <?php the_category( ', ' ); ?></span>
		</div>
	</div>
</div>

<div class="entry-content">
	<div class="container">
		<div class="content-area">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();

				wp_link_pages( array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'premium-estates' ),
					'after'  => '</div>',
				) );
			endwhile;
			?>

			<div class="post-navigation">
				<div class="nav-previous"><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
				<div class="nav-next"><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
			</div>

			<?php
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
			?>
		</div>
	</div>
</div>

<?php
get_footer();
