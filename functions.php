<?php
/**
 * Sagely Chic theme setup, assets, block styles, and newsletter endpoint.
 *
 * @package Sagely_Chic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAGELY_CHIC_VERSION', '1.0.5' );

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
 * Clears cached block patterns and any stale database override of the front-page
 * template once per theme version update so code updates take effect immediately on upload.
 */
function sagely_chic_sync_theme_templates() {
	$synced_version = (string) get_option( 'sagely_chic_synced_version', '' );
	if ( $synced_version === SAGELY_CHIC_VERSION ) {
		return;
	}

	$theme = wp_get_theme();
	if ( $theme && method_exists( $theme, 'delete_pattern_cache' ) ) {
		$theme->delete_pattern_cache();
	}

	$stale_templates = get_posts(
		array(
			'post_type'      => array( 'wp_template', 'wp_template_part' ),
			'post_name__in'  => array( 'front-page', 'footer' ),
			'post_status'    => array( 'publish', 'draft', 'auto-draft', 'private' ),
			'posts_per_page' => -1,
			'tax_query'      => array(
				array(
					'taxonomy' => 'wp_theme',
					'field'    => 'slug',
					'terms'    => array_values( array_unique( array( get_stylesheet(), get_template(), 'sagely-chic' ) ) ),
				),
			),
		)
	);

	if ( ! empty( $stale_templates ) ) {
		foreach ( $stale_templates as $template_post ) {
			wp_delete_post( $template_post->ID, true );
		}
	}

	update_option( 'sagely_chic_synced_version', SAGELY_CHIC_VERSION, true );
}
add_action( 'init', 'sagely_chic_sync_theme_templates', 5 );

/**
 * Prevents sticky posts from pinning to the top of non-featured Query Loops
 * and enforces runtime category slugs for homepage category feed sections.
 *
 * @param array    $query Array containing parameters for WP_Query.
 * @param WP_Block $block Block instance.
 * @return array
 */
function sagely_chic_sort_latest_posts_by_date( $query, $block ) {
	$query_id     = isset( $block->context['queryId'] ) ? (int) $block->context['queryId'] : 0;
	$category_map = array(
		22 => 'healing-and-recovery',
		23 => 'narc-tactic-exposed',
		24 => 'surviving-the-toxic-cycle',
	);

	if ( isset( $category_map[ $query_id ] ) ) {
		$cat_slug = $category_map[ $query_id ];
		$cat_obj  = get_category_by_slug( $cat_slug );
		if ( $cat_obj && ! is_wp_error( $cat_obj ) ) {
			$query['cat'] = (int) $cat_obj->term_id;
			unset( $query['tax_query'], $query['category_name'] );
		} else {
			$query['category_name'] = $cat_slug;
			unset( $query['tax_query'] );
		}
	}

	$sticky_mode = '';
	if ( isset( $block->context['query']['sticky'] ) ) {
		$sticky_mode = (string) $block->context['query']['sticky'];
	}

	if ( $sticky_mode !== 'only' ) {
		$query['ignore_sticky_posts'] = true;
		$query['orderby']             = 'date';
		$query['order']               = 'DESC';
	}

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'sagely_chic_sort_latest_posts_by_date', 10, 2 );

/**
 * Registers Kit newsletter settings under Settings -> Newsletter (Kit) in WP Admin.
 */
