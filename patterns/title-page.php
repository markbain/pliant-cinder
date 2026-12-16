<?php
/**
 * Title: Title band: page
 * Slug: bd324-pliant-cinder/title-page
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: A page: folio, label, the title and its excerpt as the lead.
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
			<p class="c-label"><?php esc_html_e( 'Page', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:post-title {"level":1,"isLink":false,"fontSize":"heading-1"} /-->

			<!-- wp:post-excerpt {"className":"c-lead","fontSize":"lead","showMoreOnNewLine":false,"moreText":""} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
