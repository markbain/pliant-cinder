<?php
/**
 * Block style registrations.
 *
 * The two post layouts are block styles of the Post Template block inside the
 * posts pattern, so an editor switches between them in the Styles panel. List
 * is the default; Grid is the alternate.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'bd324_pliant_cinder_block_styles' ) ) :
	/**
	 * Registers the post layouts and the short separator.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @return void
	 */
	function bd324_pliant_cinder_block_styles() {
		register_block_style(
			'core/post-template',
			array(
				'name'       => 'list',
				'label'      => __( 'List', 'pliant-cinder' ),
				'is_default' => true,
			)
		);
		register_block_style(
			'core/post-template',
			array(
				'name'  => 'grid',
				'label' => __( 'Grid', 'pliant-cinder' ),
			)
		);
		register_block_style(
			'core/separator',
			array(
				'name'  => 'short',
				'label' => __( 'Short', 'pliant-cinder' ),
			)
		);
	}
endif;
add_action( 'init', 'bd324_pliant_cinder_block_styles' );
