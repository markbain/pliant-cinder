<?php
/**
 * Title: Footer
 * Slug: bd324-pliant-cinder/footer
 * Categories: bd324_pliant_cinder_section
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: The loud footer: a statement, the numbered navigation, the cropped wordmark and the colophon row.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

// Links to pages the site may not have: see inc/links.php.
$bd324_pliant_cinder_posts_url = bd324_pliant_cinder_posts_url();
$bd324_pliant_cinder_notes_url = bd324_pliant_cinder_page_url( 'notes' );
$bd324_pliant_cinder_about_url = bd324_pliant_cinder_page_url( 'about' );

?>
<!-- wp:group {"tagName":"footer","align":"full","className":"c-band s-loud c-footer","backgroundColor":"loud","textColor":"on-loud","layout":{"type":"constrained"}} -->
<footer class="wp-block-group alignfull c-band s-loud c-footer has-on-loud-color has-loud-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","className":"c-wrap","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-wrap">
		<!-- wp:group {"className":"c-footer__top","layout":{"type":"default"}} -->
		<div class="wp-block-group c-footer__top">
			<!-- wp:paragraph {"className":"c-footer__statement","fontSize":"heading-1"} -->
			<p class="c-footer__statement has-heading-1-font-size"><?php esc_html_e( 'Thank you for reading.', 'pliant-cinder' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:navigation {"ariaLabel":"<?php esc_attr_e( 'Footer', 'pliant-cinder' ); ?>","overlayMenu":"never","className":"c-nav-footer","layout":{"type":"flex","orientation":"vertical"}} -->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Journal', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( $bd324_pliant_cinder_posts_url ? $bd324_pliant_cinder_posts_url : home_url( '/' ) ); ?>","kind":"custom"} /-->
				<?php if ( $bd324_pliant_cinder_notes_url ) : ?>
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Notes', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( $bd324_pliant_cinder_notes_url ); ?>","kind":"custom"} /-->
				<?php endif; ?>
				<?php if ( $bd324_pliant_cinder_about_url ) : ?>
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( $bd324_pliant_cinder_about_url ); ?>","kind":"custom"} /-->
				<?php endif; ?>
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/?s=' ) ); ?>","kind":"custom"} /-->
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:group -->

		<!-- wp:site-title {"level":0,"isLink":false,"className":"c-wordmark"} /-->

		<!-- wp:group {"className":"c-colophon","layout":{"type":"default"}} -->
		<div class="wp-block-group c-colophon">
			<!-- wp:group {"className":"c-colophon__copy","layout":{"type":"default"}} -->
			<div class="wp-block-group c-colophon__copy">
				<!-- wp:paragraph {"className":"c-label"} -->
				<p class="c-label"><?php esc_html_e( '©', 'pliant-cinder' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"c-label"} -->
				<p class="c-label"><?php echo esc_html( gmdate( 'Y' ) ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:site-title {"level":0,"isLink":false,"className":"c-label"} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"className":"c-label"} -->
			<p class="c-label"><a href="https://wordpress.org/"><?php esc_html_e( 'Proudly powered by WordPress', 'pliant-cinder' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</footer>
<!-- /wp:group -->
