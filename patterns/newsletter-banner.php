<?php
/**
 * Title: Newsletter Signup Banner
 * Slug: sagely-chic/newsletter-banner
 * Categories: sagely-chic
 * Description: Centered newsletter signup section with Name, Email, and Subscribe button.
 *
 * @package Sagely_Chic
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"white","className":"sagely-newsletter","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sagely-newsletter has-white-background-color has-background">
	<!-- wp:group {"className":"sagely-newsletter__inner","layout":{"type":"constrained"}} -->
	<div class="wp-block-group sagely-newsletter__inner">
		<!-- wp:heading {"textAlign":"center","level":2,"textColor":"ink","fontSize":"x-large","className":"sagely-newsletter__title"} -->
		<h2 class="wp-block-heading has-text-align-center sagely-newsletter__title has-ink-color has-text-color has-x-large-font-size"><?php esc_html_e( "LET'S MAKE SENSE OF WHAT YOU'VE BEEN THROUGH.", 'sagely-chic' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","textColor":"ink","className":"sagely-newsletter__sub"} -->
		<p class="has-text-align-center sagely-newsletter__sub has-ink-color has-text-color"><?php esc_html_e( '✦ THOUGHTFUL INSIGHTS ON MANIPULATION, NARCISSISTIC RELATIONSHIPS AND THE JOURNEY BACK TO YOURSELF ✦', 'sagely-chic' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:html -->
		<form class="sagely-newsletter-form" action="#" method="post" novalidate>
			<input class="sagely-newsletter-form__input" type="text" name="name" placeholder="Name" aria-label="Name" />
			<input class="sagely-newsletter-form__input" type="email" name="email" placeholder="Email" aria-label="Email" required />
			<button class="sagely-newsletter-form__submit" type="submit">Get the Newsletter</button>
			<p class="sagely-newsletter-form__status" aria-live="polite"></p>
		</form>
		<!-- /wp:html -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
