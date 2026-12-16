<?php
/**
 * Title: Category Feed — Latest Posts
 * Slug: sagely-chic/category-feed-latest
 * Categories: sagely-chic
 * Description: Cream header strip with Latest Posts title and bordered See All link above a 3-column 6-post bordered grid.
 *
 * @package Sagely_Chic
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"cream","className":"sagely-strip-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sagely-strip-header has-cream-background-color has-background">
	<!-- wp:group {"className":"sagely-strip-header__inner","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
	<div class="wp-block-group sagely-strip-header__inner">
		<!-- wp:heading {"level":2,"textColor":"ink","fontSize":"large","className":"sagely-strip-header__title"} -->
		<h2 class="wp-block-heading sagely-strip-header__title has-ink-color has-text-color has-large-font-size"><?php echo wp_kses_post( __( 'Latest<br>Posts', 'sagely-chic' ) ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"sagely-see-all-btn"} -->
			<div class="wp-block-button sagely-see-all-btn"><a class="wp-block-button__link wp-element-button" href="/blog/"><?php echo wp_kses_post( __( 'See<br>All', 'sagely-chic' ) ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"white","className":"sagely-feed-section sagely-feed-section--latest","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sagely-feed-section sagely-feed-section--latest has-white-background-color has-background">
	<!-- wp:group {"className":"sagely-feed-frame sagely-feed-frame--latest","layout":{"type":"constrained"}} -->
	<div class="wp-block-group sagely-feed-frame sagely-feed-frame--latest">
		<!-- wp:query {"queryId":21,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false}} -->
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
				<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Publish blog posts in WordPress to populate Latest Posts.', 'sagely-chic' ); ?></p>
				<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
