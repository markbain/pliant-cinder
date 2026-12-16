<?php
/**
 * Render filters for what blocks cannot express on their own: the typographic
 * tile for a post with no featured image, the numbering offset on page two of a
 * listing, the visible labels on the phone menu, category counts in the
 * dropdown, the hidden footer wordmark, the front page's empty Earlier band and
 * the password gate.
 *
 * Each one acts only on a block that carries its role class, so editors' other
 * blocks are untouched.
 *
 * @package PliantCinder
 * @since PliantCinder 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'bd324_pliant_cinder_has_class' ) ) :
	/**
	 * Whether a parsed block carries a class.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param array  $block The parsed block.
	 * @param string $class The class to look for.
	 * @return bool
	 */
	function bd324_pliant_cinder_has_class( $block, $class ) {
		$classes = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
		return in_array( $class, preg_split( '/\s+/', $classes ), true );
	}
endif;

if ( ! function_exists( 'bd324_pliant_cinder_thumb_fallback' ) ) :
	/**
	 * Replaces an empty featured image with the typographic tile: the first
	 * letter of the title, large, so a card or a post head never collapses.
	 * The tile keeps the aspect ratio of the image it stands in for.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string   $content  The rendered block, empty when the post has no image.
	 * @param array    $block    The parsed block.
	 * @param WP_Block $instance The block instance.
	 * @return string
	 */
	function bd324_pliant_cinder_thumb_fallback( $content, $block, $instance = null ) {
		if ( '' !== trim( $content ) || ! bd324_pliant_cinder_has_class( $block, 'c-thumb' ) ) {
			return $content;
		}

		$post_id = $instance && isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : get_the_ID();
		$title   = trim( wp_strip_all_tags( get_the_title( $post_id ) ) );
		$initial = '–';
		if ( '' !== $title ) {
			// mb_substr() is polyfilled by core; mb_strtoupper() is not, and mbstring is optional.
			$initial = mb_substr( $title, 0, 1 );
			$initial = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $initial ) : strtoupper( $initial );
		}

		return sprintf(
			'<figure class="wp-block-post-featured-image c-thumb c-thumb--none" aria-hidden="true"><span class="c-thumb__initial">%s</span></figure>',
			esc_html( $initial )
		);
	}
endif;
add_filter( 'render_block_core/post-featured-image', 'bd324_pliant_cinder_thumb_fallback', 10, 3 );

if ( ! function_exists( 'bd324_pliant_cinder_post_offset' ) ) :
	/**
	 * Carries the listing's numbering over to page two and beyond, so the
	 * folio numeral counts posts, not rows on this page.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string   $content  The rendered block.
	 * @param array    $block    The parsed block.
	 * @param WP_Block $instance The block instance.
	 * @return string
	 */
	function bd324_pliant_cinder_post_offset( $content, $block, $instance = null ) {
		if ( '' === trim( $content ) || ! $instance || empty( $instance->context['query']['inherit'] ) ) {
			return $content;
		}

		global $wp_query;
		$paged    = max( 1, (int) get_query_var( 'paged' ) );
		$per_page = $wp_query ? (int) $wp_query->get( 'posts_per_page' ) : 0;
		if ( $paged < 2 || $per_page < 1 ) {
			return $content;
		}

		return (string) preg_replace(
			'/<ul\b/',
			'<ul style="--post-offset:' . (int) ( ( $paged - 1 ) * $per_page ) . '"',
			$content,
			1
		);
	}
endif;
add_filter( 'render_block_core/post-template', 'bd324_pliant_cinder_post_offset', 10, 3 );

