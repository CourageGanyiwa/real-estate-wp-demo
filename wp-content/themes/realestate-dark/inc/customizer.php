<?php

function premium_estates_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'premium_estates_theme_options', array(
		'title'    => esc_html__( 'Theme Options', 'premium-estates' ),
		'priority' => 130,
	) );

	$wp_customize->add_setting( 'premium_estates_primary_color', array(
		'default'           => '#e8a838',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'refresh',
	) );

	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'premium_estates_primary_color', array(
		'label'    => esc_html__( 'Primary Color', 'premium-estates' ),
		'section'  => 'premium_estates_theme_options',
		'settings' => 'premium_estates_primary_color',
	) ) );

	$wp_customize->add_setting( 'premium_estates_header_cta_text', array(
		'default'           => esc_html__( 'Contact Us', 'premium-estates' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'premium_estates_header_cta_text', array(
		'label'    => esc_html__( 'Header CTA Text', 'premium-estates' ),
		'section'  => 'premium_estates_theme_options',
		'type'     => 'text',
	) );

	$wp_customize->add_setting( 'premium_estates_header_cta_url', array(
		'default'           => home_url( '/contact' ),
		'sanitize_callback' => 'esc_url_raw',
	) );

	$wp_customize->add_control( 'premium_estates_header_cta_url', array(
		'label'    => esc_html__( 'Header CTA URL', 'premium-estates' ),
		'section'  => 'premium_estates_theme_options',
		'type'     => 'url',
	) );

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial( 'premium_estates_header_cta_text', array(
			'selector'        => '.header-cta .btn',
			'render_callback' => function() {
				return get_theme_mod( 'premium_estates_header_cta_text', esc_html__( 'Contact Us', 'premium-estates' ) );
			},
		) );
	}
}
add_action( 'customize_register', 'premium_estates_customize_register' );
