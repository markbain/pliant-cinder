<?php
/**
 * Title: Read next
 * Slug: bd324-pliant-cinder/read-next
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: Three more posts as ruled rows, on the ink ground.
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
			<p class="c-folio"><?php esc_html_e( 'Nº', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( 'Read next', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-arrow"} -->
			<p class="c-arrow"><a href="<?php echo esc_url( bd324_pliant_cinder_posts_url() ? bd324_pliant_cinder_posts_url() : home_url( '/' ) ); ?>"><?php esc_html_e( 'All posts', 'pliant-cinder' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:query {"queryId":4,"query":{"perPage":3,"postType":"post","inherit":false,"sticky":"exclude"},"className":"c-read-next","layout":{"type":"default"}} -->
			<div class="wp-block-query c-read-next">
				<!-- wp:post-template {"className":"is-style-list","layout":{"type":"default"}} -->
					<!-- wp:group {"className":"c-post","layout":{"type":"default"}} -->
					<div class="wp-block-group c-post">
						<!-- wp:group {"className":"c-post__meta","layout":{"type":"default"}} -->
						<div class="wp-block-group c-post__meta">
							<!-- wp:post-date {"format":"d M Y","isLink":true} /-->
						</div>
						<!-- /wp:group -->

						<!-- wp:group {"className":"c-post__body","layout":{"type":"default"}} -->
						<div class="wp-block-group c-post__body">
							<!-- wp:post-terms {"term":"category","className":"c-post__cat"} /-->

							<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"heading-3"} /-->

							<!-- wp:post-excerpt {"excerptLength":26,"moreText":"","showMoreOnNewLine":false} /-->
						</div>
						<!-- /wp:group -->

						<!-- wp:post-featured-image {"isLink":false,"className":"c-thumb","sizeSlug":"medium_large"} /-->
					</div>
					<!-- /wp:group -->
				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