if ( ! function_exists( 'bd324_pliant_cinder_no_posts_class' ) ) :
	/**
	 * Marks a listing with nothing in it, so the empty results band can step
	 * aside for the no-results pattern.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	function bd324_pliant_cinder_no_posts_class( $classes ) {
		global $wp_query;
		if ( $wp_query && $wp_query->is_main_query() && ( is_search() || is_archive() || is_home() ) && 0 === (int) $wp_query->found_posts ) {
			$classes[] = 'has-no-posts';
		}
		return $classes;
	}
endif;
add_filter( 'body_class', 'bd324_pliant_cinder_no_posts_class' );

if ( ! function_exists( 'bd324_pliant_cinder_result_count' ) ) :
	/**
	 * Writes the count line under an archive title ("12 posts") and a search
	 * title ("3 results"), from the number of posts the main query found.
	 * Built here, not in the patterns, so it can take the plural form the
	 * number needs.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string $content The rendered block.
	 * @param array  $block   The parsed block.
	 * @return string
	 */
	function bd324_pliant_cinder_result_count( $content, $block ) {
		$archive = bd324_pliant_cinder_has_class( $block, 'c-archive-count' );
		if ( ! $archive && ! bd324_pliant_cinder_has_class( $block, 'c-search-count' ) ) {
			return $content;
		}

		global $wp_query;
		$found = $wp_query ? (int) $wp_query->found_posts : 0;

		if ( $archive ) {
			$line = sprintf(
				/* translators: %s: number of posts in the archive. */
				_n( '%s post', '%s posts', $found, 'pliant-cinder' ),
				number_format_i18n( $found )
			);
		} else {
			$line = sprintf(
				/* translators: %s: number of search results. */
				_n( '%s result', '%s results', $found, 'pliant-cinder' ),
				number_format_i18n( $found )
			);
		}

		return (string) preg_replace_callback(
			'/(<p\b[^>]*>).*?(<\/p>)/s',
			function ( $m ) use ( $line ) {
				return $m[1] . esc_html( $line ) . $m[2];
			},
			$content,
			1
		);
	}
endif;
add_filter( 'render_block_core/paragraph', 'bd324_pliant_cinder_result_count', 10, 2 );

if ( ! function_exists( 'bd324_pliant_cinder_wordmark' ) ) :
	/**
	 * Hides the footer wordmark from assistive technology. It repeats the site
	 * title as decoration.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string $content The rendered block.
	 * @param array  $block   The parsed block.
	 * @return string
	 */
	function bd324_pliant_cinder_wordmark( $content, $block ) {
		if ( ! bd324_pliant_cinder_has_class( $block, 'c-wordmark' ) ) {
			return $content;
		}
		return (string) preg_replace( '/<(p|h[1-6]|div)\b/', '<$1 aria-hidden="true"', $content, 1 );
	}
endif;
add_filter( 'render_block_core/site-title', 'bd324_pliant_cinder_wordmark', 10, 2 );

if ( ! function_exists( 'bd324_pliant_cinder_nav_labels' ) ) :
	/**
	 * Gives the phone menu its words: "Menu" and "Close" beside the icons, and
	 * the site title on the overlay's top row, with the Close button.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string $content The rendered block.
	 * @param array  $block   The parsed block.
	 * @return string
	 */
	function bd324_pliant_cinder_nav_labels( $content, $block ) {
		if ( ! bd324_pliant_cinder_has_class( $block, 'c-nav' ) || false === strpos( $content, 'wp-block-navigation__responsive-container-open' ) ) {
			return $content;
		}

		$content = (string) preg_replace(
			'#(<button\b[^>]*wp-block-navigation__responsive-container-open[^>]*>)(\s*<svg)#',
			'$1<span class="c-nav__label">' . esc_html__( 'Menu', 'pliant-cinder' ) . '</span>$2',
			$content,
			1
		);

		if ( preg_match( '#<button\b[^>]*wp-block-navigation__responsive-container-close.*?</button>#s', $content, $m ) ) {
			$close   = (string) preg_replace( '#(<button\b[^>]*>)(\s*<svg)#', '$1<span class="c-nav__label">' . esc_html__( 'Close', 'pliant-cinder' ) . '</span>$2', $m[0], 1 );
			$top     = '<div class="c-nav__top"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a>' . $close . '</div>';
			$content = str_replace( $m[0], '', $content );
			$content = (string) preg_replace_callback(
				'#<div class="wp-block-navigation__responsive-dialog"[^>]*>#',
				function ( $d ) use ( $top ) {
					return $d[0] . $top;
				},
				$content,
				1
			);
		}

		return $content;
	}
endif;
add_filter( 'render_block_core/navigation', 'bd324_pliant_cinder_nav_labels', 10, 2 );

if ( ! function_exists( 'bd324_pliant_cinder_nav_count' ) ) :
	/**
	 * Adds the post count to a category link in the navigation, for the
	 * dropdown's count column.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string $content The rendered block.
	 * @param array  $block   The parsed block.
	 * @return string
	 */
	function bd324_pliant_cinder_nav_count( $content, $block ) {
		$attrs = $block['attrs'] ?? array();
		if ( empty( $attrs['id'] ) || 'taxonomy' !== ( $attrs['kind'] ?? '' ) || 'category' !== ( $attrs['type'] ?? '' ) ) {
			return $content;
		}

		$term = get_term( (int) $attrs['id'], 'category' );
		if ( ! $term || is_wp_error( $term ) ) {
			return $content;
		}

		return (string) preg_replace(
			'#</span>\s*</a>#',
			'</span><span class="c-count">' . esc_html( number_format_i18n( (int) $term->count ) ) . '</span></a>',
			$content,
			1
		);
	}
