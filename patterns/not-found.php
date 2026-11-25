<?php
/**
 * Title: Page not found
 * Slug: bd324-pliant-cinder/not-found
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: The 404: an ink band with a big 404, the message, a search form and a way home.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band s-ink c-notfound","backgroundColor":"ink","textColor":"stock-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-ink c-notfound has-stock-2-color has-ink-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","className":"c-wrap","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-wrap">
		<!-- wp:group {"align":"wide","className":"c-index","layout":{"type":"default"}} -->
		<div class="wp-block-group alignwide c-index">
			<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
			<div class="wp-block-group c-index__label">
				<!-- wp:paragraph {"className":"c-folio"} -->
				<p class="c-folio"><?php esc_html_e( 'Nº', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"c-label"} -->
				<p class="c-label"><?php esc_html_e( 'Not found', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
			<div class="wp-block-group c-index__body">
				<!-- wp:paragraph {"className":"c-notfound__numeral"} -->
				<p class="c-notfound__numeral" aria-hidden="true"><?php esc_html_e( '404', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":1} -->
				<h1 class="wp-block-heading"><?php esc_html_e( 'This page is not here.', 'pliant-cinder' ); ?></h1>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"className":"c-lead","fontSize":"lead"} -->
				<p class="c-lead has-lead-font-size"><?php esc_html_e( 'The link may be old, or the page may have moved. Try a search, or go back to the front page.', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:group {"className":"c-measure","layout":{"type":"default"}} -->
				<div class="wp-block-group c-measure">
					<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the journal', 'pliant-cinder' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","buttonPosition":"button-outside","className":"c-measure"} /-->
				</div>
				<!-- /wp:group -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the front page', 'pliant-cinder' ); ?></a></div>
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
