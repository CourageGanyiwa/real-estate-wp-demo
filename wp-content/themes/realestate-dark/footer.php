	</main>

	<footer id="colophon" class="site-footer">
		<div class="footer-widgets-area">
			<div class="container">
				<?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
					<?php dynamic_sidebar( 'footer-widgets' ); ?>
				<?php else : ?>
					<div class="footer-widget">
						<h4 class="footer-widget-title"><?php esc_html_e( 'About Us', 'premium-estates' ); ?></h4>
						<p><?php esc_html_e( 'Professional real estate agency dedicated to helping you find your dream property.', 'premium-estates' ); ?></p>
					</div>
					<div class="footer-widget">
						<h4 class="footer-widget-title"><?php esc_html_e( 'Quick Links', 'premium-estates' ); ?></h4>
						<ul>
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'premium-estates' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/properties' ) ); ?>"><?php esc_html_e( 'Properties', 'premium-estates' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'About', 'premium-estates' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact', 'premium-estates' ); ?></a></li>
						</ul>
					</div>
					<div class="footer-widget">
						<h4 class="footer-widget-title"><?php esc_html_e( 'Contact Info', 'premium-estates' ); ?></h4>
						<ul class="contact-info">
							<li><span class="icon">&#9742;</span> +1 (555) 123-4567</li>
							<li><span class="icon">&#9993;</span> info@premiumestates.com</li>
							<li><span class="icon">&#9906;</span> 123 Main Street, New York, NY</li>
						</ul>
					</div>
					<div class="footer-widget">
						<h4 class="footer-widget-title"><?php esc_html_e( 'Follow Us', 'premium-estates' ); ?></h4>
						<div class="social-links">
							<a href="#" class="social-link" aria-label="Facebook">FB</a>
							<a href="#" class="social-link" aria-label="Twitter">TW</a>
							<a href="#" class="social-link" aria-label="Instagram">IG</a>
							<a href="#" class="social-link" aria-label="LinkedIn">LN</a>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<div class="footer-bottom">
			<div class="container">
				<p class="copyright">&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'premium-estates' ); ?></p>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'menu_class'     => 'footer-menu',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				) );
				?>
			</div>
		</div>
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
