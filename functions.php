<?php
/**
 * Niche Blog functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package niche_blog
 */

if ( ! function_exists( 'niche_blog_script_args' ) ) :
	/**
	 * Script loading arguments: footer + defer (WordPress 6.3+; older versions
	 * treat the array as "load in footer").
	 *
	 * @return array|bool
	 */
	function niche_blog_script_args() {
		if ( ! get_theme_mod( 'perf_defer_scripts', true ) ) {
			return true;
		}

		return array(
			'strategy'  => 'defer',
			'in_footer' => true,
		);
	}
endif;

if ( ! function_exists( 'niche_blog_asset_path' ) ) :
	/**
	 * Return the minified build of an asset when it exists.
	 *
	 * Set SCRIPT_DEBUG to true to load the readable source files instead.
	 *
	 * @param string $relative_path Source path relative to the theme root.
	 * @return string
	 */
	function niche_blog_asset_path( $relative_path ) {
		$use_min = ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) && apply_filters( 'niche_blog_use_minified_assets', true );
		$min     = preg_replace( '/\.(css|js)$/', '.min.$1', $relative_path );

		if ( $use_min && $min !== $relative_path && file_exists( get_theme_file_path( $min ) ) ) {
			return $min;
		}

		return $relative_path;
	}
endif;

if ( ! function_exists( 'niche_blog_asset_version' ) ) :
	/**
	 * Return a cache-busting version for a theme asset.
	 *
	 * @param string $relative_path Path relative to the theme root.
	 * @return string|int
	 */
	function niche_blog_asset_version( $relative_path ) {
		static $version = null;

		if ( null === $version ) {
			$version = wp_get_theme()->get( 'Version' );
		}

		// Use the file time while developing so edits show up at once; the theme version otherwise.
		if ( ( defined( 'WP_DEBUG' ) && WP_DEBUG ) || 'local' === wp_get_environment_type() ) {
			$path = get_theme_file_path( $relative_path );

			if ( file_exists( $path ) ) {
				return filemtime( $path );
			}
		}

		return $version;
	}
endif;

