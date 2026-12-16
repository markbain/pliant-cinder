<?php
/**
 * Title: Placeholder image
 * Slug: bd324-pliant-cinder/placeholder-image
 * Categories: bd324_pliant_cinder_section
 * Description: An image drop zone: a faint grid, a crosshair and a bleed rising from the bottom edge. Drop an image into the cover to replace it. Add the class c-placeholder--square for 1:1 or c-placeholder--wide for 16:9.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:cover {"dimRatio":0,"isDark":false,"className":"c-placeholder","layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light c-placeholder"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
	<!-- wp:paragraph -->
	<p><?php esc_html_e( '3:2', 'pliant-cinder' ); ?></p>
	<!-- /wp:paragraph -->
</div></div>
<!-- /wp:cover -->
