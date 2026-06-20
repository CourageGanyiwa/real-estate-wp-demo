<?php get_header(); ?>

<div class="search-header">
	<div class="container">
		<h1 class="page-title">
			<?php
			printf(
				esc_html__( 'Search Results for: %s', 'premium-estates' ),
				'<span>' . get_search_query() . '</span>'
			);
			?>
		</h1>
	</div>
</div>

<div class="page-content <?php echo ! have_posts() ? 'search-no-results' : ''; ?>">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article class="post-card">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="post-thumbnail">
								<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'premium-estates-featured' ); ?></a>
							</div>
						<?php endif; ?>
						<div class="post-content">
							<h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="post-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
							<a href="<?php the_permalink(); ?>" class="btn btn-outline"><?php esc_html_e( 'Read More', 'premium-estates' ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="no-results">
				<p><?php esc_html_e( 'No results found. Please try a different search term.', 'premium-estates' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