if ( ! function_exists( 'niche_blog_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function niche_blog_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on Niche Blog, use a find and replace
		 * to change 'niche-blog' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'niche-blog', get_theme_file_path( 'languages' ) );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus( array(
			'primary_menu' 		=> esc_html__( 'Primary Menu', 'niche-blog' ),
		) );

		register_nav_menus( array(
			'footer_menu' 		=> esc_html__( 'Footer Menu', 'niche-blog' ),
		) );

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		// Set up the WordPress core custom background feature.
		add_theme_support( 'custom-background', apply_filters( 'niche_blog_custom_background_args', array(
			'default-color' => 'f8f8f8',
			'default-image' => '',
		) ) );

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support( 'custom-logo', array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		) );

		/*
		* This theme styles the visual editor to resemble the theme style,
		* specifically font, colors, icons, and column width.
		*/
		add_editor_style( array( 'assets/css/editor-style.css' ) );

		// Gutenberg support
		add_theme_support( 'editor-color-palette', array(
	       	array(
				'name' => esc_html__( 'Blue', 'niche-blog' ),
				'slug' => 'blue',
				'color' => '#1d6ae0',
	       	),
	       	array(
	           	'name' => esc_html__( 'Green', 'niche-blog' ),
	           	'slug' => 'green',
	           	'color' => '#07d79c',
	       	),
	       	array(
	           	'name' => esc_html__( 'Orange', 'niche-blog' ),
	           	'slug' => 'orange',
	           	'color' => '#ff8737',
	       	),
	       	array(
	           	'name' => esc_html__( 'Black', 'niche-blog' ),
	           	'slug' => 'black',
	           	'color' => '#2f3633',
	       	),
	       	array(
	           	'name' => esc_html__( 'Grey', 'niche-blog' ),
	           	'slug' => 'grey',
	           	'color' => '#82868b',
	       	),
	   	));
		   add_theme_support(
			'editor-gradient-presets',
			array(
				array(
					'name'     => esc_attr__( 'Vivid cyan blue to vivid purple', 'niche-blog' ),
					'gradient' => 'linear-gradient(135deg,rgba(6,147,227,1) 0%,rgb(155,81,224) 100%)',
					'slug'     => 'vivid-cyan-blue-to-vivid-purple'
				),
				array(
					'name'     => esc_attr__( 'Vivid green cyan to vivid cyan blue', 'niche-blog' ),
					'gradient' => 'linear-gradient(135deg,rgba(0,208,132,1) 0%,rgba(6,147,227,1) 100%)',
					'slug'     =>  'vivid-green-cyan-to-vivid-cyan-blue',
				),
				array(
					'name'     => esc_attr__( 'Light green cyan to vivid green cyan', 'niche-blog' ),
					'gradient' => 'linear-gradient(135deg,rgb(122,220,180) 0%,rgb(0,208,130) 100%)',
					'slug'     => 'light-green-cyan-to-vivid-green-cyan',
				),
				array(
					'name'     => esc_attr__( 'Luminous vivid amber to luminous vivid orange', 'niche-blog' ),
					'gradient' => 'linear-gradient(135deg,rgba(252,185,0,1) 0%,rgba(255,105,0,1) 100%)',
					'slug'     => 'luminous-vivid-amber-to-luminous-vivid-orange',
				),
				array(
					'name'     => esc_attr__( 'Luminous vivid orange to vivid red', 'niche-blog' ),
					'gradient' => 'linear-gradient(135deg,rgba(255,105,0,1) 0%,rgb(207,46,46) 100%)',
					'slug'     => 'luminous-vivid-orange-to-vivid-red',
				),
			)
		);

		add_theme_support( 'align-wide' );
		add_theme_support( 'appearance-tools' );
		add_theme_support( 'editor-font-sizes', array(
		   	array(
		       	'name' => esc_html__( 'small', 'niche-blog' ),
		       	'shortName' => esc_html__( 'S', 'niche-blog' ),
		       	'size' => 12,
		       	'slug' => 'small'
		   	),
		   	array(
		       	'name' => esc_html__( 'regular', 'niche-blog' ),
		       	'shortName' => esc_html__( 'M', 'niche-blog' ),
		       	'size' => 16,
		       	'slug' => 'regular'
		   	),
		   	array(
		       	'name' => esc_html__( 'larger', 'niche-blog' ),
		       	'shortName' => esc_html__( 'L', 'niche-blog' ),
		       	'size' => 36,
		       	'slug' => 'larger'
		   	),
		   	array(
		       	'name' => esc_html__( 'huge', 'niche-blog' ),
		       	'shortName' => esc_html__( 'XL', 'niche-blog' ),
		       	'size' => 48,
		       	'slug' => 'huge'
		   	)
		));
		add_theme_support('editor-styles');
		add_theme_support( 'wp-block-styles' );
		// Add support for responsive embeds
		add_theme_support( "responsive-embeds" );
	}
