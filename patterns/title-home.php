<?php
/**
 * Title: Title band: blog home
 * Slug: bd324-pliant-cinder/title-home
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: The posts page: folio, label, the page title and a lead.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band s-stock-1 c-band--top","backgroundColor":"stock-1","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-stock-1 c-band--top has-stock-1-background-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index c-title","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index c-title">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:paragraph {"className":"c-folio"} -->
			<p class="c-folio"><?php esc_html_e( '00', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( 'Journal', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:query-title {"type":"archive","level":1} /-->

			<!-- wp:paragraph {"className":"c-lead","fontSize":"lead"} -->
			<p class="c-lead has-lead-font-size"><?php esc_html_e( 'A lead paragraph describes the journal in a sentence or two, in the content voice.', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
