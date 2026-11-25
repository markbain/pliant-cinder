<?php
/**
 * Title: Posts
 * Slug: bd324-pliant-cinder/posts
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: The query loop for the home, index, archive and search templates. Two layouts, picked as a block style on the Post Template: List (the default) and Grid.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:query {"queryId":1,"query":{"perPage":10,"postType":"post","inherit":true},"className":"c-posts","align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-query alignfull c-posts">
	<!-- wp:group {"align":"full","className":"c-band c-results","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull c-band c-results">
		<!-- wp:group {"align":"wide","className":"c-index","layout":{"type":"default"}} -->
		<div class="wp-block-group alignwide c-index">
			<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
			<div class="wp-block-group c-index__label">
				<!-- wp:paragraph {"className":"c-folio"} -->
				<p class="c-folio"><?php esc_html_e( '01', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"c-label"} -->
				<p class="c-label"><?php echo esc_html( is_search() ? __( 'Results', 'pliant-cinder' ) : ( is_archive() ? __( 'Posts', 'pliant-cinder' ) : __( 'All posts', 'pliant-cinder' ) ) ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
			<div class="wp-block-group c-index__body">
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

				<!-- wp:query-pagination {"paginationArrow":"arrow","className":"c-pager","layout":{"type":"flex","justifyContent":"space-between"}} -->
					<!-- wp:query-pagination-previous {"label":"<?php esc_attr_e( 'Newer', 'pliant-cinder' ); ?>"} /-->

					<!-- wp:query-pagination-numbers /-->

					<!-- wp:query-pagination-next {"label":"<?php esc_attr_e( 'Older', 'pliant-cinder' ); ?>"} /-->
				<!-- /wp:query-pagination -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query-no-results -->
		<!-- wp:pattern {"slug":"bd324-pliant-cinder/no-results"} /-->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
