<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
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
