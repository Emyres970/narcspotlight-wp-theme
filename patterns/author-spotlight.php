<?php
/**
 * Title: Author Spotlight (Meet Sandra Polaroid Stack)
 * Slug: sagely-chic/author-spotlight
 * Categories: sagely-chic
 * Description: Warm cream section with double-stacked Polaroid photos, handwritten signature, bio copy, and hard-shadow CTA button.
 *
 * @package Sagely_Chic
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"cream","className":"sagely-author-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sagely-author-section has-cream-background-color has-background">
	<!-- wp:columns {"verticalAlignment":"center","className":"sagely-author-columns"} -->
	<div class="wp-block-columns are-vertically-aligned-center sagely-author-columns">
		<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
			<!-- wp:group {"className":"sagely-polaroid-stack","layout":{"type":"constrained"}} -->
			<div class="wp-block-group sagely-polaroid-stack">
				<!-- wp:group {"className":"sagely-polaroid sagely-polaroid--top","layout":{"type":"constrained"}} -->
				<div class="wp-block-group sagely-polaroid sagely-polaroid--top">
					<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
					<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/author-sandra-selfie.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Sandra Iliya selfie portrait', 'sagely-chic' ); ?>"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"sagely-polaroid sagely-polaroid--bottom","layout":{"type":"constrained"}} -->
				<div class="wp-block-group sagely-polaroid sagely-polaroid--bottom">
					<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
					<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/author-sandra-portrait.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Sandra Iliya smiling portrait', 'sagely-chic' ); ?>"/></figure>
					<!-- /wp:image -->

					<!-- wp:paragraph {"className":"sagely-polaroid-signature"} -->
					<p class="sagely-polaroid-signature"><?php esc_html_e( 'Sandra Iliya', 'sagely-chic' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"58%","className":"sagely-author__bio"} -->
		<div class="wp-block-column is-vertically-aligned-center sagely-author__bio" style="flex-basis:58%">
			<!-- wp:paragraph {"textColor":"ink","fontSize":"medium","className":"sagely-author__eyebrow"} -->
			<p class="sagely-author__eyebrow has-ink-color has-text-color has-medium-font-size"><?php esc_html_e( 'MEET SANDRA', 'sagely-chic' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"textColor":"army-green","fontSize":"x-large","className":"sagely-author__greeting"} -->
			<h2 class="wp-block-heading sagely-author__greeting has-army-green-color has-text-color has-x-large-font-size"><?php esc_html_e( 'Well, hello!', 'sagely-chic' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"ink","fontSize":"medium"} -->
			<p class="has-ink-color has-text-color has-medium-font-size"><?php echo wp_kses_post( __( "I’m <strong>Sandra Iliya</strong>, and I spent almost two years in a coercive relationship that left me questioning things I had once been certain about.", 'sagely-chic' ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"ink","fontSize":"medium"} -->
			<p class="has-ink-color has-text-color has-medium-font-size"><?php esc_html_e( "When I finally left, I had a lot to make sense of. The confusing behaviour, the control, and all the little things I hadn't fully recognised while I was living through them.", 'sagely-chic' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"ink","fontSize":"medium"} -->
			<p class="has-ink-color has-text-color has-medium-font-size"><?php echo wp_kses_post( __( "That experience is part of why I started <strong>Narc Spotlight</strong>. It's where I write about narcissistic behaviour, the patterns behind toxic relationships, and what it takes to understand your experience and find your footing again.", 'sagely-chic' ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"ink","fontSize":"medium"} -->
			<p class="has-ink-color has-text-color has-medium-font-size"><?php esc_html_e( 'No judgement. No pretending these things are easy to figure out. Just honest stories, clear explanations, and a little more clarity along the way.', 'sagely-chic' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"ink","fontSize":"medium"} -->
			<p class="has-ink-color has-text-color has-medium-font-size"><strong><?php esc_html_e( "I'm so glad you're here.", 'sagely-chic' ); ?></strong></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"backgroundColor":"taupe-gold","textColor":"ink","className":"is-style-sagely-hard-shadow"} -->
				<div class="wp-block-button is-style-sagely-hard-shadow"><a class="wp-block-button__link has-ink-color has-taupe-gold-background-color has-text-color has-background wp-element-button" href="/about-us/"><?php esc_html_e( 'Learn More About Sandra', 'sagely-chic' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