function sagely_chic_register_newsletter_settings() {
	register_setting(
		'sagely_chic_newsletter_group',
		'sagely_chic_kit_form_id',
		array(
			'type'              => 'string',
			'sanitize_callback' => function ( $value ) {
				$clean = preg_replace( '/\D+/', '', (string) $value );
				return $clean !== '' ? $clean : '10324891';
			},
			'default'           => '10324891',
		)
	);

	register_setting(
		'sagely_chic_newsletter_group',
		'sagely_chic_kit_api_key',
		array(
			'type'              => 'string',
			'sanitize_callback' => function ( $value ) {
				return trim( sanitize_text_field( (string) $value ) );
			},
			'default'           => '',
		)
	);

	add_settings_section(
		'sagely_chic_kit_section',
		__( 'Kit (ConvertKit) Connection', 'sagely-chic' ),
		function () {
			echo '<p>' . esc_html__( 'Connect your custom newsletter form to Kit. In your Kit dashboard, open your Form settings and turn on Incentive / Confirmation Email so new subscribers receive a confirmation link without leaving your blog.', 'sagely-chic' ) . '</p>';
		},
		'sagely-chic-newsletter'
	);

	add_settings_field(
		'sagely_chic_kit_form_id',
		__( 'Kit Form ID', 'sagely-chic' ),
		function () {
			$form_id = get_option( 'sagely_chic_kit_form_id', '10324891' );
			echo '<input type="text" id="sagely_chic_kit_form_id" name="sagely_chic_kit_form_id" value="' . esc_attr( $form_id ) . '" class="regular-text" />';
			echo '<p class="description">' . esc_html__( 'Numeric ID from your Kit form URL (default: 10324891).', 'sagely-chic' ) . '</p>';
		},
		'sagely-chic-newsletter',
		'sagely_chic_kit_section'
	);

	add_settings_field(
		'sagely_chic_kit_api_key',
		__( 'Kit API Key', 'sagely-chic' ),
		function () {
			$api_key     = get_option( 'sagely_chic_kit_api_key', '' );
			$has_key     = trim( (string) $api_key ) !== '';
			echo '<input type="password" id="sagely_chic_kit_api_key" name="sagely_chic_kit_api_key" value="' . esc_attr( $api_key ) . '" class="regular-text" autocomplete="new-password" />';
			echo '<p class="description">' . esc_html__( 'Found in Kit under Settings -> Developer. Stored securely in your WordPress database (never committed to GitHub).', 'sagely-chic' );
			if ( $has_key ) {
				echo ' <strong>' . esc_html__( 'Status: API key saved.', 'sagely-chic' ) . '</strong>';
			}
			echo '</p>';
		},
		'sagely-chic-newsletter',
		'sagely_chic_kit_section'
	);
}
add_action( 'admin_init', 'sagely_chic_register_newsletter_settings' );

/**
 * Adds the Newsletter (Kit) options page under WordPress Settings.
 */
function sagely_chic_add_newsletter_admin_menu() {
	add_options_page(
		__( 'Newsletter (Kit)', 'sagely-chic' ),
		__( 'Newsletter (Kit)', 'sagely-chic' ),
		'manage_options',
		'sagely-chic-newsletter',
		'sagely_chic_render_newsletter_settings_page'
	);
}
add_action( 'admin_menu', 'sagely_chic_add_newsletter_admin_menu' );

/**
 * Renders the Settings -> Newsletter (Kit) page.
 */
function sagely_chic_render_newsletter_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Narc Spotlight — Newsletter (Kit)', 'sagely-chic' ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'sagely_chic_newsletter_group' );
			do_settings_sections( 'sagely-chic-newsletter' );
			submit_button( __( 'Save Kit Settings', 'sagely-chic' ) );
			?>
		</form>
	</div>
	<?php
}

/**
 * Registers a REST endpoint for the custom newsletter signup form.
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
 * Submits a subscriber to Kit v4 (with automatic fallback to v3 if a legacy key is used).
 *
 * @param string $api_key Saved Kit API key.
 * @param string $form_id Saved Kit form ID.
 * @param string $email   Subscriber email address.
 * @param string $name    Subscriber first name.
 * @return true|WP_Error
 */
