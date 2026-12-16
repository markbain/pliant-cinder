<?php
/**
 * Title: Browse
 * Slug: bd324-pliant-cinder/browse
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: Three short lists on the ink ground: categories, archives and tags.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band s-ink","backgroundColor":"ink","textColor":"stock-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-ink has-stock-2-color has-ink-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:paragraph {"className":"c-folio"} -->
			<p class="c-folio"><?php esc_html_e( '02', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( 'Browse', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:group {"className":"c-browse","layout":{"type":"default"}} -->
			<div class="wp-block-group c-browse">
				<!-- wp:group {"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":2,"className":"c-h6"} -->
					<h2 class="wp-block-heading c-h6"><?php esc_html_e( 'Categories', 'pliant-cinder' ); ?></h2>
					<!-- /wp:heading -->

					<!-- wp:categories {"showPostCounts":true} /-->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":2,"className":"c-h6"} -->
					<h2 class="wp-block-heading c-h6"><?php esc_html_e( 'Archives', 'pliant-cinder' ); ?></h2>
					<!-- /wp:heading -->

					<!-- wp:archives {"showPostCounts":true} /-->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":2,"className":"c-h6"} -->
					<h2 class="wp-block-heading c-h6"><?php esc_html_e( 'Tags', 'pliant-cinder' ); ?></h2>
					<!-- /wp:heading -->

					<!-- wp:tag-cloud /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
