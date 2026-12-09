<?php
/**
 * WooCommerce compatibility.
 *
 * Declares full support, wraps shop pages in the theme layout, adds a header
 * cart link and loads the shop stylesheet only when WooCommerce is active.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/**
 * Declare WooCommerce support.
 *
 * @return void
 */
function niche_blog_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 480,
			'single_image_width'    => 800,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 1,
				'max_columns'     => 5,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'niche_blog_woocommerce_setup' );

/**
 * Styles the shop stylesheet must load after.
 *
 * @return string[]
 */
function niche_blog_woocommerce_style_deps() {
	$deps = array( 'niche-blog-features' );

	foreach ( array( 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general' ) as $handle ) {
		if ( wp_style_is( $handle, 'registered' ) ) {
			$deps[] = $handle;
		}
	}

	return $deps;
}

/**
 * Load the shop stylesheet on WooCommerce pages only.
 *
 * @return void
 */
function niche_blog_woocommerce_assets() {
	if ( ! ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) && ! is_active_widget( false, false, 'woocommerce_widget_cart', true ) && ! has_block( 'woocommerce/mini-cart' ) ) {
		return;
	}

	wp_enqueue_style(
		'niche-blog-woocommerce',
		get_theme_file_uri( 'assets/css/woocommerce.css' ),
		niche_blog_woocommerce_style_deps(),
		niche_blog_asset_version( 'assets/css/woocommerce.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'niche_blog_woocommerce_assets', 20 );

/**
 * Replace the default WooCommerce wrappers with the theme layout.
 *
 * @return void
 */
function niche_blog_woocommerce_wrappers() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'wp', 'niche_blog_woocommerce_wrappers' );

/**
 * Open the shop wrapper.
 *
 * @return void
 */
function niche_blog_woocommerce_wrapper_start() {
	echo '<div id="content-wrap" class="' . esc_attr( niche_blog_get_container_class() ) . ' nb-shop"><div id="primary" class="content-area"><main id="main" class="site-main">';
}
add_action( 'woocommerce_before_main_content', 'niche_blog_woocommerce_wrapper_start', 10 );

/**
 * Close the shop wrapper.
 *
 * @return void
 */
function niche_blog_woocommerce_wrapper_end() {
	echo '</main></div></div>';
}
add_action( 'woocommerce_after_main_content', 'niche_blog_woocommerce_wrapper_end', 10 );

/**
 * Wrap the result count and sorting dropdown in one toolbar.
 *
 * @return void
 */
function niche_blog_woocommerce_toolbar_start() {
	echo '<div class="nb-shop-toolbar">';
}
add_action( 'woocommerce_before_shop_loop', 'niche_blog_woocommerce_toolbar_start', 15 );

/**
 * Close the shop toolbar.
 *
 * @return void
 */
function niche_blog_woocommerce_toolbar_end() {
	echo '</div>';
}
add_action( 'woocommerce_before_shop_loop', 'niche_blog_woocommerce_toolbar_end', 31 );

/**
 * Related products: one tidy row of four.
 *
 * @param array $args Query args.
 * @return array
 */
function niche_blog_woocommerce_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;

	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'niche_blog_woocommerce_related_args' );

/**
 * Upsells in four columns.
 *
 * @return int
 */
function niche_blog_woocommerce_upsell_columns() {
	return 4;
}
add_filter( 'woocommerce_upsells_columns', 'niche_blog_woocommerce_upsell_columns' );

/**
 * Body class so the shop CSS can scope itself.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function niche_blog_woocommerce_body_class( $classes ) {
	$classes[] = 'nb-woocommerce';

	// Cart, checkout and account pages use the full width, without the blog sidebar.
	if ( is_cart() || is_checkout() || is_account_page() ) {
		$classes   = array_diff( $classes, array( 'right-sidebar', 'left-sidebar' ) );
		$classes[] = 'no-sidebar';
		$classes[] = 'nb-shop-page';
	}

	return $classes;
}
add_filter( 'body_class', 'niche_blog_woocommerce_body_class', 20 );
