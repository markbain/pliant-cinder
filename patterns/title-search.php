<?php
/**
 * Title: Title band: search
 * Slug: bd324-pliant-cinder/title-search
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: Search results: the query as the title, the form pre-filled, and a result count.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band s-stock-2 c-band--top","backgroundColor":"stock-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-stock-2 c-band--top has-stock-2-background-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index c-title","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index c-title">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:paragraph {"className":"c-folio"} -->
			<p class="c-folio"><?php esc_html_e( '00', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( 'Search', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:query-title {"type":"search","level":1} /-->

			<!-- wp:group {"className":"c-measure","layout":{"type":"default"}} -->
			<div class="wp-block-group c-measure">
				<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the journal', 'pliant-cinder' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","buttonPosition":"button-outside","className":"c-measure"} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"className":"c-label c-soft c-search-count"} -->
			<p class="c-label c-soft c-search-count"><?php esc_html_e( '[N] results', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
