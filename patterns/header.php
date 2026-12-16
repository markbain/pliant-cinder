<?php
/**
 * Title: Header
 * Slug: bd324-pliant-cinder/header
 * Categories: bd324_pliant_cinder_section
 * Block Types: core/template-part/header
 * Inserter: no
 * Description: Site title, primary navigation with a dropdown, and the phone menu overlay.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

// Links to pages the site may not have: see inc/links.php.
$bd324_pliant_cinder_posts_url = bd324_pliant_cinder_posts_url();
$bd324_pliant_cinder_notes_url = bd324_pliant_cinder_page_url( 'notes' );
$bd324_pliant_cinder_about_url = bd324_pliant_cinder_page_url( 'about' );

// The Notes submenu lists the site's own four fullest categories.
$bd324_pliant_cinder_categories = get_categories(
	array(
		'orderby' => 'count',
		'order'   => 'DESC',
		'number'  => 4,
	)
);

?>
<!-- wp:group {"tagName":"header","align":"full","className":"c-header s-stock-1","backgroundColor":"stock-1","layout":{"type":"constrained"}} -->
<header class="wp-block-group alignfull c-header s-stock-1 has-stock-1-background-color has-background">
	<!-- wp:group {"align":"wide","className":"c-header__bar","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide c-header__bar">
		<!-- wp:group {"className":"c-brand","layout":{"type":"default"}} -->
		<div class="wp-block-group c-brand">
			<!-- wp:site-logo /-->

			<!-- wp:site-title {"level":0,"isLink":true} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:navigation {"ariaLabel":"<?php esc_attr_e( 'Primary', 'pliant-cinder' ); ?>","overlayMenu":"mobile","overlayBackgroundColor":"ink","overlayTextColor":"stock-2","icon":"menu","className":"c-nav","showSubmenuIcon":true,"openSubmenusOnClick":false,"layout":{"type":"flex","setCascadingProperties":true,"justifyContent":"left"}} -->
			<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Journal', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( $bd324_pliant_cinder_posts_url ? $bd324_pliant_cinder_posts_url : home_url( '/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-submenu {"label":"<?php esc_attr_e( 'Notes', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( $bd324_pliant_cinder_notes_url ); ?>","kind":"custom"} -->
				<?php
				foreach ( $bd324_pliant_cinder_categories as $bd324_pliant_cinder_category ) {
					echo get_comment_delimited_block_content( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup; core encodes the attributes and escapes the label and URL on render.
						'core/navigation-link',
						array(
							'label' => $bd324_pliant_cinder_category->name,
							'type'  => 'category',
							'id'    => $bd324_pliant_cinder_category->term_id,
							'url'   => get_category_link( $bd324_pliant_cinder_category ),
							'kind'  => 'taxonomy',
						),
						''
					);
				}
				?>
				<?php if ( $bd324_pliant_cinder_notes_url ) : ?>
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'All notes', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( $bd324_pliant_cinder_notes_url ); ?>","kind":"custom","className":"c-nav-all"} /-->
				<?php endif; ?>
			<!-- /wp:navigation-submenu -->
			<?php if ( $bd324_pliant_cinder_about_url ) : ?>
			<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( $bd324_pliant_cinder_about_url ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<?php endif; ?>
			<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/?s=' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the journal', 'pliant-cinder' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","buttonPosition":"button-outside","className":"c-nav-search"} /-->
		<!-- /wp:navigation -->
	</div>
	<!-- /wp:group -->
</header>
<!-- /wp:group -->
