<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package niche_blog
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function niche_blog_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Add a class if there is a custom header.
	if ( has_header_image() ) {
		$classes[] = 'has-header-image';
	}

	// Add class if sidebar is used.
	if ( is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'has-sidebar';
	}

	if( is_page() ) {
		$page_sidebar = get_theme_mod( 'page_sidebar', 'right-sidebar' );
		$classes[] = esc_attr( $page_sidebar );
	}

	if( is_single() ) {
		$single_post_sidebar = get_theme_mod( 'single_post_sidebar' , 'right-sidebar' );
		$classes[] = esc_attr( $single_post_sidebar );
	}

	if ( is_home() ) {
		$blog_sidebar = get_theme_mod( 'blog_sidebar' , 'no-sidebar' );
		$classes[] = esc_attr( $blog_sidebar );
	}

	if( is_archive() || is_search() || is_404() ) {
		$archive_sidebar = get_theme_mod( 'archive_sidebar', 'right-sidebar' );
		$classes[] = esc_attr( $archive_sidebar );
	}

	return $classes;
}
add_filter( 'body_class', 'niche_blog_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function niche_blog_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'niche_blog_pingback_header' );

/**
 * niche_blog Excerpt Length
 *
 * @since niche_blog 1.0.0
 *
 * @param null
 * @return void
 */

if ( ! function_exists( 'niche_blog_excerpt_length' ) ) :

  /**
   * Implement excerpt length.
   *
   * @since 1.0.0
   *
   * @param int $length The number of words.
   * @return int Excerpt length.
   */
  function niche_blog_excerpt_length( $length ) {

    if ( is_admin() ) {
      return $length;
    }

    $excerpt_length = get_theme_mod( 'excerpt_length', 28 );

    if ( absint( $excerpt_length ) > 0 ) {
      $length = absint( $excerpt_length );
    }

    return $length;
  }

endif;

add_filter( 'excerpt_length', 'niche_blog_excerpt_length', 999 );

/**
 * Mark the first top-level item of the primary menu as current when no item
 * matches the request, so the menu always shows an active entry.
 *
 * @param array    $items Menu items.
 * @param stdClass $args  Menu arguments.
 * @return array
 */
function niche_blog_default_current_menu_item( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary_menu' !== $args->theme_location || ! $items ) {
		return $items;
	}

	$flags = array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent', 'current_page_item', 'current_page_ancestor', 'current_page_parent' );

	foreach ( $items as $item ) {
		if ( array_intersect( $flags, (array) $item->classes ) ) {
			return $items;
		}
	}

	foreach ( $items as $item ) {
		if ( empty( $item->menu_item_parent ) ) {
			$item->classes[] = 'current-menu-item';
			$item->classes[] = 'nb-default-current';
			break;
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'niche_blog_default_current_menu_item', 10, 2 );

/**
 * Expose the default current item to assistive technology.
 *
 * @param array   $atts Link attributes.
 * @param WP_Post $item Menu item.
 * @return array
 */
function niche_blog_default_current_aria( $atts, $item ) {
	if ( in_array( 'nb-default-current', (array) $item->classes, true ) ) {
		$atts['aria-current'] = 'page';
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'niche_blog_default_current_aria', 10, 2 );
