<?php
/**
 * Title: Front page: earlier
 * Slug: bd324-pliant-cinder/front-earlier
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: Five earlier posts as ruled rows, on the ink ground.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

// Shown only when there are more posts than the front page lists: see inc/links.php.
$bd324_pliant_cinder_older_url = bd324_pliant_cinder_older_url();

?>
<!-- wp:group {"align":"full","className":"c-band s-ink c-earlier","backgroundColor":"ink","textColor":"stock-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-ink c-earlier has-stock-2-color has-ink-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:paragraph {"className":"c-folio"} -->
			<p class="c-folio"><?php esc_html_e( '03', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( 'Earlier', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<?php if ( $bd324_pliant_cinder_older_url ) : ?>
			<!-- wp:paragraph {"className":"c-arrow"} -->
			<p class="c-arrow"><a href="<?php echo esc_url( $bd324_pliant_cinder_older_url ); ?>"><?php esc_html_e( 'Archive', 'pliant-cinder' ); ?></a></p>
			<!-- /wp:paragraph -->
			<?php endif; ?>
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:paragraph {"className":"c-lead","fontSize":"lead"} -->
			<p class="c-lead has-lead-font-size"><?php esc_html_e( 'Earlier entries are listed here, in case you missed them.', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:query {"queryId":3,"query":{"perPage":5,"postType":"post","inherit":false,"offset":3,"sticky":"ignore"},"layout":{"type":"default"}} -->
			<div class="wp-block-query">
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
