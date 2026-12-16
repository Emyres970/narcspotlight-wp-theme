<?php
/**
 * Title: Category Feed — Surviving The Toxic Cycle
 * Slug: sagely-chic/category-feed-trends
 * Categories: sagely-chic
 * Description: Cream header strip with Surviving The Toxic Cycle title and See All link above a 3-column bordered post grid.
 *
 * @package Sagely_Chic
 */

$sagely_cat       = get_category_by_slug( 'surviving-the-toxic-cycle' );
$sagely_query_arg = array(
	'perPage'  => 3,
	'pages'    => 0,
	'offset'   => 0,
	'postType' => 'post',
	'order'    => 'desc',
	'orderBy'  => 'date',
	'author'   => '',
	'search'   => '',
	'exclude'  => array(),
	'sticky'   => 'ignore',
	'inherit'  => false,
);
if ( $sagely_cat ) {
	$sagely_query_arg['taxQuery'] = array(
		'category' => array( (int) $sagely_cat->term_id ),
	);
}
$sagely_query_json = wp_json_encode(
	array(
		'queryId' => 24,
		'query'   => $sagely_query_arg,
	)
);
?>
<!-- wp:group {"align":"full","backgroundColor":"cream","className":"sagely-strip-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sagely-strip-header has-cream-background-color has-background">
	<!-- wp:group {"className":"sagely-strip-header__inner","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
	<div class="wp-block-group sagely-strip-header__inner">
		<!-- wp:heading {"level":2,"textColor":"ink","fontSize":"large","className":"sagely-strip-header__title"} -->
		<h2 class="wp-block-heading sagely-strip-header__title has-ink-color has-text-color has-large-font-size"><?php echo wp_kses_post( __( 'Surviving The<br>Toxic Cycle', 'sagely-chic' ) ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"sagely-see-all-btn"} -->
			<div class="wp-block-button sagely-see-all-btn"><a class="wp-block-button__link wp-element-button" href="/category/surviving-the-toxic-cycle/"><?php echo wp_kses_post( __( 'See<br>All', 'sagely-chic' ) ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"white","className":"sagely-feed-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sagely-feed-section has-white-background-color has-background">
	<!-- wp:group {"className":"sagely-feed-frame","layout":{"type":"constrained"}} -->
	<div class="wp-block-group sagely-feed-frame">
		<!-- wp:query <?php echo $sagely_query_json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
		<div class="wp-block-query">
			<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
				<!-- wp:group {"backgroundColor":"cream","className":"sagely-post-card","layout":{"type":"constrained"}} -->
				<div class="wp-block-group sagely-post-card has-cream-background-color has-background">
					<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10"} /-->
					<!-- wp:post-title {"isLink":true,"level":3,"textColor":"army-green","fontSize":"large"} /-->
					<!-- wp:post-date {"textColor":"muted","fontSize":"small"} /-->
				</div>
				<!-- /wp:group -->
			<!-- /wp:post-template -->

			<!-- wp:query-no-results -->
				<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
				<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Add posts to the Surviving The Toxic Cycle category to display them here.', 'sagely-chic' ); ?></p>
				<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
