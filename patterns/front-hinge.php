<?php
/**
 * Title: Front page: hinge
 * Slug: bd324-pliant-cinder/front-hinge
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: A loud band holding one large italic pull quote.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band s-loud c-band--top","backgroundColor":"loud","textColor":"on-loud","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-loud c-band--top has-on-loud-color has-loud-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:paragraph {"className":"c-folio"} -->
			<p class="c-folio"><?php esc_html_e( '02', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( '[HINGE LABEL]', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:pullquote {"className":"c-hinge"} -->
			<figure class="wp-block-pullquote c-hinge"><blockquote>
				<p><?php esc_html_e( '[Pull quote: one sentence worth keeping.]', 'pliant-cinder' ); ?></p><cite><?php esc_html_e( '[SOURCE OR ATTRIBUTION]', 'pliant-cinder' ); ?></cite>
			</blockquote></figure>
			<!-- /wp:pullquote -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
