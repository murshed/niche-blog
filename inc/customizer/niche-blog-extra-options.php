<?php
/**
 * Additional Customizer options: SEO & AI, announcement bar, content extras
 * and more performance switches.
 *
 * Loaded from inc/customizer.php after the main theme options. Every key here
 * is a theme_mod shared with the Niche Blog dashboard.
 *
 * @package niche_blog
 */

if ( ! function_exists( 'niche_blog_sanitize_twitter_handle' ) ) {
	/**
	 * Sanitize an X handle.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	function niche_blog_sanitize_twitter_handle( $value ) {
		return preg_replace( '/[^A-Za-z0-9_]/', '', ltrim( sanitize_text_field( (string) $value ), '@' ) );
	}
}

if ( ! function_exists( 'niche_blog_sanitize_publisher_type' ) ) {
	/**
	 * Sanitize the schema publisher type.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	function niche_blog_sanitize_publisher_type( $value ) {
		return in_array( $value, array( 'organization', 'person' ), true ) ? $value : 'organization';
	}
}

/**
 * Register a checkbox setting + control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @param string               $id           Setting ID.
 * @param string               $section      Section ID.
 * @param string               $label        Label.
 * @param bool                 $default      Default.
 * @param string               $description  Optional description.
 * @return void
 */
function niche_blog_add_checkbox_option( $wp_customize, $id, $section, $label, $default, $description = '' ) {
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => 'niche_blog_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		$id,
		array(
			'label'       => $label,
			'description' => $description,
			'section'     => $section,
			'type'        => 'checkbox',
		)
	);
}

// Put the existing Performance section inside the Niche Blog panel.
$niche_blog_perf_section = $wp_customize->get_section( 'panel_performance' );
if ( $niche_blog_perf_section ) {
	$niche_blog_perf_section->panel    = 'theme_option_panel';
	$niche_blog_perf_section->priority = 60;
}

/* -------------------------------------------------------------------------
 * Performance (extra switches)
 * ---------------------------------------------------------------------- */
