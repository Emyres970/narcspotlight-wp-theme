<?php
/**
 * Sagely Chic theme setup, assets, block styles, and newsletter endpoint.
 *
 * @package Sagely_Chic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAGELY_CHIC_VERSION', '1.0.14' );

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
 * Registers the virtual /blog/ and /blog/page/{n}/ endpoints so /blog/ works
 * automatically out of the box even when Settings -> Reading stays on "Your latest posts".
 */
function sagely_chic_register_blog_route() {
	add_rewrite_rule( '^blog/page/([0-9]+)/?$', 'index.php?sagely_blog=1&paged=$matches[1]', 'top' );
	add_rewrite_rule( '^blog/?$', 'index.php?sagely_blog=1', 'top' );
}
add_action( 'init', 'sagely_chic_register_blog_route', 1 );

/**
 * Registers the sagely_blog query variable for the /blog/ archive route.
 *
 * @param string[] $vars Public query variables.
 * @return string[]
 */
function sagely_chic_register_blog_query_var( $vars ) {
	$vars[] = 'sagely_blog';
	return $vars;
}
add_filter( 'query_vars', 'sagely_chic_register_blog_query_var' );

/**
 * Flushes rewrite rules when activating the theme so /blog/ resolves immediately.
 */
function sagely_chic_flush_blog_rewrites_on_switch() {
	sagely_chic_register_blog_route();
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'sagely_chic_flush_blog_rewrites_on_switch' );

/**
 * Clears cached block patterns and any stale database override of theme templates
 * once per theme version update, and flushes rewrite rules for /blog/.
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
			'post_name__in'  => array( 'front-page', 'footer', 'single', 'page', 'search', 'archive', 'author', '404', 'index', 'home' ),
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

	flush_rewrite_rules( false );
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
 * Prevents sticky posts from pinning above recent posts on search, archive, and blog pages.
 *
 * @param WP_Query $query Main WordPress query.
 */
function sagely_chic_normalize_search_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( (int) $query->get( 'sagely_blog' ) === 1 ) {
		$query->set( 'post_type', 'post' );
		$query->set( 'post_status', 'publish' );
		$query->set( 'posts_per_page', 20 );
		$query->set( 'ignore_sticky_posts', true );
		$query->is_home     = true;
		$query->is_archive  = false;
		$query->is_page     = false;
		$query->is_singular = false;
		$query->is_404      = false;
		return;
	}

	if ( $query->is_search() || $query->is_archive() || $query->is_home() ) {
		$query->set( 'ignore_sticky_posts', true );
	}

	if ( $query->is_home() ) {
		$query->set( 'posts_per_page', 20 );
	}
}
add_action( 'pre_get_posts', 'sagely_chic_normalize_search_query' );

/**
 * Ensures /blog/ resolves to home.html / index.html rather than front-page.html
 * when Settings -> Reading is left at "Your latest posts".
 *
 * @param string[] $templates Candidate template hierarchy.
 * @return string[]
 */
function sagely_chic_blog_route_template_hierarchy( $templates ) {
	if ( (int) get_query_var( 'sagely_blog' ) === 1 ) {
		return array( 'home.html', 'home.php', 'index.html', 'index.php' );
	}

	return $templates;
}
add_filter( 'frontpage_template_hierarchy', 'sagely_chic_blog_route_template_hierarchy' );

/**
 * Prevents WordPress canonical redirects from sending /blog/ back to /.
 *
 * @param string|false $redirect_url Canonical redirect target.
 * @return string|false
 */
function sagely_chic_blog_prevent_canonical_redirect( $redirect_url ) {
	if ( (int) get_query_var( 'sagely_blog' ) === 1 ) {
		return false;
	}

	return $redirect_url;
}
add_filter( 'redirect_canonical', 'sagely_chic_blog_prevent_canonical_redirect' );

/**
 * Sets the browser document title on the /blog/ route to "Blogs".
 *
 * @param array $parts Document title parts.
 * @return array
 */
function sagely_chic_blog_document_title_parts( $parts ) {
	if ( (int) get_query_var( 'sagely_blog' ) === 1 ) {
		$parts['title'] = __( 'Blogs', 'sagely-chic' );
	}

	return $parts;
}
add_filter( 'document_title_parts', 'sagely_chic_blog_document_title_parts' );

