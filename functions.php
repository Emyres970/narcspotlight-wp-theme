<?php
/**
 * Sagely Chic theme setup, assets, block styles, and newsletter endpoint.
 *
 * @package Sagely_Chic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAGELY_CHIC_VERSION', '1.0.2' );

/**
 * Returns a file-modification-based cache-busting version for theme assets.
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string
 */
function sagely_chic_asset_version( $relative_path ) {
	$file_path = get_theme_file_path( $relative_path );
	if ( file_exists( $file_path ) ) {
		return (string) filemtime( $file_path );
	}

	return SAGELY_CHIC_VERSION;
}

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function sagely_chic_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );

	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'sagely_chic_setup' );

/**
 * Builds the Google Fonts stylesheet URL for Montserrat and Caveat.
 *
 * @return string
 */
function sagely_chic_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap';
}

/**
 * Enqueues frontend styles and scripts.
 */
function sagely_chic_enqueue_assets() {
	wp_enqueue_style(
		'sagely-chic-fonts',
		sagely_chic_fonts_url(),
		array(),
		null
	);

	wp_enqueue_style(
		'sagely-chic-style',
		get_stylesheet_uri(),
		array( 'sagely-chic-fonts' ),
		sagely_chic_asset_version( 'style.css' )
	);

	wp_enqueue_script(
		'sagely-chic-header',
		get_theme_file_uri( 'assets/js/header.js' ),
		array(),
		sagely_chic_asset_version( 'assets/js/header.js' ),
		true
	);

	wp_localize_script(
		'sagely-chic-header',
		'sagelyChicHeader',
		array(
			'homeUrl' => esc_url( home_url( '/' ) ),
		)
	);

	wp_enqueue_script(
		'sagely-chic-newsletter',
		get_theme_file_uri( 'assets/js/newsletter.js' ),
		array(),
		sagely_chic_asset_version( 'assets/js/newsletter.js' ),
		true
	);

	wp_localize_script(
		'sagely-chic-newsletter',
		'sagelyChicNewsletter',
		array(
			'restUrl' => esc_url_raw( rest_url( 'sagely-chic/v1/subscribe' ) ),
			'nonce'   => wp_create_nonce( 'wp_rest' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sagely_chic_enqueue_assets', 20 );

/**
 * Enqueues Google Fonts inside the Site Editor / Block Editor iframe.
 */
function sagely_chic_enqueue_block_assets() {
	if ( is_admin() ) {
		wp_enqueue_style(
			'sagely-chic-editor-fonts',
			sagely_chic_fonts_url(),
			array(),
			null
		);
	}
}
add_action( 'enqueue_block_assets', 'sagely_chic_enqueue_block_assets' );

/**
 * Registers custom block pattern category and block style variations.
 */
function sagely_chic_register_patterns_and_styles() {
	register_block_pattern_category(
		'sagely-chic',
		array(
			'label' => __( 'Sagely Chic Sections', 'sagely-chic' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'sagely-hard-shadow',
			'label' => __( 'Hard Shadow', 'sagely-chic' ),
		)
	);
}
add_action( 'init', 'sagely_chic_register_patterns_and_styles' );

/**
 * Registers a lightweight REST endpoint for the prototype newsletter form.
 */
function sagely_chic_register_rest_routes() {
	register_rest_route(
		'sagely-chic/v1',
		'/subscribe',
		array(
			'methods'             => 'POST',
			'callback'            => 'sagely_chic_handle_subscribe',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'sagely_chic_register_rest_routes' );

/**
 * Handles newsletter form submissions in the prototype.
 *
 * @param WP_REST_Request $request Incoming REST request.
 * @return WP_REST_Response
 */
function sagely_chic_handle_subscribe( WP_REST_Request $request ) {
	$name  = sanitize_text_field( (string) $request->get_param( 'name' ) );
	$email = sanitize_email( (string) $request->get_param( 'email' ) );

	if ( empty( $email ) || ! is_email( $email ) ) {
		return new WP_REST_Response(
			array(
				'success' => false,
				'message' => __( 'Please enter a valid email address.', 'sagely-chic' ),
			),
			400
		);
	}

	$subscribers = get_option( 'sagely_chic_subscribers', array() );
	if ( ! is_array( $subscribers ) ) {
		$subscribers = array();
	}

	$subscribers[ $email ] = array(
		'name'       => $name,
		'email'      => $email,
		'subscribed' => gmdate( 'c' ),
	);

	update_option( 'sagely_chic_subscribers', $subscribers, false );

	/**
	 * Fires when a visitor subscribes via the Sagely Chic newsletter form.
	 *
	 * @param string $email Subscriber email.
	 * @param string $name  Subscriber name.
	 */
	do_action( 'sagely_chic_newsletter_subscribed', $email, $name );

	return new WP_REST_Response(
		array(
			'success' => true,
			'message' => __( 'Thank you for subscribing! Check your inbox soon.', 'sagely-chic' ),
		),
		200
	);
}