function sagely_chic_submit_to_kit( $api_key, $form_id, $email, $name ) {
	$v4_headers = array(
		'Content-Type'  => 'application/json',
		'Accept'        => 'application/json',
		'X-Kit-Api-Key' => $api_key,
	);

	// Step 1: Upsert subscriber via Kit v4 so first_name is stored on the contact.
	$subscriber_payload = array(
		'email_address' => $email,
	);
	if ( $name !== '' ) {
		$subscriber_payload['first_name'] = $name;
	}

	$sub_response = wp_remote_post(
		'https://api.kit.com/v4/subscribers',
		array(
			'headers' => $v4_headers,
			'body'    => wp_json_encode( $subscriber_payload ),
			'timeout' => 15,
		)
	);

	if ( is_wp_error( $sub_response ) ) {
		return $sub_response;
	}

	$sub_code = (int) wp_remote_retrieve_response_code( $sub_response );

	// If v4 rejects the key with 401/403, try Kit legacy v3 subscribe endpoint in case a v3 key was pasted.
	if ( in_array( $sub_code, array( 401, 403 ), true ) ) {
		$v3_response = wp_remote_post(
			'https://api.convertkit.com/v3/forms/' . rawurlencode( $form_id ) . '/subscribe',
			array(
				'headers' => array(
					'Content-Type' => 'application/json',
					'Accept'       => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'api_key'    => $api_key,
						'email'      => $email,
						'first_name' => $name,
					)
				),
				'timeout' => 15,
			)
		);

		if ( is_wp_error( $v3_response ) ) {
			return $v3_response;
		}

		$v3_code = (int) wp_remote_retrieve_response_code( $v3_response );
		if ( $v3_code >= 200 && $v3_code < 300 ) {
			return true;
		}

		return new WP_Error(
			'kit_auth_failed',
			__( 'Could not authenticate with Kit. Please double-check your API Key in Settings -> Newsletter (Kit).', 'sagely-chic' )
		);
	}

	if ( $sub_code < 200 || $sub_code >= 300 ) {
		return new WP_Error(
			'kit_subscriber_error',
			__( 'Unable to register your email right now. Please try again in a moment.', 'sagely-chic' )
		);
	}

	// Step 2: Add subscriber to the configured Kit Form (triggers form confirmation email if enabled).
	$form_response = wp_remote_post(
		'https://api.kit.com/v4/forms/' . rawurlencode( $form_id ) . '/subscribers',
		array(
			'headers' => $v4_headers,
			'body'    => wp_json_encode(
				array(
					'email_address' => $email,
					'referrer'      => home_url( '/' ),
				)
			),
			'timeout' => 15,
		)
	);

	if ( is_wp_error( $form_response ) ) {
		return $form_response;
	}

	$form_code = (int) wp_remote_retrieve_response_code( $form_response );
	if ( $form_code < 200 || $form_code >= 300 ) {
		return new WP_Error(
			'kit_form_error',
			__( 'Unable to add you to this newsletter form right now. Please try again.', 'sagely-chic' )
		);
	}

	return true;
}

/**
 * Handles newsletter form submissions and forwards them to Kit when configured.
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

	$form_id = preg_replace( '/\D+/', '', (string) get_option( 'sagely_chic_kit_form_id', '10324891' ) );
	if ( $form_id === '' ) {
		$form_id = '10324891';
	}

	$api_key = defined( 'SAGELY_CHIC_KIT_API_KEY' )
		? trim( (string) SAGELY_CHIC_KIT_API_KEY )
		: trim( (string) get_option( 'sagely_chic_kit_api_key', '' ) );

	if ( $api_key !== '' ) {
		$kit_result = sagely_chic_submit_to_kit( $api_key, $form_id, $email, $name );
		if ( is_wp_error( $kit_result ) ) {
			return new WP_REST_Response(
				array(
					'success' => false,
					'message' => $kit_result->get_error_message(),
				),
				502
			);
		}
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
	 * Fires when a visitor subscribes via the Narc Spotlight newsletter form.
	 *
	 * @param string $email Subscriber email.
	 * @param string $name  Subscriber name.
	 */
	do_action( 'sagely_chic_newsletter_subscribed', $email, $name );

	return new WP_REST_Response(
		array(
			'success' => true,
			'title'   => __( 'Thank you!', 'sagely-chic' ),
			'message' => __( 'You have successfully joined our subscriber list.', 'sagely-chic' ),
		),
		200
	);
}