/**
 * Removes the default "Category:", "Tag:", etc. prefix from archive headings so
 * category pages display just the clean category name (e.g. "Surviving the Toxic Cycle").
 *
 * @param string $prefix Default archive title prefix.
 * @return string
 */
function sagely_chic_strip_archive_title_prefix( $prefix ) {
	if ( is_category() || is_tag() || is_tax() ) {
		return '';
	}

	return $prefix;
}
add_filter( 'get_the_archive_title_prefix', 'sagely_chic_strip_archive_title_prefix' );

/**
 * Normalizes the core/query-title output on search pages to "Search Results for: <term>".
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block data.
 * @return string
 */
function sagely_chic_format_search_query_title( $block_content, $block ) {
	if ( ! is_search() || empty( $block['attrs']['type'] ) || $block['attrs']['type'] !== 'search' ) {
		return $block_content;
	}

	$search_query = trim( get_search_query() );
	$heading_text = $search_query !== ''
		? sprintf( __( 'Search Results for: %s', 'sagely-chic' ), $search_query )
		: __( 'Search Results', 'sagely-chic' );

	if ( preg_match( '/^(<h[1-6]\b[^>]*>)(.*?)(<\/h[1-6]>)$/is', trim( $block_content ), $matches ) ) {
		return $matches[1] . esc_html( $heading_text ) . $matches[3];
	}

	return '<h1 class="wp-block-query-title sagely-search-title has-ink-color has-text-color">' . esc_html( $heading_text ) . '</h1>';
}
add_filter( 'render_block_core/query-title', 'sagely_chic_format_search_query_title', 10, 2 );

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

/**
 * Removes a duplicate leading image block inside single-post content when it matches
 * the post's Featured Image so posts do not display the same hero photo twice.
 *
 * @param string $content Rendered post content.
 * @return string
 */
function sagely_chic_dedupe_single_featured_image( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! has_post_thumbnail() ) {
		return $content;
	}

	$thumb_id = (int) get_post_thumbnail_id();
	if ( $thumb_id <= 0 ) {
		return $content;
	}

	$trimmed = ltrim( $content );
	if ( ! preg_match( '/^(<figure\b[^>]*>.*?<\/figure>|<p\b[^>]*>\s*<img\b[^>]*>\s*<\/p>)/is', $trimmed, $match ) ) {
		return $content;
	}

	$leading_block = $match[1];
	$is_duplicate  = strpos( $leading_block, 'wp-image-' . $thumb_id ) !== false;

	if ( ! $is_duplicate ) {
		$thumb_url = wp_get_attachment_image_url( $thumb_id, 'full' );
		if ( $thumb_url && preg_match( '/src=["\']([^"\']+)["\']/i', $leading_block, $src_match ) ) {
			$thumb_base = preg_replace( '/(-\d+x\d+|-scaled)?\.[a-z0-9]+$/i', '', basename( wp_parse_url( $thumb_url, PHP_URL_PATH ) ) );
			$lead_base  = preg_replace( '/(-\d+x\d+|-scaled)?\.[a-z0-9]+$/i', '', basename( wp_parse_url( $src_match[1], PHP_URL_PATH ) ) );
			if ( $thumb_base !== '' && $thumb_base === $lead_base ) {
				$is_duplicate = true;
			}
		}
	}

	if ( ! $is_duplicate ) {
		return $content;
	}

	return ltrim( substr( $trimmed, strlen( $leading_block ) ) );
}
add_filter( 'the_content', 'sagely_chic_dedupe_single_featured_image', 20 );

/**
 * Renders the single-post breadcrumb navigation: Home » Category » Post Title.
 *
 * @return string
 */
function sagely_chic_breadcrumbs_shortcode() {
	if ( ! is_singular() ) {
		return '';
	}

	$post_id    = get_the_ID();
	$categories = get_the_category( $post_id );
	$primary    = null;

	if ( ! empty( $categories ) ) {
		foreach ( $categories as $cat ) {
			if ( $cat->slug !== 'uncategorized' ) {
				$primary = $cat;
				break;
			}
		}
		if ( ! $primary ) {
			$primary = $categories[0];
		}
	}

	$parts   = array();
	$parts[] = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'sagely-chic' ) . '</a>';

	if ( $primary ) {
		$parts[] = '<span class="sagely-breadcrumbs__sep" aria-hidden="true">&raquo;</span>';
		$parts[] = '<a href="' . esc_url( get_category_link( $primary->term_id ) ) . '">' . esc_html( $primary->name ) . '</a>';
	}

	$parts[] = '<span class="sagely-breadcrumbs__sep" aria-hidden="true">&raquo;</span>';
	$parts[] = '<span class="sagely-breadcrumbs__current">' . esc_html( get_the_title( $post_id ) ) . '</span>';

	return '<nav class="sagely-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'sagely-chic' ) . '">' . implode( ' ', $parts ) . '</nav>';
}
add_shortcode( 'sagely_breadcrumbs', 'sagely_chic_breadcrumbs_shortcode' );