niche_blog_add_checkbox_option( $wp_customize, 'perf_defer_scripts', 'panel_performance', __( 'Defer theme scripts', 'niche-blog' ), true, __( 'Load theme JavaScript without blocking rendering.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'perf_lcp_priority', 'panel_performance', __( 'Prioritize the first image', 'niche-blog' ), true, __( 'High fetch priority and no lazy loading for the top image (better LCP).', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'perf_remove_dashicons', 'panel_performance', __( 'Skip Dashicons for visitors', 'niche-blog' ), true, __( 'Saves one stylesheet request when logged out.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'perf_disable_embeds', 'panel_performance', __( 'Disable wp-embed script', 'niche-blog' ), true );
niche_blog_add_checkbox_option( $wp_customize, 'perf_bfcache', 'panel_performance', __( 'Allow back/forward cache', 'niche-blog' ), true, __( 'Lets the browser restore pages instantly on Back and Forward, including for logged-in users.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'perf_microdata', 'panel_performance', __( 'Enable Microdata Schema', 'niche-blog' ), false, __( 'Adds schema.org microdata attributes (WebPage, Blog, BlogPosting, header, navigation, footer) to the page markup. Turn it off if an SEO plugin already outputs this.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'perf_optimized_group', 'panel_performance', __( 'Enable Optimized Group Block', 'niche-blog' ), false, __( 'Removes the extra inner wrapper that older Group blocks add, for smaller and simpler HTML. Check pages that use Group blocks after turning it on.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'perf_scroll_to_id', 'panel_performance', __( 'Enable Scroll To ID', 'niche-blog' ), false, __( 'Smoothly scrolls to in-page anchor links and stops just below the sticky header. Respects the visitor\'s reduced-motion setting.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'perf_lightbox', 'nb_section_images', __( 'Enable Lightbox', 'niche-blog' ), false, __( 'Lets visitors click an image in your content to view it larger. Uses the WordPress Image block lightbox (WordPress 6.4 or newer).', 'niche-blog' ) );
$niche_blog_lightbox_control = $wp_customize->get_control( 'perf_lightbox' );
if ( $niche_blog_lightbox_control ) {
	$niche_blog_lightbox_control->priority = 32;
}
niche_blog_add_checkbox_option( $wp_customize, 'perf_local_fonts', 'panel_performance', __( 'Load Google Fonts Locally', 'niche-blog' ), true, __( 'Downloads the theme fonts to your own site and serves them from there. No request to Google and better privacy.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'perf_css_preload', 'panel_performance', __( 'Enable CSS Preload', 'niche-blog' ), false, __( 'Tells the browser to start downloading the theme stylesheet earlier.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'perf_disable_sitemap', 'panel_performance', __( 'Disable Default Sitemap', 'niche-blog' ), false, __( 'Turns off the WordPress sitemap (/wp-sitemap.xml). Use this if an SEO plugin provides your sitemap.', 'niche-blog' ) );

/* Performance: group the switches under headings so related options sit together. */
$niche_blog_perf_groups = array(
	'perf_heading_load'    => array(
		'dashicons-performance',
		__( 'Loading speed', 'niche-blog' ),
		__( 'Switches that help pages appear sooner.', 'niche-blog' ),
		array( 'perf_instant_navigation', 'perf_defer_scripts', 'perf_lcp_priority', 'perf_css_preload', 'perf_local_fonts', 'perf_bfcache' ),
	),
	'perf_heading_weight'  => array(
		'dashicons-dismiss',
		__( 'Remove extra files', 'niche-blog' ),
		__( 'Stop loading scripts and styles most blogs do not use.', 'niche-blog' ),
		array( 'perf_disable_emojis', 'perf_disable_embeds', 'perf_remove_dashicons', 'perf_optimized_group' ),
	),
	'perf_heading_extras'  => array(
		'dashicons-admin-generic',
		__( 'Page features', 'niche-blog' ),
		__( 'Optional behaviour for your content and search engines.', 'niche-blog' ),
		array( 'perf_scroll_to_id', 'perf_microdata', 'perf_disable_sitemap' ),
	),
);

$niche_blog_perf_priority = 10;
foreach ( $niche_blog_perf_groups as $niche_blog_perf_heading_id => $niche_blog_perf_group ) {
	$wp_customize->add_setting( $niche_blog_perf_heading_id, array( 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		new Niche_Blog_Heading_Control(
			$wp_customize,
			$niche_blog_perf_heading_id,
			array(
				'label'       => $niche_blog_perf_group[1],
				'description' => $niche_blog_perf_group[2],
				'icon'        => $niche_blog_perf_group[0],
				'section'     => 'panel_performance',
				'settings'    => array(),
				'priority'    => $niche_blog_perf_priority,
			)
		)
	);
	++$niche_blog_perf_priority;
	foreach ( $niche_blog_perf_group[3] as $niche_blog_perf_control_id ) {
		$niche_blog_perf_control = $wp_customize->get_control( $niche_blog_perf_control_id );
		if ( $niche_blog_perf_control ) {
			$niche_blog_perf_control->priority = $niche_blog_perf_priority;
		}
		++$niche_blog_perf_priority;
	}
	$niche_blog_perf_priority += 10;
}

/* -------------------------------------------------------------------------
 * SEO & AI visibility
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_seo_ai',
	array(
		'title'       => __( 'SEO & AI Visibility', 'niche-blog' ),
		'description' => __( 'Structured data, social cards, llms.txt and Markdown posts for search engines and AI assistants. Paused automatically when an SEO plugin is active.', 'niche-blog' ),
		'panel'       => 'theme_option_panel',
		'priority'    => 55,
	)
);

niche_blog_add_checkbox_option( $wp_customize, 'seo_schema', 'section_seo_ai', __( 'Structured data (JSON-LD)', 'niche-blog' ), true );
niche_blog_add_checkbox_option( $wp_customize, 'seo_meta', 'section_seo_ai', __( 'Meta description and social cards', 'niche-blog' ), true );

$wp_customize->add_setting(
	'seo_publisher_type',
	array(
		'default'           => 'organization',
		'sanitize_callback' => 'niche_blog_sanitize_publisher_type',
	)
);
$wp_customize->add_control(
	'seo_publisher_type',
	array(
		'label'   => __( 'Site is published by', 'niche-blog' ),
		'section' => 'section_seo_ai',
		'type'    => 'select',
		'choices' => array(
			'organization' => __( 'An organization or brand', 'niche-blog' ),
			'person'       => __( 'A person', 'niche-blog' ),
		),
	)
);

$wp_customize->add_setting(
	'seo_twitter_handle',
	array(
		'default'           => '',
		'sanitize_callback' => 'niche_blog_sanitize_twitter_handle',
	)
);
$wp_customize->add_control(
	'seo_twitter_handle',
	array(
		'label'       => __( 'X handle', 'niche-blog' ),
		'description' => __( 'Without the @ sign.', 'niche-blog' ),
		'section'     => 'section_seo_ai',
		'type'        => 'text',
	)
);

$wp_customize->add_setting(
	'seo_default_image',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	)
);
$wp_customize->add_control(
	new WP_Customize_Image_Control(
		$wp_customize,
		'seo_default_image',
		array(
			'label'       => __( 'Default share image', 'niche-blog' ),
			'description' => __( 'Used when a post has no featured image. 1200 x 630 px works best.', 'niche-blog' ),
			'section'     => 'section_seo_ai',
		)
	)
);

/* -------------------------------------------------------------------------
 * Announcement bar
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_announcement',
	array(
		'title'       => __( 'Announcement Bar', 'niche-blog' ),
		'description' => __( 'A slim notice above the header for sales, launches or news.', 'niche-blog' ),
		'panel'       => 'theme_option_panel',
		'priority'    => 25,
	)
);

niche_blog_add_checkbox_option( $wp_customize, 'ab_enabled', 'section_announcement', __( 'Show announcement bar', 'niche-blog' ), false );

$wp_customize->add_setting(
	'ab_text',
	array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	)
);
$wp_customize->add_control(
	'ab_text',
	array(
		'label'   => __( 'Message', 'niche-blog' ),
		'section' => 'section_announcement',
		'type'    => 'text',
	)
);

$wp_customize->add_setting(
	'ab_link_text',
	array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	)
);
$wp_customize->add_control(
	'ab_link_text',
	array(
		'label'   => __( 'Link text', 'niche-blog' ),
		'section' => 'section_announcement',
		'type'    => 'text',
	)
);

$wp_customize->add_setting(
	'ab_link_url',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	)
);
$wp_customize->add_control(
	'ab_link_url',
	array(
		'label'   => __( 'Link URL', 'niche-blog' ),
		'section' => 'section_announcement',
		'type'    => 'url',
	)
);

niche_blog_add_checkbox_option( $wp_customize, 'ab_dismissible', 'section_announcement', __( 'Let visitors dismiss it', 'niche-blog' ), true, __( 'Changing the message shows it again to everyone.', 'niche-blog' ) );

/* -------------------------------------------------------------------------
 * Content extras
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_content_extras',
	array(
		'title'       => __( 'Content Extras', 'niche-blog' ),
		'description' => __( 'Small touches for long articles and outbound links.', 'niche-blog' ),
		'panel'       => 'theme_option_panel',
		'priority'    => 45,
	)
);

niche_blog_add_checkbox_option( $wp_customize, 'heading_anchors', 'section_content_extras', __( 'Heading anchor links', 'niche-blog' ), true, __( 'Adds an ID and a # link to h2-h4 headings so sections can be linked and cited directly.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'ext_links_new_tab', 'section_content_extras', __( 'Open external links in a new tab', 'niche-blog' ), false, __( 'Adds rel="noopener noreferrer" for safety.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'ext_links_nofollow', 'section_content_extras', __( 'Add nofollow to external links', 'niche-blog' ), false, __( 'Tells search engines not to pass ranking to outbound links in content.', 'niche-blog' ) );
niche_blog_add_checkbox_option( $wp_customize, 'show_back_to_top', 'section_content_extras', __( 'Show back-to-top button', 'niche-blog' ), true );
