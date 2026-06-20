<?php get_header(); ?>

<div class="archive-header">
	<div class="container">
		<?php
		the_archive_title( '<h1 class="archive-title">', '</h1>' );
		the_archive_description( '<div class="archive-description">', '</div>' );
		?>
	</div>
</div>

<div class="page-content">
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
							<div class="post-meta">
								<span><?php echo get_the_date(); ?></span>
								<span><?php the_category( ', ' ); ?></span>
							</div>
							<p class="post-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
							<a href="<?php the_permalink(); ?>" class="btn btn-outline"><?php esc_html_e( 'Read More', 'premium-estates' ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
