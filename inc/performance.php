<?php
/**
 * Lightweight, opt-in performance enhancements.
 *
 * Heavy page caching, HTML minification, deferred/delayed scripts and custom
 * cache invalidation are intentionally left to dedicated caching plugins and
 * the host. Keeping this file small avoids stale HTML and broken scripts.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Niche_Blog_Performance {

	/**
	 * Instance of this class.
	 *
	 * @var Niche_Blog_Performance|null
	 */
	private static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return Niche_Blog_Performance
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Register hooks.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'init_features' ) );
	}

	/**
	 * Enable features based on Customizer settings.
	 */
	public function init_features() {
		if ( get_theme_mod( 'perf_disable_emojis', true ) ) {
			$this->disable_emojis();
		}

		add_filter(
			'wp_lazy_loading_enabled',
			get_theme_mod( 'perf_lazy_load', true ) ? '__return_true' : '__return_false'
		);

		if ( get_theme_mod( 'perf_instant_navigation', false ) ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_instant_navigation' ) );
		}

		if ( get_theme_mod( 'perf_disable_embeds', true ) ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_embed_script' ), 100 );
		}

		if ( get_theme_mod( 'perf_remove_dashicons', true ) ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_dashicons' ), 100 );
		}

		if ( get_theme_mod( 'perf_bfcache', true ) ) {
			add_filter( 'nocache_headers', array( $this, 'allow_back_forward_cache' ) );
		}

		if ( get_theme_mod( 'perf_lcp_priority', true ) ) {
			add_filter( 'wp_get_attachment_image_attributes', array( $this, 'prioritize_first_image' ), 10, 3 );
		}
	}

	/**
	 * Let logged-in front-end pages enter the back/forward cache.
	 *
	 * WordPress adds "no-store" for logged-in visitors, which blocks bfcache.
	 * The page stays private and revalidated; only "no-store" is dropped.
	 *
	 * @param array $headers Headers.
	 * @return array
	 */
	public function allow_back_forward_cache( $headers ) {
		if ( is_admin() || is_customize_preview() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ) {
			return $headers;
		}

		if ( isset( $headers['Cache-Control'] ) ) {
			$headers['Cache-Control'] = 'private, no-cache, must-revalidate, max-age=0';
		}

		return $headers;
	}

	/**
	 * Remove the wp-embed script that lets other sites embed this one.
	 */
	public function dequeue_embed_script() {
		wp_dequeue_script( 'wp-embed' );
	}

	/**
	 * Dashicons are only needed on the front end by the admin bar.
	 */
	public function dequeue_dashicons() {
		if ( is_user_logged_in() || is_customize_preview() ) {
			return;
		}

		wp_dequeue_style( 'dashicons' );
		wp_deregister_style( 'dashicons' );
	}

	/**
	 * Give the first post image in the main loop high fetch priority and
	 * skip lazy loading, which improves Largest Contentful Paint.
	 *
	 * @param array        $attr       Image attributes.
	 * @param WP_Post      $attachment Attachment post.
	 * @param string|int[] $size       Requested size.
	 * @return array
	 */
	public function prioritize_first_image( $attr, $attachment = null, $size = '' ) {
		static $done = false;

		if ( $done || is_admin() || is_feed() || ! in_the_loop() || ! is_main_query() ) {
			return $attr;
		}

		$done = true;

		$attr['fetchpriority'] = 'high';
		$attr['loading']       = 'eager';
		$attr['decoding']      = 'async';

		return $attr;
	}

	/**
	 * Enqueue the small prefetch-on-hover script.
	 */
	public function enqueue_instant_navigation() {
		wp_enqueue_script(
			'niche-blog-instant-navigation',
			get_theme_file_uri( niche_blog_asset_path( 'assets/js/instant-navigation.js' ) ),
			array(),
			niche_blog_asset_version( niche_blog_asset_path( 'assets/js/instant-navigation.js' ) ),
			true
		);
	}

	/**
	 * Remove legacy emoji scripts and styles.
	 */
	private function disable_emojis() {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	}
}

Niche_Blog_Performance::get_instance();
