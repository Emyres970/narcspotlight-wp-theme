<?php
/**
 * Title: Category Showcase (Where Would You Like to Start?)
 * Slug: sagely-chic/category-showcase
 * Categories: sagely-chic
 * Description: Centered 3-card category grid with overlapping CTA buttons and category titles.
 *
 * @package Sagely_Chic
 */
?>
<!-- wp:group {"align":"full","anchor":"where-to-start","backgroundColor":"white","className":"sagely-categories","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sagely-categories has-white-background-color has-background" id="where-to-start">
	<!-- wp:heading {"textAlign":"center","level":2,"textColor":"ink","fontSize":"x-large","className":"sagely-categories__heading"} -->
	<h2 class="wp-block-heading has-text-align-center sagely-categories__heading has-ink-color has-text-color has-x-large-font-size"><?php esc_html_e( 'Where Would You Like to Start?', 'sagely-chic' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"className":"sagely-categories__grid"} -->
	<div class="wp-block-columns sagely-categories__grid">
		<!-- wp:column {"className":"sagely-cat-card"} -->
		<div class="wp-block-column sagely-cat-card">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sagely-cat-card__image"} -->
			<figure class="wp-block-image size-full sagely-cat-card__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cat-healing-recovery.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Healing & Recovery collection', 'sagely-chic' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"backgroundColor":"taupe-gold","textColor":"ink","className":"sagely-overlap-btn"} -->
				<div class="wp-block-button sagely-overlap-btn"><a class="wp-block-button__link has-ink-color has-taupe-gold-background-color has-text-color has-background wp-element-button" href="https://dev.narcspotlight.xyz/category/healing-and-recovery/"><?php esc_html_e( 'Show Me More', 'sagely-chic' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:heading {"textAlign":"center","level":3,"textColor":"ink","fontSize":"large","className":"sagely-cat-card__label"} -->
			<h3 class="wp-block-heading has-text-align-center sagely-cat-card__label has-ink-color has-text-color has-large-font-size"><?php esc_html_e( 'Healing & Recovery', 'sagely-chic' ); ?></h3>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"sagely-cat-card"} -->
		<div class="wp-block-column sagely-cat-card">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sagely-cat-card__image"} -->
			<figure class="wp-block-image size-full sagely-cat-card__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cat-narc-tactic-exposed.jpeg' ) ); ?>" alt="<?php esc_attr_e( 'Narc Tactic Exposed collection', 'sagely-chic' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"backgroundColor":"taupe-gold","textColor":"ink","className":"sagely-overlap-btn"} -->
				<div class="wp-block-button sagely-overlap-btn"><a class="wp-block-button__link has-ink-color has-taupe-gold-background-color has-text-color has-background wp-element-button" href="https://dev.narcspotlight.xyz/category/narc-tactic-exposed/"><?php esc_html_e( 'Show Me More', 'sagely-chic' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:heading {"textAlign":"center","level":3,"textColor":"ink","fontSize":"large","className":"sagely-cat-card__label"} -->
			<h3 class="wp-block-heading has-text-align-center sagely-cat-card__label has-ink-color has-text-color has-large-font-size"><?php esc_html_e( 'Narc Tactic Exposed', 'sagely-chic' ); ?></h3>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"sagely-cat-card"} -->
		<div class="wp-block-column sagely-cat-card">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sagely-cat-card__image"} -->
			<figure class="wp-block-image size-full sagely-cat-card__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cat-surviving-toxic-cycle.jpeg' ) ); ?>" alt="<?php esc_attr_e( 'Surviving The Toxic Cycle collection', 'sagely-chic' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"backgroundColor":"taupe-gold","textColor":"ink","className":"sagely-overlap-btn"} -->
				<div class="wp-block-button sagely-overlap-btn"><a class="wp-block-button__link has-ink-color has-taupe-gold-background-color has-text-color has-background wp-element-button" href="https://dev.narcspotlight.xyz/category/surviving-the-toxic-cycle/"><?php esc_html_e( 'Show Me More', 'sagely-chic' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:heading {"textAlign":"center","level":3,"textColor":"ink","fontSize":"large","className":"sagely-cat-card__label"} -->
			<h3 class="wp-block-heading has-text-align-center sagely-cat-card__label has-ink-color has-text-color has-large-font-size"><?php esc_html_e( 'Surviving The Toxic Cycle', 'sagely-chic' ); ?></h3>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
