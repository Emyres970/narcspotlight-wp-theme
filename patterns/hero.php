<?php
/**
 * Title: Hero Section (Split Editorial + Tilted Offset Photo)
 * Slug: sagely-chic/hero
 * Categories: sagely-chic
 * Description: Full-width burgundy hero with headline, intro copy, hard-shadow CTA button, and tilted framed portrait.
 *
 * @package Sagely_Chic
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"army-green","textColor":"white","className":"sagely-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sagely-hero has-white-color has-army-green-background-color has-text-color has-background">
	<!-- wp:columns {"verticalAlignment":"center","className":"sagely-hero__columns"} -->
	<div class="wp-block-columns are-vertically-aligned-center sagely-hero__columns">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:heading {"level":1,"textColor":"white","fontSize":"hero","className":"sagely-hero__title"} -->
			<h1 class="wp-block-heading sagely-hero__title has-white-color has-text-color has-hero-font-size"><?php echo wp_kses_post( __( 'See the Patterns.<br>Trust Yourself Again.', 'sagely-chic' ) ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"white","fontSize":"medium","className":"sagely-hero__lead"} -->
			<p class="sagely-hero__lead has-white-color has-text-color has-medium-font-size"><?php esc_html_e( "Understand the patterns behind narcissistic relationships, recognise the tactics that keep you confused, and find your way back to trusting yourself. Through personal stories, practical guides and honest insights, Narc Spotlight helps you make sense of what you've experienced.", 'sagely-chic' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"backgroundColor":"taupe-gold","textColor":"ink","className":"is-style-sagely-hard-shadow"} -->
				<div class="wp-block-button is-style-sagely-hard-shadow"><a class="wp-block-button__link has-ink-color has-taupe-gold-background-color has-text-color has-background wp-element-button" href="/blog/"><?php esc_html_e( 'Explore Narc Spotlight', 'sagely-chic' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","className":"sagely-hero__frame-wrap"} -->
		<div class="wp-block-column is-vertically-aligned-center sagely-hero__frame-wrap">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sagely-hero__photo"} -->
			<figure class="wp-block-image size-full sagely-hero__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-narc-spotlight.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Reflective woman sitting beside a sunlit window', 'sagely-chic' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
