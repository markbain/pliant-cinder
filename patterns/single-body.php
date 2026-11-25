<?php
/**
 * Title: Single: body
 * Slug: bd324-pliant-cinder/single-body
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: The post body beside its label column: author, category and tags.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band s-stock-1 c-band--tight c-single-body","backgroundColor":"stock-1","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-stock-1 c-band--tight c-single-body has-stock-1-background-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index c-single-body","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index c-single-body">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:group {"className":"c-meta-item","layout":{"type":"default"}} -->
			<div class="wp-block-group c-meta-item">
				<!-- wp:paragraph {"className":"c-label c-soft"} -->
				<p class="c-label c-soft"><?php esc_html_e( 'Written by', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:post-author-name {"isLink":true,"className":"c-label"} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"c-meta-item","layout":{"type":"default"}} -->
			<div class="wp-block-group c-meta-item">
				<!-- wp:paragraph {"className":"c-label c-soft"} -->
				<p class="c-label c-soft"><?php esc_html_e( 'Filed under', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:post-terms {"term":"category","className":"c-label"} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"c-meta-item","layout":{"type":"default"}} -->
			<div class="wp-block-group c-meta-item">
				<!-- wp:paragraph {"className":"c-label c-soft"} -->
				<p class="c-label c-soft"><?php esc_html_e( 'Tagged', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:post-terms {"term":"post_tag","className":"c-label"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:post-content {"className":"c-prose","layout":{"type":"constrained"}} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
