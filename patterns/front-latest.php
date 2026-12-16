<?php
/**
 * Title: Front page: latest
 * Slug: bd324-pliant-cinder/front-latest
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: The three latest posts in the grid layout, beside a label column.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

// With no posts page there is no fuller list to link to: see inc/links.php.
$bd324_pliant_cinder_posts_url = bd324_pliant_cinder_posts_url();

?>
<!-- wp:group {"align":"full","className":"c-band s-stock-2","backgroundColor":"stock-2","layout":{"type":"constrained"}} -->
<div id="latest" class="wp-block-group alignfull c-band s-stock-2 has-stock-2-background-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:paragraph {"className":"c-folio"} -->
			<p class="c-folio"><?php esc_html_e( '01', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( 'Latest', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<?php if ( $bd324_pliant_cinder_posts_url ) : ?>
			<!-- wp:paragraph {"className":"c-arrow"} -->
			<p class="c-arrow"><a href="<?php echo esc_url( $bd324_pliant_cinder_posts_url ); ?>"><?php esc_html_e( 'All posts', 'pliant-cinder' ); ?></a></p>
			<!-- /wp:paragraph -->
			<?php endif; ?>
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:paragraph {"className":"c-lead","fontSize":"lead"} -->
			<p class="c-lead has-lead-font-size"><?php esc_html_e( 'This is where new entries appear first.', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:query {"queryId":2,"query":{"perPage":3,"postType":"post","inherit":false,"sticky":"exclude"},"layout":{"type":"default"}} -->
			<div class="wp-block-query">
				<!-- wp:post-template {"className":"is-style-grid","layout":{"type":"default"}} -->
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