/**
 * Renders the single-post publication date and author line ("Date by Sandra Iliya").
 *
 * @return string
 */
function sagely_chic_post_meta_shortcode() {
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return '';
	}
	$author_id    = (int) get_post_field( 'post_author', $post_id );
	$display_name = trim( (string) get_the_author_meta( 'display_name', $author_id ) );
	if ( $display_name === '' || strcasecmp( $display_name, 'Sandra' ) === 0 ) {
		$display_name = 'Sandra Iliya';
	}

	$author_url = get_author_posts_url( $author_id );
	$date_iso   = get_the_date( 'c', $post_id );
	$date_text  = get_the_date( '', $post_id );

	return sprintf(
		'<div class="sagely-single-meta"><time datetime="%1$s">%2$s</time> <span class="sagely-single-meta__by">%3$s</span> <a class="sagely-single-meta__author" href="%4$s">%5$s</a></div>',
		esc_attr( $date_iso ),
		esc_html( $date_text ),
		esc_html__( 'by', 'sagely-chic' ),
		esc_url( $author_url ),
		esc_html( $display_name )
	);
}
add_shortcode( 'sagely_post_meta', 'sagely_chic_post_meta_shortcode' );

/**
 * Renders outlined square share buttons (Facebook, Pinterest, X) below the featured image.
 *
 * @return string
 */
function sagely_chic_share_buttons_shortcode() {
	if ( ! is_singular() ) {
		return '';
	}

	$post_id   = get_the_ID();
	$permalink = rawurlencode( get_permalink( $post_id ) );
	$title     = rawurlencode( get_the_title( $post_id ) );
	$media_url = get_the_post_thumbnail_url( $post_id, 'full' );
	$media     = $media_url ? rawurlencode( $media_url ) : '';

	$fb_url  = 'https://www.facebook.com/sharer/sharer.php?u=' . $permalink;
	$pin_url = 'https://pinterest.com/pin/create/button/?url=' . $permalink . ( $media ? '&media=' . $media : '' ) . '&description=' . $title;
	$x_url   = 'https://twitter.com/intent/tweet?url=' . $permalink . '&text=' . $title;

	ob_start();
	?>
	<div class="sagely-share-row" aria-label="<?php esc_attr_e( 'Share this article', 'sagely-chic' ); ?>">
		<a class="sagely-share-btn sagely-share-btn--facebook" href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'sagely-chic' ); ?>">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
		</a>
		<a class="sagely-share-btn sagely-share-btn--pinterest" href="<?php echo esc_url( $pin_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Pinterest', 'sagely-chic' ); ?>">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12c0 4.24 2.65 7.86 6.39 9.29-.09-.78-.17-1.98.04-2.83.18-.77 1.22-5.17 1.22-5.17s-.31-.62-.31-1.54c0-1.45.84-2.53 1.88-2.53.89 0 1.32.67 1.32 1.47 0 .9-.57 2.24-.87 3.48-.25 1.04.52 1.88 1.54 1.88 1.85 0 3.27-1.95 3.27-4.76 0-2.49-1.79-4.23-4.34-4.23-2.96 0-4.69 2.22-4.69 4.51 0 .89.34 1.85.77 2.37.08.1.1.19.07.3-.08.33-.26 1.04-.29 1.19-.05.19-.15.23-.35.14-1.31-.61-2.13-2.52-2.13-4.06 0-3.31 2.4-6.35 6.93-6.35 3.64 0 6.47 2.59 6.47 6.06 0 3.61-2.28 6.52-5.44 6.52-1.06 0-2.06-.55-2.4-1.2l-.65 2.49c-.24.91-.88 2.05-1.31 2.75.99.31 2.04.47 3.13.47 5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg>
		</a>
		<a class="sagely-share-btn sagely-share-btn--x" href="<?php echo esc_url( $x_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on X', 'sagely-chic' ); ?>">
			<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
		</a>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sagely_share_buttons', 'sagely_chic_share_buttons_shortcode' );

