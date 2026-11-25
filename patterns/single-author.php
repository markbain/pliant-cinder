<?php
/**
 * Title: Single: author box
 * Slug: bd324-pliant-cinder/single-author
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: The author, with an arch-shaped avatar and a short biography.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band s-stock-3 c-band--tight","backgroundColor":"stock-3","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-stock-3 c-band--tight has-stock-3-background-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:paragraph {"className":"c-folio"} -->
			<p class="c-folio"><?php esc_html_e( 'Nº', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( 'About the author', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:post-author {"avatarSize":96,"showBio":true,"byline":"","isLink":true,"className":"c-byline"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
