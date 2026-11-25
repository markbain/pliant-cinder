<?php
/**
 * Title: No results
 * Slug: bd324-pliant-cinder/no-results
 * Categories: bd324_pliant_cinder_section
 * Inserter: no
 * Description: Shown when a search or an archive has nothing to list: a big mono 00, a statement, the search form, then two ruled lists to keep the reader moving.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"c-band s-ink","backgroundColor":"ink","textColor":"stock-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-ink has-stock-2-color has-ink-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index c-nores","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index c-nores">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:paragraph {"className":"c-folio"} -->
			<p class="c-folio"><?php esc_html_e( '00', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( 'No results', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:group {"className":"c-nores__grid","layout":{"type":"default"}} -->
			<div class="wp-block-group c-nores__grid">
				<!-- wp:paragraph {"className":"c-nores__numeral"} -->
				<p class="c-nores__numeral" aria-hidden="true"><?php esc_html_e( '00', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:group {"className":"c-nores__body","layout":{"type":"default"}} -->
				<div class="wp-block-group c-nores__body">
					<!-- wp:heading {"level":2,"className":"c-measure-title","fontSize":"heading-1"} -->
					<h2 class="wp-block-heading c-measure-title has-heading-1-font-size"><?php echo esc_html( is_search() ? sprintf( /* translators: %s: the search words. */ __( 'Nothing matched “%s”.', 'pliant-cinder' ), get_search_query() ) : __( 'No posts here yet.', 'pliant-cinder' ) ); ?></h2>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"className":"c-lead","fontSize":"lead"} -->
					<p class="c-lead has-lead-font-size"><?php echo esc_html( is_search() ? __( 'Check the spelling, or try fewer and broader words. Or start from a category below.', 'pliant-cinder' ) : __( 'Nothing has been filed here yet. Try a search, or start from a category below.', 'pliant-cinder' ) ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:group {"className":"c-measure","layout":{"type":"default"}} -->
					<div class="wp-block-group c-measure">
						<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the journal', 'pliant-cinder' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","buttonPosition":"button-outside","className":"c-measure"} /-->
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
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"c-band s-stock-2","backgroundColor":"stock-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-band s-stock-2 has-stock-2-background-color has-background">
	<!-- wp:group {"align":"wide","className":"c-index","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-index">
		<!-- wp:group {"className":"c-index__label","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__label">
			<!-- wp:paragraph {"className":"c-folio"} -->
			<p class="c-folio"><?php esc_html_e( '01', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><?php esc_html_e( 'Start from here', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"c-index__body","layout":{"type":"default"}} -->
		<div class="wp-block-group c-index__body">
			<!-- wp:group {"className":"c-nores__lists","layout":{"type":"default"}} -->
			<div class="wp-block-group c-nores__lists">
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
					<h2 class="wp-block-heading c-h6"><?php esc_html_e( 'Latest', 'pliant-cinder' ); ?></h2>
					<!-- /wp:heading -->

					<!-- wp:latest-posts {"postsToShow":3,"displayPostDate":false} /-->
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