/**
 * Renders the single-post footer: categories, previous post, and next post links in Army Green.
 *
 * @return string
 */
function sagely_chic_post_footer_shortcode() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}

	$post_id    = get_the_ID();
	$categories = get_the_category( $post_id );
	$cat_links  = array();

	if ( ! empty( $categories ) ) {
		foreach ( $categories as $cat ) {
			$cat_links[] = '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
		}
	}

	$prev_post = get_previous_post();
	$next_post = get_next_post();

	if ( empty( $cat_links ) && ! $prev_post && ! $next_post ) {
		return '';
	}

	ob_start();
	?>
	<div class="sagely-post-footer-nav">
		<?php if ( ! empty( $cat_links ) ) : ?>
			<div class="sagely-post-footer-nav__row">
				<span class="sagely-post-footer-nav__icon" aria-hidden="true">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2h-8l-2-2z"/></svg>
				</span>
				<span class="sagely-post-footer-nav__links"><?php echo wp_kses_post( implode( ', ', $cat_links ) ); ?></span>
			</div>
		<?php endif; ?>

		<?php if ( $prev_post ) : ?>
			<div class="sagely-post-footer-nav__row">
				<span class="sagely-post-footer-nav__icon" aria-hidden="true">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
				</span>
				<a class="sagely-post-footer-nav__links" href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>"><?php echo esc_html( get_the_title( $prev_post->ID ) ); ?></a>
			</div>
		<?php endif; ?>

		<?php if ( $next_post ) : ?>
			<div class="sagely-post-footer-nav__row">
				<span class="sagely-post-footer-nav__icon" aria-hidden="true">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
				</span>
				<a class="sagely-post-footer-nav__links" href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>"><?php echo esc_html( get_the_title( $next_post->ID ) ); ?></a>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sagely_post_footer', 'sagely_chic_post_footer_shortcode' );

/**
 * Renders the framed Sandra Iliya author bio box at the end of single posts.
 *
 * @return string
 */
function sagely_chic_author_bio_shortcode() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}

	$avatar_url = get_theme_file_uri( 'assets/images/author-sandra-selfie.jpg' );
	$about_url  = home_url( '/about-us/' );

	ob_start();
	?>
	<aside class="sagely-single-author-box" aria-label="<?php esc_attr_e( 'About Sandra Iliya', 'sagely-chic' ); ?>">
		<figure class="sagely-single-author-box__photo">
			<img src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php esc_attr_e( 'Sandra Iliya', 'sagely-chic' ); ?>" />
		</figure>
		<p class="sagely-single-author-box__bio">
			<strong><?php esc_html_e( 'Sandra Iliya', 'sagely-chic' ); ?></strong>
			<?php esc_html_e( 'here, founder and Senior Editor of Narc Spotlight. After spending almost two years in a coercive relationship, I launched this site to help people recognise narcissistic behaviour, understand the patterns behind toxic relationships, and rebuild trust in themselves.', 'sagely-chic' ); ?>
			<a href="<?php echo esc_url( $about_url ); ?>"><?php esc_html_e( 'Learn More!', 'sagely-chic' ); ?></a>
		</p>
		<div class="sagely-single-author-box__socials">
			<a class="sagely-single-author-box__social-btn" href="https://pin.it/7z5WK98LG" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Pinterest', 'sagely-chic' ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12c0 4.24 2.65 7.86 6.39 9.29-.09-.78-.17-1.98.04-2.83.18-.77 1.22-5.17 1.22-5.17s-.31-.62-.31-1.54c0-1.45.84-2.53 1.88-2.53.89 0 1.32.67 1.32 1.47 0 .9-.57 2.24-.87 3.48-.25 1.04.52 1.88 1.54 1.88 1.85 0 3.27-1.95 3.27-4.76 0-2.49-1.79-4.23-4.34-4.23-2.96 0-4.69 2.22-4.69 4.51 0 .89.34 1.85.77 2.37.08.1.1.19.07.3-.08.33-.26 1.04-.29 1.19-.05.19-.15.23-.35.14-1.31-.61-2.13-2.52-2.13-4.06 0-3.31 2.4-6.35 6.93-6.35 3.64 0 6.47 2.59 6.47 6.06 0 3.61-2.28 6.52-5.44 6.52-1.06 0-2.06-.55-2.4-1.2l-.65 2.49c-.24.91-.88 2.05-1.31 2.75.99.31 2.04.47 3.13.47 5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg>
			</a>
			<a class="sagely-single-author-box__social-btn" href="mailto:contact@narcspotlight.xyz" aria-label="<?php esc_attr_e( 'Email Sandra', 'sagely-chic' ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
			</a>
		</div>
	</aside>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sagely_author_bio', 'sagely_chic_author_bio_shortcode' );

