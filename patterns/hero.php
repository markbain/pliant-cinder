<?php
/**
 * Title: Hero
 * Slug: bd324-pliant-cinder/hero
 * Categories: bd324_pliant_cinder_section
 * Description: The front-page loud band: a mono line, the display heading, a lead, one button and a quiet chart drawing that draws itself once and rests.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band s-loud c-hero","backgroundColor":"loud","textColor":"on-loud","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-loud c-hero has-on-loud-color has-loud-background-color has-text-color has-background">
	<!-- wp:pattern {"slug":"bd324-pliant-cinder/hero-backdrop"} /-->

	<!-- wp:group {"align":"wide","className":"c-hero__inner c-wrap","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-hero__inner c-wrap">
		<!-- wp:group {"className":"c-hero__tag","layout":{"type":"default"}} -->
		<div class="wp-block-group c-hero__tag">
			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( 'Nº 00', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:site-tagline {"className":"c-label"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:heading {"level":1,"className":"c-hero__heading","fontSize":"display"} -->
		<h1 class="wp-block-heading c-hero__heading has-display-font-size"><?php esc_html_e( 'Notes worth keeping', 'pliant-cinder' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"c-hero__foot","layout":{"type":"default"}} -->
		<div class="wp-block-group c-hero__foot">
			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"className":"c-lead","fontSize":"lead"} -->
				<p class="c-lead has-lead-font-size"><?php esc_html_e( 'This is a journal of things worked out and written down. Start with the newest entry, or go back to the beginning.', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#latest' ) ); ?>"><?php esc_html_e( 'Read the latest', 'pliant-cinder' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
