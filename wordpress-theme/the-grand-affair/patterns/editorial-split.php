<?php
/**
 * Block Pattern: Atelier Editorial Story Split.
 *
 * @package TheGrandAffair
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"width":"45%"} -->
		<div class="wp-block-column" style="flex-basis:45%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
			<figure class="wp-block-image size-large"><img src="<?php echo esc_url( TGA_THEME_URI . '/assets/images/atelier-design.jpg' ); ?>" alt="Atelier drafting studio table"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":"55%"} -->
		<div class="wp-block-column" style="flex-basis:55%">
			<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.22em","fontSize":"0.75rem"}},"textColor":"burgundy"} -->
			<p class="has-burgundy-color has-text-color" style="font-size:0.75rem;letter-spacing:0.22em;text-transform:uppercase">The Atelier</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"display"} -->
			<h2 class="wp-block-heading has-display-font-size">Architecture, florals, and <em>unhurried hospitality</em>.</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p>Every commission begins with light, proportion, and narrative. Replace this editorial copy directly inside Gutenberg to compose bespoke stories for any page.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">Explore Commission Process</a></div>
			<!-- /wp:button --></div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
