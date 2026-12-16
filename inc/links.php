<?php
/**
 * Where the patterns' links go. A fresh site has no posts page, no About and no
 * Notes, so each link is built from what the site really has, and a pattern
 * leaves out a link that would lead nowhere.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'bd324_pliant_cinder_posts_url' ) ) :
	/**
	 * The address of the posts page chosen in Settings > Reading.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @return string Empty when the site has none: the front page is the only listing.
	 */
	function bd324_pliant_cinder_posts_url() {
		$page = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;
		return $page && 'publish' === get_post_status( $page ) ? (string) get_permalink( $page ) : '';
	}
endif;

if ( ! function_exists( 'bd324_pliant_cinder_page_url' ) ) :
	/**
	 * The address of a published page, by its slug.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string $slug The page's slug.
	 * @return string Empty when there is no such page.
	 */
	function bd324_pliant_cinder_page_url( $slug ) {
		$page = get_page_by_path( $slug );
		return $page && 'publish' === $page->post_status ? (string) get_permalink( $page ) : '';
	}
endif;

if ( ! function_exists( 'bd324_pliant_cinder_older_url' ) ) :
	/**
	 * Where a reader goes for more than the front page shows: the posts page,
	 * or page two of the latest posts on a site without one.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @return string Empty when the front page already shows every post.
	 */
	function bd324_pliant_cinder_older_url() {
		$posts_url = bd324_pliant_cinder_posts_url();
		if ( $posts_url || 'posts' !== get_option( 'show_on_front' ) ) {
			return $posts_url;
		}
		if ( (int) wp_count_posts()->publish <= bd324_pliant_cinder_front_page_length() ) {
			return '';
		}
		global $wp_rewrite;
		return $wp_rewrite->using_permalinks()
			? home_url( user_trailingslashit( $wp_rewrite->pagination_base . '/2', 'paged' ) )
			: add_query_arg( 'paged', 2, home_url( '/' ) );
	}
endif;
