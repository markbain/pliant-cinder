<?php
/**
 * Title: Title band: archive
 * Slug: bd324-pliant-cinder/title-archive
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: Any archive: the label names the kind, then the title, the description and a post count.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band s-stock-3 c-band--top","backgroundColor":"stock-3","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-stock-3 c-band--top has-stock-3-background-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index c-title","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index c-title">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:paragraph {"className":"c-folio"} -->
			<p class="c-folio"><?php esc_html_e( '00', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php echo esc_html( is_category() ? __( 'Category', 'pliant-cinder' ) : ( is_tag() ? __( 'Tag', 'pliant-cinder' ) : ( is_author() ? __( 'Author', 'pliant-cinder' ) : ( is_date() ? __( 'Date', 'pliant-cinder' ) : __( 'Archive', 'pliant-cinder' ) ) ) ) ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:query-title {"type":"archive","level":1} /-->

			<!-- wp:term-description /-->

			<!-- wp:paragraph {"className":"c-label c-soft c-archive-count"} -->
			<p class="c-label c-soft c-archive-count"><?php esc_html_e( '[N] posts', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
