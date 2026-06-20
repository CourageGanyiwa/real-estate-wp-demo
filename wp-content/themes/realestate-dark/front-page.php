<?php get_header(); ?>

<section class="hero-section">
	<div class="hero-overlay"></div>
	<div class="container">
		<div class="hero-content">
			<h1 class="hero-title"><?php echo esc_html( get_theme_mod( 'premium_estates_hero_title', __( 'Find Your Dream Property', 'premium-estates' ) ) ); ?></h1>
			<p class="hero-subtitle"><?php echo esc_html( get_theme_mod( 'premium_estates_hero_subtitle', __( 'Discover the perfect home with our expert guidance and premium listings', 'premium-estates' ) ) ); ?></p>
			<div class="hero-search">
				<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input type="search" class="search-input" placeholder="<?php esc_attr_e( 'Search properties...', 'premium-estates' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
					<button type="submit" class="btn btn-primary search-submit"><?php esc_html_e( 'Search', 'premium-estates' ); ?></button>
				</form>
			</div>
		</div>
	</div>
</section>

<section class="features-section section">
	<div class="container">
		<div class="section-header">
			<span class="section-tag"><?php esc_html_e( 'Why Choose Us', 'premium-estates' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'We Provide the Best Service', 'premium-estates' ); ?></h2>
			<p class="section-desc"><?php esc_html_e( 'With years of experience in the real estate market, we offer unmatched expertise and personalized service.', 'premium-estates' ); ?></p>
		</div>
		<div class="features-grid">
			<div class="feature-card">
				<div class="feature-icon">
					<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/icon-home.svg' ); ?>" alt="<?php esc_attr_e( 'Wide Range of Properties', 'premium-estates' ); ?>">
				</div>
				<h3 class="feature-title"><?php esc_html_e( 'Wide Range of Properties', 'premium-estates' ); ?></h3>
				<p class="feature-desc"><?php esc_html_e( 'Browse through hundreds of listings across prime locations.', 'premium-estates' ); ?></p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">
					<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/icon-agent.svg' ); ?>" alt="<?php esc_attr_e( 'Expert Agents', 'premium-estates' ); ?>">
				</div>
				<h3 class="feature-title"><?php esc_html_e( 'Expert Agents', 'premium-estates' ); ?></h3>
				<p class="feature-desc"><?php esc_html_e( 'Our licensed agents provide professional guidance throughout.', 'premium-estates' ); ?></p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">
					<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/icon-support.svg' ); ?>" alt="<?php esc_attr_e( '24/7 Support', 'premium-estates' ); ?>">
				</div>
				<h3 class="feature-title"><?php esc_html_e( '24/7 Support', 'premium-estates' ); ?></h3>
				<p class="feature-desc"><?php esc_html_e( 'We are available around the clock to answer your questions.', 'premium-estates' ); ?></p>
			</div>
			<div class="feature-card">
				<div class="feature-icon">
					<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/icon-deal.svg' ); ?>" alt="<?php esc_attr_e( 'Best Deals', 'premium-estates' ); ?>">
				</div>
				<h3 class="feature-title"><?php esc_html_e( 'Best Deals', 'premium-estates' ); ?></h3>
				<p class="feature-desc"><?php esc_html_e( 'Get the most competitive prices and flexible payment options.', 'premium-estates' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="about-section section bg-dark">
	<div class="container">
		<div class="about-grid">
			<div class="about-image">
				<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/about.svg' ); ?>" alt="<?php esc_attr_e( 'About our agency', 'premium-estates' ); ?>">
			</div>
			<div class="about-content">
				<span class="section-tag"><?php esc_html_e( 'About Us', 'premium-estates' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Leading Real Estate Agency With 15+ Years of Experience', 'premium-estates' ); ?></h2>
				<p class="section-desc"><?php esc_html_e( 'We are a dedicated team of real estate professionals committed to helping you find the perfect property.', 'premium-estates' ); ?></p>
				<div class="stats-grid">
					<div class="stat-item">
						<span class="stat-number">500+</span>
						<span class="stat-label"><?php esc_html_e( 'Properties Sold', 'premium-estates' ); ?></span>
					</div>
					<div class="stat-item">
						<span class="stat-number">200+</span>
						<span class="stat-label"><?php esc_html_e( 'Happy Clients', 'premium-estates' ); ?></span>
					</div>
					<div class="stat-item">
						<span class="stat-number">50+</span>
						<span class="stat-label"><?php esc_html_e( 'Expert Agents', 'premium-estates' ); ?></span>
					</div>
					<div class="stat-item">
						<span class="stat-number">15+</span>
						<span class="stat-label"><?php esc_html_e( 'Years Experience', 'premium-estates' ); ?></span>
					</div>
				</div>
				<a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Learn More', 'premium-estates' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="properties-section section">
	<div class="container">
		<div class="section-header">
			<span class="section-tag"><?php esc_html_e( 'Featured Properties', 'premium-estates' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Explore Our Premium Listings', 'premium-estates' ); ?></h2>
		</div>
		<div class="properties-grid">
			<?php
			$properties_query = new WP_Query( array(
				'post_type'      => 'post',
				'posts_per_page' => 3,
				'cat'            => get_cat_ID( 'properties' ),
				'ignore_sticky_posts' => true,
			) );

			if ( $properties_query->have_posts() ) :
				while ( $properties_query->have_posts() ) :
					$properties_query->the_post();
					?>
					<article class="property-card">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="property-image">
								<?php the_post_thumbnail( 'premium-estates-property' ); ?>
							</div>
						<?php endif; ?>
						<div class="property-info">
							<h3 class="property-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="property-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 15 ); ?></p>
							<a href="<?php the_permalink(); ?>" class="btn btn-outline"><?php esc_html_e( 'View Details', 'premium-estates' ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				for ( $i = 1; $i <= 3; $i++ ) :
					?>
					<article class="property-card">
						<div class="property-image">
							<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/property-' . $i . '.svg' ); ?>" alt="<?php esc_attr_e( 'Property', 'premium-estates' ); ?>">
						</div>
						<div class="property-info">
							<h3 class="property-title"><?php esc_html_e( 'Modern Luxury Villa', 'premium-estates' ); ?></h3>
							<p class="property-excerpt"><?php esc_html_e( 'Beautiful modern villa with stunning views and premium amenities.', 'premium-estates' ); ?></p>
							<a href="#" class="btn btn-outline"><?php esc_html_e( 'View Details', 'premium-estates' ); ?></a>
						</div>
					</article>
					<?php
				endfor;
			endif;
			?>
		</div>
		<div class="section-footer">
			<a href="<?php echo esc_url( home_url( '/category/properties' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'View All Properties', 'premium-estates' ); ?></a>
		</div>
	</div>
</section>

<section class="services-section section bg-dark">
	<div class="container">
		<div class="section-header">
			<span class="section-tag"><?php esc_html_e( 'Our Services', 'premium-estates' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Comprehensive Real Estate Services', 'premium-estates' ); ?></h2>
		</div>
		<div class="services-grid">
			<div class="service-card">
				<h3 class="service-title"><?php esc_html_e( 'Property Sales', 'premium-estates' ); ?></h3>
				<p class="service-desc"><?php esc_html_e( 'Expert assistance in buying and selling residential and commercial properties.', 'premium-estates' ); ?></p>
			</div>
			<div class="service-card">
				<h3 class="service-title"><?php esc_html_e( 'Property Rentals', 'premium-estates' ); ?></h3>
				<p class="service-desc"><?php esc_html_e( 'Find the perfect rental property with flexible lease terms.', 'premium-estates' ); ?></p>
			</div>
			<div class="service-card">
				<h3 class="service-title"><?php esc_html_e( 'Property Management', 'premium-estates' ); ?></h3>
				<p class="service-desc"><?php esc_html_e( 'Full-service property management for landlords and investors.', 'premium-estates' ); ?></p>
			</div>
			<div class="service-card">
				<h3 class="service-title"><?php esc_html_e( 'Real Estate Consulting', 'premium-estates' ); ?></h3>
				<p class="service-desc"><?php esc_html_e( 'Professional consulting for real estate investments and development.', 'premium-estates' ); ?></p>
			</div>
			<div class="service-card">
				<h3 class="service-title"><?php esc_html_e( 'Home Valuation', 'premium-estates' ); ?></h3>
				<p class="service-desc"><?php esc_html_e( 'Accurate property valuations and market analysis reports.', 'premium-estates' ); ?></p>
			</div>
			<div class="service-card">
				<h3 class="service-title"><?php esc_html_e( 'Legal Assistance', 'premium-estates' ); ?></h3>
				<p class="service-desc"><?php esc_html_e( 'Legal support for contracts, negotiations, and documentation.', 'premium-estates' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="team-section section">
	<div class="container">
		<div class="section-header">
			<span class="section-tag"><?php esc_html_e( 'Our Team', 'premium-estates' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Meet Our Expert Agents', 'premium-estates' ); ?></h2>
		</div>
		<div class="team-grid">
			<div class="team-card">
				<div class="team-image">
					<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/team-1.svg' ); ?>" alt="<?php esc_attr_e( 'John Doe', 'premium-estates' ); ?>">
				</div>
				<h3 class="team-name"><?php esc_html_e( 'John Doe', 'premium-estates' ); ?></h3>
				<span class="team-role"><?php esc_html_e( 'Senior Agent', 'premium-estates' ); ?></span>
				<div class="team-social">
					<a href="#" aria-label="Facebook">FB</a>
					<a href="#" aria-label="Twitter">TW</a>
					<a href="#" aria-label="LinkedIn">LN</a>
				</div>
			</div>
			<div class="team-card">
				<div class="team-image">
					<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/team-2.svg' ); ?>" alt="<?php esc_attr_e( 'Jane Smith', 'premium-estates' ); ?>">
				</div>
				<h3 class="team-name"><?php esc_html_e( 'Jane Smith', 'premium-estates' ); ?></h3>
				<span class="team-role"><?php esc_html_e( 'Property Consultant', 'premium-estates' ); ?></span>
				<div class="team-social">
					<a href="#" aria-label="Facebook">FB</a>
					<a href="#" aria-label="Twitter">TW</a>
					<a href="#" aria-label="LinkedIn">LN</a>
				</div>
			</div>
			<div class="team-card">
				<div class="team-image">
					<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/team-3.svg' ); ?>" alt="<?php esc_attr_e( 'Mike Johnson', 'premium-estates' ); ?>">
				</div>
				<h3 class="team-name"><?php esc_html_e( 'Mike Johnson', 'premium-estates' ); ?></h3>
				<span class="team-role"><?php esc_html_e( 'Marketing Manager', 'premium-estates' ); ?></span>
				<div class="team-social">
					<a href="#" aria-label="Facebook">FB</a>
					<a href="#" aria-label="Twitter">TW</a>
					<a href="#" aria-label="LinkedIn">LN</a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="testimonials-section section bg-dark">
	<div class="container">
		<div class="section-header">
			<span class="section-tag"><?php esc_html_e( 'Testimonials', 'premium-estates' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'What Our Clients Say', 'premium-estates' ); ?></h2>
		</div>
		<div class="testimonials-grid">
			<div class="testimonial-card">
				<div class="testimonial-stars">★★★★★</div>
				<p class="testimonial-text"><?php esc_html_e( '"Excellent service! They helped me find my dream home within a week. Highly recommended!"', 'premium-estates' ); ?></p>
				<div class="testimonial-author">
					<div class="author-avatar">
						<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/testimonial-1.svg' ); ?>" alt="<?php esc_attr_e( 'Sarah W.', 'premium-estates' ); ?>">
					</div>
					<div>
						<span class="author-name"><?php esc_html_e( 'Sarah W.', 'premium-estates' ); ?></span>
						<span class="author-location"><?php esc_html_e( 'Home Buyer', 'premium-estates' ); ?></span>
					</div>
				</div>
			</div>
			<div class="testimonial-card">
				<div class="testimonial-stars">★★★★★</div>
				<p class="testimonial-text"><?php esc_html_e( '"Professional team with deep market knowledge. Made selling my property stress-free."', 'premium-estates' ); ?></p>
				<div class="testimonial-author">
					<div class="author-avatar">
						<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/testimonial-2.svg' ); ?>" alt="<?php esc_attr_e( 'Robert K.', 'premium-estates' ); ?>">
					</div>
					<div>
						<span class="author-name"><?php esc_html_e( 'Robert K.', 'premium-estates' ); ?></span>
						<span class="author-location"><?php esc_html_e( 'Property Seller', 'premium-estates' ); ?></span>
					</div>
				</div>
			</div>
			<div class="testimonial-card">
				<div class="testimonial-stars">★★★★★</div>
				<p class="testimonial-text"><?php esc_html_e( '"The best real estate agency in town. Their attention to detail is unmatched."', 'premium-estates' ); ?></p>
				<div class="testimonial-author">
					<div class="author-avatar">
						<img src="<?php echo esc_url( PREMIUM_ESTATES_URI . '/assets/img/testimonial-3.svg' ); ?>" alt="<?php esc_attr_e( 'Emily L.', 'premium-estates' ); ?>">
					</div>
					<div>
						<span class="author-name"><?php esc_html_e( 'Emily L.', 'premium-estates' ); ?></span>
						<span class="author-location"><?php esc_html_e( 'Investor', 'premium-estates' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="cta-section section">
	<div class="container">
		<div class="cta-content">
			<h2 class="cta-title"><?php esc_html_e( 'Ready to Find Your Perfect Property?', 'premium-estates' ); ?></h2>
			<p class="cta-desc"><?php esc_html_e( 'Contact us today and let our expert agents guide you through the process.', 'premium-estates' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary btn-large"><?php esc_html_e( 'Get in Touch', 'premium-estates' ); ?></a>
		</div>
	</div>
</section>

<section class="contact-section section">
	<div class="container">
		<div class="contact-grid">
			<div class="contact-info-panel">
				<h2 class="section-title"><?php esc_html_e( 'Get In Touch', 'premium-estates' ); ?></h2>
				<p><?php esc_html_e( 'Have questions? We\'d love to hear from you. Send us a message and we\'ll respond promptly.', 'premium-estates' ); ?></p>
				<ul class="contact-details">
					<li><span class="contact-icon">&#9742;</span> +1 (555) 123-4567</li>
					<li><span class="contact-icon">&#9993;</span> info@premiumestates.com</li>
					<li><span class="contact-icon">&#9906;</span> 123 Main Street, New York, NY 10001</li>
				</ul>
			</div>
			<div class="contact-form-panel">
				<form class="contact-form">
					<div class="form-group">
						<input type="text" name="name" placeholder="<?php esc_attr_e( 'Your Name', 'premium-estates' ); ?>" required>
					</div>
					<div class="form-group">
						<input type="email" name="email" placeholder="<?php esc_attr_e( 'Your Email', 'premium-estates' ); ?>" required>
					</div>
					<div class="form-group">
						<input type="text" name="subject" placeholder="<?php esc_attr_e( 'Subject', 'premium-estates' ); ?>">
					</div>
					<div class="form-group">
						<textarea name="message" placeholder="<?php esc_attr_e( 'Your Message', 'premium-estates' ); ?>" rows="5" required></textarea>
					</div>
					<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Send Message', 'premium-estates' ); ?></button>
				</form>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