endif;
add_filter( 'render_block_core/navigation-link', 'bd324_pliant_cinder_nav_count', 10, 2 );

if ( ! function_exists( 'bd324_pliant_cinder_password_form' ) ) :
	/**
	 * The password gate: a 2px rule, a lock and "Protected", one sentence, a
	 * labelled field and an Enter button. A wrong password shows the field in
	 * its error state with the message below it.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string      $output The default form.
	 * @param int|WP_Post $post   The protected post.
	 * @return string
	 */
	function bd324_pliant_cinder_password_form( $output, $post = 0 ) {
		$post    = get_post( $post );
		$id      = 'pwbox-' . ( empty( $post->ID ) ? wp_rand() : (int) $post->ID );
		$wrong   = isset( $_COOKIE[ 'wp-postpass_' . COOKIEHASH ] );
		$message = ( $post && 'page' === $post->post_type )
			? __( 'This page is password protected. Enter the password to read it.', 'pliant-cinder' )
			: __( 'This post is password protected. Enter the password to read it.', 'pliant-cinder' );

		$field = sprintf(
			'<input name="post_password" id="%1$s" type="password" spellcheck="false" autocomplete="off"%2$s />',
			esc_attr( $id ),
			$wrong ? ' aria-invalid="true" aria-describedby="' . esc_attr( $id ) . '-error"' : ''
		);
		$error = $wrong
			? '<span class="c-error" id="' . esc_attr( $id ) . '-error">' . esc_html__( 'Error: that password is not right. Try again.', 'pliant-cinder' ) . '</span>'
			: '';

		return '<div class="c-gate">'
			. '<p class="c-label c-gate__lock">' . esc_html__( 'Protected', 'pliant-cinder' ) . '</p>'
			. '<p>' . esc_html( $message ) . '</p>'
			. '<form action="' . esc_url( add_query_arg( 'action', 'postpass', wp_login_url() ) ) . '" class="post-password-form" method="post">'
			. '<p><label for="' . esc_attr( $id ) . '">' . esc_html__( 'Password', 'pliant-cinder' ) . '</label>' . $field . $error . '</p>'
			. '<p><input type="submit" name="Submit" value="' . esc_attr__( 'Enter', 'pliant-cinder' ) . '" /></p>'
			. '</form></div>';
	}
endif;
add_filter( 'the_password_form', 'bd324_pliant_cinder_password_form', 10, 2 );

if ( ! function_exists( 'bd324_pliant_cinder_read_next_query' ) ) :
	/**
	 * Keeps the post being read out of its own "Read next" list.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param array    $query Query vars.
	 * @param WP_Block $block The Query block.
	 * @return array
	 */
	function bd324_pliant_cinder_read_next_query( $query, $block ) {
		$classes = isset( $block->parsed_block['attrs']['className'] ) ? (string) $block->parsed_block['attrs']['className'] : '';
		if ( false !== strpos( $classes, 'c-read-next' ) && is_singular( 'post' ) ) {
			$query['post__not_in'] = array( get_the_ID() );
		}
		return $query;
	}
endif;
add_filter( 'query_loop_block_query_vars', 'bd324_pliant_cinder_read_next_query', 10, 2 );

if ( ! function_exists( 'bd324_pliant_cinder_empty_earlier' ) ) :
	/**
	 * Drops the front page's Earlier band while the site has too few posts to
	 * fill it, so a new site never shows a heading with nothing under it. The
	 * band stays in the template and returns with the fourth post.
	 *
	 * @since PliantCinder 0.1.0
	 *
	 * @param string $content The rendered block.
	 * @param array  $block   The parsed block.
	 * @return string
	 */
	function bd324_pliant_cinder_empty_earlier( $content, $block ) {
		if ( ! bd324_pliant_cinder_has_class( $block, 'c-earlier' ) ) {
			return $content;
		}
		return false === strpos( $content, 'wp-block-post-template' ) ? '' : $content;
	}
endif;
add_filter( 'render_block_core/group', 'bd324_pliant_cinder_empty_earlier', 10, 2 );