endif;
add_action( 'after_setup_theme', 'niche_blog_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function niche_blog_content_width() {
	// This variable is intended to be overruled from themes.
	// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$GLOBALS['content_width'] = apply_filters( 'niche_blog_content_width', 790 );
}
add_action( 'after_setup_theme', 'niche_blog_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function niche_blog_widgets_init() {
	register_sidebar( 
		array(
			'name'          => esc_html__( 'Sidebar', 'niche-blog' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'niche-blog' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) 
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer 1', 'niche-blog' ),
			'id'            => 'sidebar-2',
			'description'   => __( 'Add widgets here to appear in your footer.', 'niche-blog' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer 2', 'niche-blog' ),
			'id'            => 'sidebar-3',
			'description'   => __( 'Add widgets here to appear in your footer.', 'niche-blog' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer 3', 'niche-blog' ),
			'id'            => 'sidebar-4',
			'description'   => __( 'Add widgets here to appear in your footer.', 'niche-blog' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Before Footer CTA', 'niche-blog' ),
			'id'            => 'footer-cta',
			'description'   => __( 'A full-width widget area above the footer.', 'niche-blog' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'niche_blog_widgets_init' );

/**
* Enqueue theme fonts.
*/
function niche_blog_fonts() {
	$fonts_url = niche_blog_get_fonts_url();

	if ( ! $fonts_url ) {
		return;
	}

	// "Load Google Fonts Locally" is off: let the browser load the fonts from Google.
	if ( ! get_theme_mod( 'perf_local_fonts', true ) ) {
		wp_enqueue_style( 'niche-blog-fonts', $fonts_url, array(), null );
		return;
	}

	$key = 'niche_blog_fonts_css_' . md5( $fonts_url . wp_get_theme()->get( 'Version' ) );
	$css = get_transient( $key );

	if ( false === $css ) {
		require_once get_theme_file_path( 'inc/webfont-loader.php' );
		$css = (string) wptt_get_webfont_styles( $fonts_url );

		// Only keep the result when every font file was downloaded locally.
		if ( '' === $css || false !== strpos( $css, 'fonts.gstatic.com' ) ) {
			$css = '';
		}

		set_transient( $key, $css, '' === $css ? HOUR_IN_SECONDS : WEEK_IN_SECONDS );
	}

	if ( '' !== $css ) {
		// Inline @font-face: no extra stylesheet request in the critical chain.
		wp_register_style( 'niche-blog-fonts', false, array(), null );
		wp_enqueue_style( 'niche-blog-fonts' );
		wp_add_inline_style( 'niche-blog-fonts', $css );
		return;
	}

	require_once get_theme_file_path( 'inc/webfont-loader.php' );
	wp_enqueue_style( 'niche-blog-fonts', wptt_get_webfont_url( $fonts_url ), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'niche_blog_fonts', 1 );
add_action( 'enqueue_block_editor_assets', 'niche_blog_fonts', 1 );

/**
 * Preload the main (latin) font file so text paints in the final font sooner.
 *
 * @return void
 */
function niche_blog_preload_font() {
	$fonts_url = niche_blog_get_fonts_url();
	$css       = $fonts_url ? get_transient( 'niche_blog_fonts_css_' . md5( $fonts_url . wp_get_theme()->get( 'Version' ) ) ) : '';

	if ( ! $css || ! preg_match( '#/\*\s*latin\s*\*/\s*@font-face\s*\{[^}]*?font-style:\s*normal;[^}]*?url\(([^)]+\.woff2)\)#i', $css, $match ) ) {
		return;
	}

	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( trim( $match[1], '"\'' ) ) );
}
add_action( 'wp_head', 'niche_blog_preload_font', 2 );

/**
 * Retrieve webfont URL to load fonts locally.
 */
function niche_blog_get_fonts_url() {
	$font_families = array(
		'Nunito:400,400i,600,700,800',
	);

	$query_args = array(
		'family'  => urlencode( implode( '|', $font_families ) ),
		'subset'  => urlencode( 'latin,latin-ext' ),
		'display' => urlencode( 'swap' ),
	);

	return apply_filters( 'niche_blog_get_fonts_url', add_query_arg( $query_args, 'https://fonts.googleapis.com/css' ) );
}

/**
 * Enqueue scripts and styles.
 */
function niche_blog_scripts() {
	// One combined, minified stylesheet when the build exists; two source files otherwise.
	$bundle = niche_blog_asset_path( 'assets/css/theme.css' );

	if ( 'assets/css/theme.min.css' === $bundle ) {
		wp_enqueue_style( 'niche-blog-main-style', get_theme_file_uri( $bundle ), array(), niche_blog_asset_version( $bundle ) );
		// Placeholder handle: other code (and the PRO plugin) depends on it.
		wp_register_style( 'niche-blog-features', false, array( 'niche-blog-main-style' ), niche_blog_asset_version( $bundle ) );
		wp_enqueue_style( 'niche-blog-features' );
	} else {
		wp_enqueue_style( 'niche-blog-main-style', get_theme_file_uri( 'assets/css/main.css' ), array(), niche_blog_asset_version( 'assets/css/main.css' ) );
		wp_enqueue_style( 'niche-blog-features', get_theme_file_uri( 'assets/css/theme-extras.css' ), array( 'niche-blog-main-style' ), niche_blog_asset_version( 'assets/css/theme-extras.css' ) );
	}

	// Right-to-left adjustments (header icons, layout, spacing) for RTL languages.
	if ( is_rtl() ) {
		wp_enqueue_style( 'niche-blog-rtl', get_theme_file_uri( 'rtl.css' ), array( 'niche-blog-features' ), niche_blog_asset_version( 'rtl.css' ) );
	}

	wp_add_inline_style( 'niche-blog-features', niche_blog_dynamic_css() );

	// One script: navigation, back-to-top and the interface features.
	$script = niche_blog_asset_path( 'assets/js/theme.js' );
	wp_enqueue_script( 'niche-blog-theme', get_theme_file_uri( $script ), array(), niche_blog_asset_version( $script ), niche_blog_script_args() );

	wp_localize_script(
		'niche-blog-theme',
		'niche_blog_l10n',
		array(
			'quote'    => niche_blog_get_svg( array( 'icon' => 'angle-down' ) ),
			'expand'   => esc_html__( 'Expand child menu', 'niche-blog' ),
			'collapse' => esc_html__( 'Collapse child menu', 'niche-blog' ),
			'icon'     => niche_blog_get_svg( array( 'icon' => 'angle-down', 'fallback' => true ) ),
		)
	);

	wp_localize_script(
		'niche-blog-theme',
		'nicheBlogData',
		array(
			'copied'      => esc_html__( 'Link copied', 'niche-blog' ),
			'copyFailed'  => esc_html__( 'Could not copy link', 'niche-blog' ),
			'openSearch'  => esc_html__( 'Open search', 'niche-blog' ),
			'closeSearch' => esc_html__( 'Close search', 'niche-blog' ),
			'darkModeOn'  => esc_html__( 'Dark mode on', 'niche-blog' ),
			'darkModeOff' => esc_html__( 'Dark mode off', 'niche-blog' ),
			'skin'        => niche_blog_option( 'design_skin', 'light' ),
			'allowToggle' => niche_blog_option( 'dark_mode_toggle', true ) ? '1' : '',
			'profileDark' => 'dark' === niche_blog_option( 'color_profile', 'default' ) ? '1' : '',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'niche_blog_scripts' );

/**
 * Add attributes to the script tag.
 * 
 * @param string $tag    The script tag.
 * @param string $handle The script handle.
 */
function niche_blog_script_loader_tag( $tag, $handle ) {
	// Exclude navigation script from "Delay Javascript Interaction" features.
	// We add multiple common attributes to cover various performance plugins.
	$no_delay = array( 'niche-blog-theme' );

	if ( in_array( $handle, $no_delay, true ) ) {
		$tag = str_replace( ' src', ' data-no-optimize="1" data-no-defer="1" data-no-delay="1" src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'niche_blog_script_loader_tag', 10, 2 );

/**
 * Enqueue editor styles for Gutenberg
 *
 * @since Niche Blog 1.0.0
 */
function niche_blog_block_editor_styles() {
	wp_enqueue_style( 'niche-blog-block-editor-style', get_theme_file_uri( 'assets/css/editor-blocks.css' ), array(), niche_blog_asset_version( 'assets/css/editor-blocks.css' ) );
}
add_action( 'enqueue_block_editor_assets', 'niche_blog_block_editor_styles' );

// Block Style.
function niche_blog_register_block_styles() {
	if ( function_exists( 'register_block_style' ) ) {
		register_block_style(
			'core/paragraph',
			array(
				'name'         => 'fancy-paragraph',
				'label'        => __( 'Fancy Paragraph', 'niche-blog' ),
				'inline_style' => '.wp-block-paragraph.is-style-fancy-paragraph { font-style: italic; color: #333; }',
			)
		);
	}
}
add_action( 'init', 'niche_blog_register_block_styles' );

// Block Pattern.
function niche_blog_register_block_patterns() {
	if ( function_exists( 'register_block_pattern' ) ) {
		register_block_pattern(
			'niche-blog/hero-section',
			array(
				'title'       => __( 'Hero Section', 'niche-blog' ),
				'description' => _x( 'A hero section with heading, text, and button.', 'Block pattern description', 'niche-blog' ),
				'content'     => "<!-- wp:group {\"align\":\"full\",\"backgroundColor\":\"blue\",\"className\":\"niche-blog-hero\"} -->
<div class=\"wp-block-group alignfull has-blue-background-color has-background niche-blog-hero\">
<!-- wp:heading {\"level\":2} -->
<h2 class=\"wp-block-heading\">" . esc_html__( 'Welcome to My Theme', 'niche-blog' ) . "</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>" . esc_html__( 'Start your journey with a custom theme.', 'niche-blog' ) . "</p>
<!-- /wp:paragraph -->
<!-- wp:button -->
<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\">" . esc_html__( 'Get Started', 'niche-blog' ) . "</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:group -->",
				'categories'  => array( 'featured' ),
				'keywords'    => array( 'hero', 'intro', 'welcome' ),
			)
		);
	}
}
add_action( 'init', 'niche_blog_register_block_patterns' );

/**
 * Removing category text from category page.
 */
function niche_blog_category_title( $title ) {
    if ( is_category() ) {
        $title = single_cat_title( '', false );
    }
    return $title;
}
add_filter( 'get_the_archive_title', 'niche_blog_category_title' );


/**
 * Implement the Custom Header feature.
 */
require get_theme_file_path( 'inc/custom-header.php' );

/**
 * Custom template tags for this theme.
 */
require get_theme_file_path( 'inc/template-tags.php' );

/**
 * SVG icons functions and filters.
 */
require get_theme_file_path( 'inc/icon-functions.php' );

/**
 * Customizer additions.
 */
require get_theme_file_path( 'inc/customizer.php' );

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_theme_file_path( 'inc/template-functions.php' );

/**
 * Performance Features.
 */
require get_theme_file_path( 'inc/performance.php' );
require get_theme_file_path( 'inc/performance-extras.php' );

/**
 * Sanitization helpers.
 */
require_once get_theme_file_path( 'inc/sanitize.php' );

/**
 * Admin-only code: author profile fields and the dashboard.
 */
if ( is_admin() ) {
	require get_theme_file_path( 'inc/author-fields.php' );
	require get_theme_file_path( 'inc/admin-dashboard.php' );
	require get_theme_file_path( 'inc/admin-settings.php' );
	require get_theme_file_path( 'inc/about-developer.php' );
	require get_theme_file_path( 'inc/admin-notice.php' );
	require get_theme_file_path( 'inc/plugin-suggestions.php' );
}

/**
 * Custom widgets.
 */
require get_theme_file_path( 'inc/widgets.php' );

/**
 * Professional blog features.
 */
require get_theme_file_path( 'inc/features.php' );
require get_theme_file_path( 'inc/pro-locks.php' );

/**
 * SEO and structured data.
 */
require get_theme_file_path( 'inc/seo.php' );

/**
 * Announcement bar, heading anchors and external links.
 */
require get_theme_file_path( 'inc/extras.php' );

/**
 * WooCommerce compatibility (loads only when WooCommerce is active).
 */
require get_theme_file_path( 'inc/woocommerce.php' );