/**
 * Renders the cream related-posts strip below single posts using the current post's categories.
 *
 * @return string
 */
function sagely_chic_related_posts_shortcode() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}

	$post_id    = get_the_ID();
	$cat_ids    = wp_get_post_categories( $post_id );
	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 5,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	if ( ! empty( $cat_ids ) ) {
		$query_args['category__in'] = $cat_ids;
	}

	$related = new WP_Query( $query_args );
	if ( ! $related->have_posts() && ! empty( $cat_ids ) ) {
		unset( $query_args['category__in'] );
		$related = new WP_Query( $query_args );
	}

	if ( ! $related->have_posts() ) {
		return '';
	}

	ob_start();
	?>
	<section class="sagely-related-posts" aria-label="<?php esc_attr_e( 'Related Posts', 'sagely-chic' ); ?>">
		<div class="sagely-related-posts__inner">
			<ul class="sagely-related-posts__list">
				<?php
				while ( $related->have_posts() ) :
					$related->the_post();
					?>
					<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
				<?php endwhile; ?>
			</ul>
		</div>
	</section>
	<?php
	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'sagely_related_posts', 'sagely_chic_related_posts_shortcode' );

/**
 * Renders the folder icon and comma-separated category links for loop cards (e.g. search results).
 *
 * @return string
 */
function sagely_chic_post_categories_shortcode() {
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return '';
	}

	$categories = get_the_category( $post_id );
	if ( empty( $categories ) ) {
		return '';
	}

	$cat_links = array();
	foreach ( $categories as $cat ) {
		$cat_links[] = '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}

	ob_start();
	?>
	<div class="sagely-post-footer-nav__row sagely-search-card__cats">
		<span class="sagely-post-footer-nav__icon" aria-hidden="true">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M10 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2h-8l-2-2z"/></svg>
		</span>
		<span class="sagely-post-footer-nav__links"><?php echo wp_kses_post( implode( ', ', $cat_links ) ); ?></span>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sagely_post_categories', 'sagely_chic_post_categories_shortcode' );

/**
 * Renders the cream author archive hero header with circular avatar, author name,
 * contact email, and centered bio.
 *
 * @return string
 */
function sagely_chic_author_header_shortcode() {
	$author    = get_queried_object();
	$author_id = ( $author instanceof WP_User ) ? (int) $author->ID : (int) get_query_var( 'author' );

	$display_name = $author_id ? trim( (string) get_the_author_meta( 'display_name', $author_id ) ) : '';
	if ( $display_name === '' || strcasecmp( $display_name, 'Sandra' ) === 0 ) {
		$display_name = 'Sandra Iliya';
	}

	$contact_email = 'contact@narcspotlight.xyz';
	$avatar_url    = get_theme_file_uri( 'assets/images/author-sandra-selfie.jpg' );
	$default_bio   = __( 'Sandra Iliya here, founder and Senior Editor of Narc Spotlight. After spending almost two years in a coercive relationship, I launched this site to help people recognise narcissistic behaviour, understand the patterns behind toxic relationships, and rebuild trust in themselves.', 'sagely-chic' );
	$raw_bio       = $author_id ? trim( (string) get_the_author_meta( 'description', $author_id ) ) : '';
	$bio_text      = ( $raw_bio !== '' && stripos( $raw_bio, 'sagely' ) === false && stripos( $raw_bio, 'denise' ) === false )
		? $raw_bio
		: $default_bio;

	ob_start();
	?>
	<header class="sagely-author-archive-header">
		<div class="sagely-author-archive-header__inner">
			<figure class="sagely-author-archive-header__avatar">
				<img src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( $display_name ); ?>" />
			</figure>
			<h1 class="sagely-author-archive-header__name"><?php echo esc_html( $display_name ); ?></h1>
			<p class="sagely-author-archive-header__email">
				<a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>
			</p>
			<p class="sagely-author-archive-header__bio"><?php echo esc_html( $bio_text ); ?></p>
		</div>
	</header>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sagely_author_header', 'sagely_chic_author_header_shortcode' );
