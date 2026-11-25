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
			<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Journal', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/journal/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-submenu {"label":"<?php esc_attr_e( 'Notes', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/notes/' ) ); ?>","kind":"custom"} -->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( '[Category one]', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/category/category-one/' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( '[Category two]', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/category/category-two/' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( '[Category three]', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/category/category-three/' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( '[Category four]', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/category/category-four/' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'All notes', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/notes/' ) ); ?>","kind":"custom","className":"c-nav-all"} /-->
			<!-- /wp:navigation-submenu -->
			<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/about/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","url":"<?php echo esc_url( home_url( '/?s=' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the journal', 'pliant-cinder' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'pliant-cinder' ); ?>","buttonPosition":"button-outside","className":"c-nav-search"} /-->
		<!-- /wp:navigation -->
	</div>
	<!-- /wp:group -->
</header>
<!-- /wp:group -->
