<?php
/**
 * Niche Blog admin dashboard.
 *
 * Registers the "Niche Blog" menu under Dashboard. In the free version it
 * showcases the PRO features (sourced from the Niche Blog PRO plugin when
 * available); when the PRO plugin is active the PRO dashboard takes over
 * and this menu is removed.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the Niche Blog PRO plugin is installed and active.
 *
 * @return bool
 */
function niche_blog_pro_plugin_active() {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	if ( ! is_plugin_active( 'niche-blog-pro/niche-blog-pro.php' ) ) {
		return false;
	}

	// Only hand the menu over when the PRO plugin can actually run with this theme.
	return ! class_exists( '\\Niche_Blog_Pro\\Pro' ) || \Niche_Blog_Pro\Pro::is_active();
}

/**
 * Return the PRO feature definitions.
 *
 * Uses the Niche Blog PRO plugin registry when available, otherwise falls
 * back to a built-in list so the free dashboard still works.
 *
 * @return array<string, array<string, mixed>>
 */
function niche_blog_pro_feature_definitions() {
	if ( class_exists( '\Niche_Blog_Pro\Features' ) ) {
		return \Niche_Blog_Pro\Features::definitions();
	}

	return require get_theme_file_path( 'inc/pro-feature-list.php' );
}

/**
 * Register the "Niche Blog" menu under Dashboard.
 *
 * Only shown in the free version; the PRO plugin registers the same menu
 * slug when active, so this is removed to avoid a duplicate.
 *
 * @return void
 */
function niche_blog_register_admin_menu() {
	if ( niche_blog_pro_plugin_active() ) {
		return;
	}

	add_menu_page(
		__( 'Niche Blog', 'niche-blog' ),
		__( 'Niche Blog', 'niche-blog' ),
		'manage_options',
		'niche-blog',
		'niche_blog_render_admin_dashboard',
		'dashicons-superhero',
		3
	);
}
add_action( 'admin_menu', 'niche_blog_register_admin_menu' );

/*
 * Note: the free menu is never removed by slug. The PRO plugin registers its
 * dashboard under the same "niche-blog" slug, so remove_menu_page() would
 * delete the PRO menu too. The free menu simply is not registered while PRO
 * runs (see niche_blog_register_admin_menu()).
 */

/**
 * Enqueue dashboard assets.
 *
 * @param string $hook_suffix Current admin page hook.
 * @return void
 */
function niche_blog_admin_dashboard_assets( $hook_suffix ) {
	if ( 'toplevel_page_niche-blog' !== $hook_suffix || niche_blog_pro_plugin_active() ) {
		return;
	}

	wp_enqueue_style(
		'niche-blog-admin-dashboard',
		get_theme_file_uri( 'assets/css/admin-dashboard.css' ),
		array( 'dashicons' ),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_media();

	$script = get_theme_file_path( 'assets/js/admin-dashboard.js' );

	wp_enqueue_script(
		'niche-blog-admin-dashboard',
		get_theme_file_uri( 'assets/js/admin-dashboard.js' ),
		array( 'media-editor' ),
		wp_get_theme()->get( 'Version' ) . ( file_exists( $script ) ? '-' . filemtime( $script ) : '' ),
		true
	);

	wp_localize_script(
		'niche-blog-admin-dashboard',
		'nbDashboard',
		array(
			'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
			'saving'   => __( 'Saving…', 'niche-blog' ),
			'saved'    => __( 'Settings saved.', 'niche-blog' ),
			'failed'   => __( 'Could not save. Please try again.', 'niche-blog' ),
			'choose'   => __( 'Select image', 'niche-blog' ),
			'replace'  => __( 'Replace image', 'niche-blog' ),
			'noImage'  => __( 'No image selected', 'niche-blog' ),
			'title'    => __( 'Choose a share image', 'niche-blog' ),
			'use'      => __( 'Use this image', 'niche-blog' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'niche_blog_admin_dashboard_assets' );
