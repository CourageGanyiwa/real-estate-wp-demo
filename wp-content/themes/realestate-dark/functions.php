<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PREMIUM_ESTATES_VERSION', '1.0.0' );
define( 'PREMIUM_ESTATES_DIR', get_template_directory() );
define( 'PREMIUM_ESTATES_URI', get_template_directory_uri() );

if ( ! function_exists( 'premium_estates_setup' ) ) {

	function premium_estates_setup() {
		load_theme_textdomain( 'premium-estates', PREMIUM_ESTATES_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'customize-selective-refresh-widgets' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );

		add_theme_support( 'custom-logo', array(
			'height'      => 60,
			'width'       => 180,
			'flex-width'  => true,
			'flex-height' => true,
		) );

		register_nav_menus( array(
			'primary' => esc_html__( 'Primary Menu', 'premium-estates' ),
			'footer'  => esc_html__( 'Footer Menu', 'premium-estates' ),
		) );

		add_image_size( 'premium-estates-featured', 800, 500, true );
		add_image_size( 'premium-estates-team', 400, 500, true );
		add_image_size( 'premium-estates-property', 600, 400, true );
	}
}
add_action( 'after_setup_theme', 'premium_estates_setup' );

function premium_estates_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'premium_estates_content_width', 1200 );
}
add_action( 'after_setup_theme', 'premium_estates_content_width', 0 );

function premium_estates_scripts() {
	wp_enqueue_style( 'premium-estates-main', PREMIUM_ESTATES_URI . '/assets/css/style.css', array(), PREMIUM_ESTATES_VERSION );

	wp_enqueue_script( 'premium-estates-navigation', PREMIUM_ESTATES_URI . '/assets/js/navigation.js', array(), PREMIUM_ESTATES_VERSION, true );
	wp_enqueue_script( 'premium-estates-script', PREMIUM_ESTATES_URI . '/assets/js/script.js', array( 'jquery' ), PREMIUM_ESTATES_VERSION, true );

	wp_localize_script( 'premium-estates-script', 'premiumEstates', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'premium_estates_scripts' );

function premium_estates_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'premium-estates' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'premium-estates' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Widgets', 'premium-estates' ),
		'id'            => 'footer-widgets',
		'description'   => esc_html__( 'Add footer widgets here.', 'premium-estates' ),
		'before_widget' => '<div class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'premium_estates_widgets_init' );

function premium_estates_handle_contact_form() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'premium_estates_contact' ) ) {
		wp_send_json_error( 'Invalid nonce' );
	}

	$name    = sanitize_text_field( $_POST['name'] );
	$email   = sanitize_email( $_POST['email'] );
	$subject = sanitize_text_field( $_POST['subject'] );
	$message = sanitize_textarea_field( $_POST['message'] );

	if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
		wp_send_json_error( 'Please fill in all required fields.' );
	}

	$to      = get_option( 'admin_email' );
	$headers = array( 'Content-Type: text/html; charset=UTF-8', 'From: ' . $name . ' <' . $email . '>' );
	$body    = '<h2>New Contact Message</h2><p><strong>Name:</strong> ' . $name . '</p><p><strong>Email:</strong> ' . $email . '</p><p><strong>Subject:</strong> ' . $subject . '</p><p><strong>Message:</strong><br>' . nl2br( $message ) . '</p>';

	if ( wp_mail( $to, $subject ? $subject : 'New Contact Message', $body, $headers ) ) {
		wp_send_json_success( 'Thank you! Your message has been sent.' );
	} else {
		wp_send_json_error( 'Sorry, there was an error sending your message.' );
	}
}
add_action( 'wp_ajax_premium_estates_send_contact', 'premium_estates_handle_contact_form' );
add_action( 'wp_ajax_nopriv_premium_estates_send_contact', 'premium_estates_handle_contact_form' );

require_once PREMIUM_ESTATES_DIR . '/inc/customizer.php';
require_once PREMIUM_ESTATES_DIR . '/inc/template-functions.php';
