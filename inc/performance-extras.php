<?php
/**
 * Extra, opt-in Performance and markup options.
 *
 * Microdata schema, optimized Group block, scroll to ID, lightbox, local Google
 * Fonts, CSS preload and the default sitemap switch. The first five settings are
 * read where they are used; this file holds the PHP side of them.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Disable the default WordPress sitemap (/wp-sitemap.xml).
 *
 * @param bool $enabled Whether sitemaps are enabled.
 * @return bool
 */
function niche_blog_maybe_disable_sitemap( $enabled ) {
	return get_theme_mod( 'perf_disable_sitemap', false ) ? false : $enabled;
}
add_filter( 'wp_sitemaps_enabled', 'niche_blog_maybe_disable_sitemap' );

/**
 * Remove the extra inner wrapper of Group blocks.
 *
 * Group blocks saved with the older markup add a "wp-block-group__inner-container"
 * div inside the outer element. Removing it makes the page output smaller.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Block data.
 * @return string
 */
function niche_blog_optimize_group_block( $content, $block ) {
	if ( ! get_theme_mod( 'perf_optimized_group', false ) || false === strpos( $content, 'wp-block-group__inner-container' ) ) {
		return $content;
	}

	$optimized = preg_replace(
		'#^(\s*<(div|section|main|header|footer|aside|article)\b[^>]*>)\s*<div class="wp-block-group__inner-container">(.*)</div>\s*(</\2>\s*)$#s',
		'$1$3$4',
		$content
	);

	return is_string( $optimized ) ? $optimized : $content;
}
add_filter( 'render_block_core/group', 'niche_blog_optimize_group_block', 10, 2 );

/**
 * Turn on the core Image block lightbox (WordPress 6.4 and newer).
 *
 * @param WP_Theme_JSON_Data $theme_json Theme JSON data.
 * @return WP_Theme_JSON_Data
 */
function niche_blog_enable_lightbox( $theme_json ) {
	if ( ! get_theme_mod( 'perf_lightbox', false ) || ! method_exists( $theme_json, 'update_with' ) ) {
		return $theme_json;
	}

	$data = $theme_json->get_data();

	return $theme_json->update_with(
		array(
			'version'  => isset( $data['version'] ) ? $data['version'] : 2,
			'settings' => array(
				'blocks' => array(
					'core/image' => array(
						'lightbox' => array(
							'enabled'      => true,
							'allowEditing' => true,
						),
					),
				),
			),
		)
	);
}
add_filter( 'wp_theme_json_data_theme', 'niche_blog_enable_lightbox' );

/**
 * Ask the browser to start loading the theme stylesheet as early as possible.
 *
 * @return void
 */
function niche_blog_css_preload() {
	if ( ! get_theme_mod( 'perf_css_preload', false ) || is_admin() ) {
		return;
	}

	$bundle = niche_blog_asset_path( 'assets/css/theme.css' );
	$files  = 'assets/css/theme.min.css' === $bundle ? array( $bundle ) : array( 'assets/css/main.css', 'assets/css/theme-extras.css' );

	foreach ( $files as $file ) {
		printf(
			'<link rel="preload" href="%s" as="style" />' . "\n",
			esc_url( add_query_arg( 'ver', niche_blog_asset_version( $file ), get_theme_file_uri( $file ) ) )
		);
	}
}
add_action( 'wp_head', 'niche_blog_css_preload', 1 );

/**
 * Schema.org microdata attribute string for a part of the page.
 *
 * Returns an empty string unless "Enable Microdata Schema" is on.
 *
 * @param string $part body, header, nav, footer, article or headline.
 * @return string
 */
function niche_blog_schema_string( $part ) {
	if ( ! get_theme_mod( 'perf_microdata', false ) ) {
		return '';
	}

	switch ( $part ) {
		case 'body':
			if ( is_search() ) {
				$type = 'SearchResultsPage';
			} elseif ( is_front_page() || is_home() ) {
				$type = 'Blog';
			} elseif ( is_archive() ) {
				$type = 'CollectionPage';
			} else {
				$type = 'WebPage';
			}
			return ' itemscope itemtype="https://schema.org/' . $type . '"';
		case 'header':
			return ' itemscope itemtype="https://schema.org/WPHeader"';
		case 'nav':
			return ' itemscope itemtype="https://schema.org/SiteNavigationElement"';
		case 'footer':
			return ' itemscope itemtype="https://schema.org/WPFooter"';
		case 'article':
			$type = ( 'post' === get_post_type() ) ? 'BlogPosting' : 'CreativeWork';
			$prop = ( is_singular() ) ? '' : ' itemprop="blogPost"';
			return $prop . ' itemscope itemtype="https://schema.org/' . $type . '"';
		case 'headline':
			return ' itemprop="headline"';
	}

	return '';
}

/**
 * Echo the schema.org microdata attribute string for a part of the page.
 *
 * @param string $part Page part.
 * @return void
 */
function niche_blog_schema_attr( $part ) {
	echo niche_blog_schema_string( $part ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed, escaped strings.
}
