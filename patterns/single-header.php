<?php
/**
 * Title: Single: header
 * Slug: bd324-pliant-cinder/single-header
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: The post title band and the featured image that bridges it to the body. A post with no image gets the typographic tile in the same place.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band c-band--top c-single-head s-stock-2","backgroundColor":"stock-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band c-band--top c-single-head s-stock-2 has-stock-2-background-color has-background">
	<!-- wp:group {"align":"wide","className":"c-wrap","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-wrap">
		<!-- wp:group {"className":"c-single-head__meta","layout":{"type":"default"}} -->
		<div class="wp-block-group c-single-head__meta">
			<!-- wp:post-terms {"term":"category","className":"c-label"} /-->

			<!-- wp:post-date {"className":"c-label"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:post-title {"level":1,"isLink":false,"fontSize":"heading-1"} /-->

		<!-- wp:group {"className":"c-single-head__row","layout":{"type":"default"}} -->
		<div class="wp-block-group c-single-head__row">
			<!-- wp:post-author-name {"isLink":true,"className":"c-label"} /-->

			<!-- wp:post-time-to-read {"className":"c-label"} /-->

			<!-- wp:post-comments-link {"className":"c-label"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"c-bridge","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-bridge">
	<!-- wp:post-featured-image {"isLink":false,"className":"c-thumb","sizeSlug":"large"} /-->
</div>
<!-- /wp:group -->
