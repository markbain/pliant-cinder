<?php
/**
 * Title: Comments
 * Slug: bd324-pliant-cinder/comments
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: The comments band: count heading, ruled comments with arch avatars, replies indented, then the reply form.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:comments {"align":"full","className":"wp-block-comments"} -->
<div class="wp-block-comments alignfull">
	<!-- wp:group {"align":"full","className":"c-band s-stock-2","backgroundColor":"stock-2","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull c-band s-stock-2 has-stock-2-background-color has-background">
		<!-- wp:group {"align":"wide","className":"c-index","layout":{"type":"default"}} -->
		<div class="wp-block-group alignwide c-index">
			<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
			<div class="wp-block-group c-index__label">
				<!-- wp:paragraph {"className":"c-folio"} -->
				<p class="c-folio"><?php esc_html_e( 'Nº', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"c-label"} -->
				<p class="c-label"><?php esc_html_e( 'Comments', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
			<div class="wp-block-group c-index__body">
				<!-- wp:group {"className":"c-comments","layout":{"type":"default"}} -->
				<div class="wp-block-group c-comments">
					<!-- wp:comments-title {"level":2,"showPostTitle":true,"showCommentsCount":true} /-->

					<!-- wp:comment-template -->
						<!-- wp:group {"className":"c-comment","layout":{"type":"default"}} -->
						<div class="wp-block-group c-comment">
							<!-- wp:avatar {"size":56,"className":"c-avatar"} /-->

							<!-- wp:group {"className":"c-comment__body","layout":{"type":"default"}} -->
							<div class="wp-block-group c-comment__body">
								<!-- wp:group {"className":"c-comment__head","layout":{"type":"default"}} -->
								<div class="wp-block-group c-comment__head">
									<!-- wp:comment-author-name {"isLink":false} /-->

									<!-- wp:comment-date /-->

									<!-- wp:comment-edit-link /-->
								</div>
								<!-- /wp:group -->

								<!-- wp:comment-content /-->

								<!-- wp:comment-reply-link /-->
							</div>
							<!-- /wp:group -->
						</div>
						<!-- /wp:group -->
					<!-- /wp:comment-template -->

					<!-- wp:comments-pagination {"className":"c-pager","layout":{"type":"flex","justifyContent":"space-between"}} -->
						<!-- wp:comments-pagination-previous /-->

						<!-- wp:comments-pagination-next /-->
					<!-- /wp:comments-pagination -->

					<!-- wp:post-comments-form /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:comments -->
