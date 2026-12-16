<?php
/**
 * When the designed front page shows, and how the older posts follow on from it.
 *
 * WordPress gives front-page.html the home page whatever Settings > Reading
 * says. Here it steps aside for a home page that has content of its own, and
 * for page two onwards of the latest posts.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'bd324_pliant_cinder_front_page_hierarchy' ) ) :
	/**
	 * Leaves the front-page template out where another should show. With no
	 * candidates WordPress moves on to the page or the home template.
	 *
	 * A home page with nothing in it keeps the designed front page, so a site
	 * can have that and a separate posts page as well.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string[] $templates Template candidates.
	 * @return string[]
	 */
	function bd324_pliant_cinder_front_page_hierarchy( $templates ) {
		if ( is_home() ) {
			return is_paged() ? array() : $templates;
		}

		$page = get_queried_object();
		if ( $page instanceof WP_Post && ( '' !== trim( $page->post_content ) || get_page_template_slug( $page ) ) ) {
			return array();
		}
		return $templates;
	}
endif;
add_filter( 'frontpage_template_hierarchy', 'bd324_pliant_cinder_front_page_hierarchy' );

if ( ! function_exists( 'bd324_pliant_cinder_front_page_count' ) ) :
	/**
	 * Keeps page two in step with the front page. The front page shows eight
	 * posts (three latest, five earlier), so a longer page length would make
	 * page two skip the posts in between.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param WP_Query $query The query.
	 * @return void
	 */
	function bd324_pliant_cinder_front_page_count( $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() || $query->is_feed() || 'posts' !== get_option( 'show_on_front' ) ) {
			return;
		}
		$query->set( 'posts_per_page', bd324_pliant_cinder_front_page_length() );
	}
endif;
add_action( 'pre_get_posts', 'bd324_pliant_cinder_front_page_count' );

if ( ! function_exists( 'bd324_pliant_cinder_front_page_length' ) ) :
	/**
	 * How many posts each page of the latest posts holds: the site's own
	 * setting, up to the eight the front page shows.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @return int
	 */
	function bd324_pliant_cinder_front_page_length() {
		$length = (int) get_option( 'posts_per_page' );
		return $length > 0 ? min( 8, $length ) : 8;
	}
endif;

if ( ! function_exists( 'bd324_pliant_cinder_natural_order' ) ) :
	/**
	 * Lists sticky posts in date order on the front page, so each post appears
	 * once and page two follows on. Core reads the "ignore" setting itself in
	 * recent versions. Before 6.8 it leaves sticky posts out altogether, so
	 * this puts them back, keeping out only what the block itself excludes.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param array    $query Query vars.
	 * @param WP_Block $block The block asking.
	 * @return array
	 */
	function bd324_pliant_cinder_natural_order( $query, $block ) {
		if ( isset( $block->context['query']['sticky'] ) && 'ignore' === $block->context['query']['sticky'] ) {
			$query['ignore_sticky_posts'] = 1;
			if ( ! empty( $query['post__not_in'] ) ) {
				$excluded              = array_map( 'intval', (array) ( $block->context['query']['exclude'] ?? array() ) );
				$query['post__not_in'] = array_diff( $query['post__not_in'], array_diff( (array) get_option( 'sticky_posts' ), $excluded ) );
			}
		}
		return $query;
	}
endif;
add_filter( 'query_loop_block_query_vars', 'bd324_pliant_cinder_natural_order', 10, 2 );
