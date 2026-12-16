<?php
/**
 * Title: Featured Posts (Posts You Would LOVE!!!)
 * Slug: sagely-chic/featured-posts
 * Categories: sagely-chic
 * Description: Burgundy banner heading above a burgundy-bordered 4-column query grid of featured posts.
 *
 * @package Sagely_Chic
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"white","className":"sagely-loved-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sagely-loved-section has-white-background-color has-background">
	<!-- wp:group {"backgroundColor":"army-green","textColor":"white","className":"sagely-loved-banner","layout":{"type":"constrained"}} -->
	<div class="wp-block-group sagely-loved-banner has-white-color has-army-green-background-color has-text-color has-background">
		<!-- wp:heading {"textAlign":"center","level":2,"textColor":"white","fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-x-large-font-size"><?php esc_html_e( 'Posts You Would LOVE!!!', 'sagely-chic' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"sagely-loved-frame","layout":{"type":"constrained"}} -->
	<div class="wp-block-group sagely-loved-frame">
		<!-- wp:query {"queryId":20,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"only","inherit":false}} -->
		<div class="wp-block-query">
			<!-- wp:post-template {"layout":{"type":"grid","columnCount":4}} -->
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
				<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Mark posts as sticky or edit this Query Loop in the Site Editor to feature your top posts here.', 'sagely-chic' ); ?></p>
				<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
