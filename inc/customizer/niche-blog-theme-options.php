<?php
/**
 * Theme Options.
 *
 * @package niche_blog
 */

// Add Panel.
$wp_customize->add_panel(
	'theme_option_panel',
	array(
		'title'       => __( 'Niche Blog Options', 'niche-blog' ),
		'description' => __( 'Design, layout and reading experience controls for your blog.', 'niche-blog' ) . niche_blog_customizer_pro_card(),
		'priority'    => 10,
		'capability'  => 'edit_theme_options',
	)
);

/* -------------------------------------------------------------------------
 * Sidebar
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_sidebar',
	array(
		'title'  => __( 'Sidebar', 'niche-blog' ),
		'panel'  => 'theme_option_panel',
	)
);

$niche_blog_sidebar_choices = array(
	'left-sidebar'  => __( 'Left Sidebar', 'niche-blog' ),
	'right-sidebar' => __( 'Right Sidebar', 'niche-blog' ),
	'no-sidebar'    => __( 'No Sidebar', 'niche-blog' ),
);

$niche_blog_sidebar_options = array(
	'blog_sidebar'       => array( __( 'Blog Page Sidebar', 'niche-blog' ), 'no-sidebar' ),
	'single_post_sidebar' => array( __( 'Single Post Sidebar', 'niche-blog' ), 'right-sidebar' ),
	'archive_sidebar'    => array( __( 'Archive Sidebar', 'niche-blog' ), 'right-sidebar' ),
	'page_sidebar'       => array( __( 'Page Sidebar', 'niche-blog' ), 'right-sidebar' ),
);

foreach ( $niche_blog_sidebar_options as $niche_blog_option_id => $niche_blog_option ) {
	$wp_customize->add_setting(
		$niche_blog_option_id,
		array(
			'default'           => $niche_blog_option[1],
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'niche_blog_sanitize_select',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		$niche_blog_option_id,
		array(
			'label'    => $niche_blog_option[0],
			'section'  => 'section_sidebar',
			'settings' => $niche_blog_option_id,
			'type'     => 'radio',
			'choices'  => $niche_blog_sidebar_choices,
		)
	);
}

/* -------------------------------------------------------------------------
 * Excerpt length
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_excerpt_length',
	array(
		'title' => __( 'Excerpt Length', 'niche-blog' ),
		'panel' => 'theme_option_panel',
	)
);

$wp_customize->add_setting(
	'excerpt_length',
	array(
		'default'           => '28',
		'type'              => 'theme_mod',
		'capability'        => 'edit_theme_options',
		'sanitize_callback' => 'niche_blog_sanitize_number_range',
		'transport'         => 'refresh',
	)
);

$wp_customize->add_control(
	'excerpt_length',
	array(
		'label'       => __( 'Excerpt Length', 'niche-blog' ),
		'description' => __( 'Note: Min 5 & Max 100.', 'niche-blog' ),
		'section'     => 'section_excerpt_length',
		'type'        => 'number',
		'input_attrs' => array(
			'min'   => 5,
			'max'   => 100,
			'style' => 'width: 55px;',
		),
	)
);

/* -------------------------------------------------------------------------
 * Social icons
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'social',
	array(
		'title'       => esc_html__( 'Social Icons', 'niche-blog' ),
		'description' => esc_html__( 'Add profile URLs to show polished social icons in the header.', 'niche-blog' ),
		'priority'    => 80,
		'panel'       => 'theme_option_panel',
	)
);

$niche_blog_social_options = array(
	'social_facebook'  => __( 'Facebook', 'niche-blog' ),
	'social_twitter'   => __( 'X (Twitter)', 'niche-blog' ),
	'social_youtube'   => __( 'YouTube', 'niche-blog' ),
);

foreach ( $niche_blog_social_options as $niche_blog_social_id => $niche_blog_social_label ) {
	$wp_customize->add_setting(
		$niche_blog_social_id,
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		$niche_blog_social_id,
		array(
			'label'    => $niche_blog_social_label,
			'section'  => 'social',
			'settings' => $niche_blog_social_id,
			'type'        => 'url',
			'input_attrs' => array(
				'placeholder' => 'https://example.com',
			),
		)
	);
}

/* Order of the social icons. */
$wp_customize->add_setting(
	'social_order',
	array(
		'default'           => 'facebook,twitter,instagram,github,linkedin,youtube,tiktok,custom',
		'transport'         => 'refresh',
		'sanitize_callback' => function ( $value ) {
			return implode( ',', niche_blog_sanitize_social_order( $value ) );
		},
		'capability'        => 'edit_theme_options',
	)
);

$wp_customize->add_control(
	new Niche_Blog_Social_Order_Control(
		$wp_customize,
		'social_order',
		array(
			'label'       => __( 'Icon Order', 'niche-blog' ),
			'description' => __( 'Drag the icons, or use the arrows, to change the order they appear in the header. Icons without a link are not shown.', 'niche-blog' ),
			'section'     => 'social',
			'settings'    => 'social_order',
		)
	)
);

/* -------------------------------------------------------------------------
 * Header
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_header_settings',
	array(
		'title'    => __( 'Header Settings', 'niche-blog' ),
		'panel'    => 'theme_option_panel',
		'priority' => 20,
	)
);

$wp_customize->add_setting(
	'header_layout',
	array(
		'default'           => 'left',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);

$wp_customize->add_control(
	'header_layout',
	array(
		'label'    => __( 'Header Layout', 'niche-blog' ),
		'section'  => 'section_header_settings',
		'settings' => 'header_layout',
		'type'     => 'select',
		'choices'  => array(
			'left'   => __( 'Left', 'niche-blog' ),
			'center' => __( 'Center', 'niche-blog' ),
			'right'  => __( 'Right', 'niche-blog' ),
		),
	)
);

/* -------------------------------------------------------------------------
 * Post grid
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_post_grid',
	array(
		'title'    => __( 'Post Grid', 'niche-blog' ),
		'panel'    => 'theme_option_panel',
		'priority' => 20,
	)
);

$wp_customize->add_setting(
	'blog_grid_columns',
	array(
		'default'           => 3,
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);

$wp_customize->add_control(
	'blog_grid_columns',
	array(
		'label'    => __( 'Grid Columns', 'niche-blog' ),
		'section'  => 'section_post_grid',
		'settings' => 'blog_grid_columns',
		'type'     => 'select',
		'choices'  => array(
			1 => __( '1 Column', 'niche-blog' ),
			2 => __( '2 Columns', 'niche-blog' ),
			3 => __( '3 Columns', 'niche-blog' ),
			4 => __( '4 Columns', 'niche-blog' ),
		),
	)
);

$wp_customize->add_setting(
	'archive_grid_columns',
	array(
		'default'           => 2,
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);

$wp_customize->add_control(
	'archive_grid_columns',
	array(
		'label'       => __( 'Category and Archive Columns', 'niche-blog' ),
		'description' => __( 'Columns on category, tag, author and date pages.', 'niche-blog' ),
		'section'     => 'section_post_grid',
		'settings'    => 'archive_grid_columns',
		'type'        => 'select',
		'choices'     => array(
			1 => __( '1 Column', 'niche-blog' ),
			2 => __( '2 Columns', 'niche-blog' ),
			3 => __( '3 Columns', 'niche-blog' ),
			4 => __( '4 Columns', 'niche-blog' ),
		),
	)
);

/* -------------------------------------------------------------------------
 * Category badge (the label above each card title)
 * ---------------------------------------------------------------------- */
$wp_customize->add_setting(
	'category_badge_radius',
	array(
		'default'           => 20,
		'sanitize_callback' => 'niche_blog_sanitize_number_range',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'category_badge_radius',
	array(
		'label'       => __( 'Category Badge Corner Radius', 'niche-blog' ),
		'description' => __( 'Pixels. 0 is square, 20 is a full pill.', 'niche-blog' ),
		'section'     => 'section_post_grid',
		'settings'    => 'category_badge_radius',
		'type'        => 'range',
		'input_attrs' => array(
			'min'  => 0,
			'max'  => 20,
			'step' => 1,
		),
	)
);

$wp_customize->add_setting(
	'category_badge_style',
	array(
		'default'           => 'soft',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'category_badge_style',
	array(
		'label'    => __( 'Category Badge Style', 'niche-blog' ),
		'section'  => 'section_post_grid',
		'settings' => 'category_badge_style',
		'type'     => 'select',
		'choices'  => array(
			'soft'    => __( 'Soft tint', 'niche-blog' ),
			'solid'   => __( 'Solid color', 'niche-blog' ),
			'outline' => __( 'Outline', 'niche-blog' ),
		),
	)
);

$wp_customize->add_setting(
	'category_badge_size',
	array(
		'default'           => 12,
		'sanitize_callback' => 'niche_blog_sanitize_number_range',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'category_badge_size',
	array(
		'label'       => __( 'Category Badge Text Size', 'niche-blog' ),
		'description' => __( 'Pixels.', 'niche-blog' ),
		'section'     => 'section_post_grid',
		'settings'    => 'category_badge_size',
		'type'        => 'range',
		'input_attrs' => array(
			'min'  => 10,
			'max'  => 16,
			'step' => 1,
		),
	)
);

$wp_customize->add_setting(
	'category_badge_uppercase',
	array(
		'default'           => true,
		'sanitize_callback' => 'niche_blog_sanitize_checkbox',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'category_badge_uppercase',
	array(
		'label'    => __( 'Uppercase Category Badge', 'niche-blog' ),
		'section'  => 'section_post_grid',
		'settings' => 'category_badge_uppercase',
		'type'     => 'checkbox',
	)
);

/* -------------------------------------------------------------------------
 * Blog meta
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_blog_settings',
	array(
		'title'    => __( 'Blog Settings', 'niche-blog' ),
		'panel'    => 'theme_option_panel',
		'priority' => 10,
	)
);

$niche_blog_meta_options = array(
	'hide_cat_links'  => __( 'Hide Category Links', 'niche-blog' ),
	'hide_posted_on'  => __( 'Hide Posted On Date', 'niche-blog' ),
	'hide_entry_meta' => __( 'Hide Entry Meta', 'niche-blog' ),
);

foreach ( $niche_blog_meta_options as $niche_blog_meta_id => $niche_blog_meta_label ) {
	$wp_customize->add_setting(
		$niche_blog_meta_id,
		array(
			'default'           => false,
			'sanitize_callback' => 'niche_blog_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		$niche_blog_meta_id,
		array(
			'label'    => $niche_blog_meta_label,
			'section'  => 'section_blog_settings',
			'settings' => $niche_blog_meta_id,
			'type'     => 'checkbox',
		)
	);
}

/* -------------------------------------------------------------------------
 * Page layout
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_page_layout',
	array(
		'title'    => __( 'Page Layout', 'niche-blog' ),
		'panel'    => 'theme_option_panel',
		'priority' => 40,
	)
);

$wp_customize->add_setting(
	'page_container_width',
	array(
		'default'           => 'default',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);

$wp_customize->add_control(
	'page_container_width',
	array(
		'label'       => __( 'Page Container Width', 'niche-blog' ),
		'description' => __( 'Applies to every page unless you choose a different style below.', 'niche-blog' ),
		'section'  => 'section_page_layout',
		'settings' => 'page_container_width',
		'type'     => 'select',
		'choices'  => array(
			'default' => __( 'Default', 'niche-blog' ),
			'full'    => __( 'Full Width (100% Screen)', 'niche-blog' ),
			'narrow'  => __( 'Narrow Container', 'niche-blog' ),
		),
	)
);

/* Container style for each type of page (PRO). "Same as all pages" follows Page Container Width. */
$niche_blog_container_pages = array(
	'container_width_blog'    => __( 'Blog and homepage', 'niche-blog' ),
	'container_width_single'  => __( 'Single posts', 'niche-blog' ),
	'container_width_archive' => __( 'Archives and search results', 'niche-blog' ),
	'container_width_page'    => __( 'Pages', 'niche-blog' ),
);

foreach ( $niche_blog_container_pages as $niche_blog_container_id => $niche_blog_container_label ) {
	$wp_customize->add_setting(
		$niche_blog_container_id,
		array(
			'default'           => 'inherit',
			'sanitize_callback' => 'niche_blog_sanitize_select',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		$niche_blog_container_id,
		array(
			'label'    => $niche_blog_container_label,
			'section'  => 'section_page_layout',
			'settings' => $niche_blog_container_id,
			'type'     => 'select',
			'choices'  => array(
				'inherit' => __( 'Same as all pages', 'niche-blog' ),
				'default' => __( 'Default', 'niche-blog' ),
				'full'    => __( 'Full Width (100% Screen)', 'niche-blog' ),
				'narrow'  => __( 'Narrow Container', 'niche-blog' ),
			),
		)
	);
}

/* -------------------------------------------------------------------------
 * Performance (safe, opt-in only)
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'panel_performance',
	array(
		'title'       => __( 'Performance', 'niche-blog' ),
		'description' => __( 'Lightweight optimizations. Use a caching plugin for page caching.', 'niche-blog' ),
		'priority'    => 120,
	)
);

$wp_customize->add_setting(
	'perf_disable_emojis',
	array(
		'default'           => true,
		'sanitize_callback' => 'niche_blog_sanitize_checkbox',
	)
);
$wp_customize->add_control(
	'perf_disable_emojis',
	array(
		'label'   => __( 'Disable Emojis Script', 'niche-blog' ),
		'section' => 'panel_performance',
		'type'    => 'checkbox',
	)
);

$wp_customize->add_setting(
	'perf_lazy_load',
	array(
		'default'           => true,
		'sanitize_callback' => 'niche_blog_sanitize_checkbox',
	)
);
$wp_customize->add_control(
	'perf_lazy_load',
	array(
		'label'   => __( 'Lazy load images', 'niche-blog' ),
		'section' => 'nb_section_images',
		'type'    => 'checkbox',
		'priority'    => 31,
	)
);

$wp_customize->add_setting(
	'perf_instant_navigation',
	array(
		'default'           => false,
		'sanitize_callback' => 'niche_blog_sanitize_checkbox',
	)
);
$wp_customize->add_control(
	'perf_instant_navigation',
	array(
		'label'       => __( 'Instant Page Navigation', 'niche-blog' ),
		'description' => __( 'Prefetch internal pages on hover.', 'niche-blog' ),
		'section'     => 'panel_performance',
		'type'        => 'checkbox',
	)
);


/* -------------------------------------------------------------------------
 * Color profiles
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_color_profiles',
	array(
		'title'       => __( 'Color Profiles', 'niche-blog' ),
		'description' => __( 'Choose a ready-made palette, or pick Custom to fine-tune each color.', 'niche-blog' ),
		'panel'       => 'theme_option_panel',
		'priority'    => 4,
	)
);

$niche_blog_color_profile_choices = array();

foreach ( niche_blog_color_profiles() as $niche_blog_profile_slug => $niche_blog_profile ) {
	$niche_blog_color_profile_choices[ $niche_blog_profile_slug ] = $niche_blog_profile['label'];
}

$niche_blog_color_profile_choices['custom'] = __( 'Custom', 'niche-blog' );

$wp_customize->add_setting(
	'color_profile',
	array(
		'default'           => 'default',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	new Niche_Blog_Color_Profile_Control(
		$wp_customize,
		'color_profile',
		array(
			'label'       => __( 'Color Profile', 'niche-blog' ),
			'description' => __( 'Presets style both light and dark skins. Changing any color below switches to Custom; custom colors apply to the light skin, while the dark skin keeps optimized neutrals with your accent.', 'niche-blog' ),
			'section'     => 'section_color_profiles',
			'settings'    => 'color_profile',
			'choices'     => $niche_blog_color_profile_choices,
		)
	)
);

$niche_blog_default_profile = niche_blog_color_profiles();
$niche_blog_default_light   = $niche_blog_default_profile['default']['light'];

$niche_blog_color_controls = array(
	'design_accent' => __( 'Accent Color', 'niche-blog' ),
	'color_bg'      => __( 'Background', 'niche-blog' ),
	'color_bg_soft' => __( 'Soft Background', 'niche-blog' ),
	'color_text'    => __( 'Body Text', 'niche-blog' ),
	'color_muted'   => __( 'Muted Text', 'niche-blog' ),
	'color_border'  => __( 'Borders', 'niche-blog' ),
	'color_card'    => __( 'Card Background', 'niche-blog' ),
);

foreach ( $niche_blog_color_controls as $niche_blog_color_id => $niche_blog_color_label ) {
	$niche_blog_color_key = 'design_accent' === $niche_blog_color_id ? 'accent' : substr( $niche_blog_color_id, 6 );

	$wp_customize->add_setting(
		$niche_blog_color_id,
		array(
			'default'           => $niche_blog_default_light[ $niche_blog_color_key ],
			'sanitize_callback' => 'niche_blog_sanitize_color',
			'transport'         => 'refresh',
		)
	);
	// A real color control loads the WordPress color picker script it needs.
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			$niche_blog_color_id,
			array(
				'label'    => $niche_blog_color_label,
				'section'  => 'section_color_profiles',
				'settings' => $niche_blog_color_id,
			)
		)
	);
}

/* -------------------------------------------------------------------------
 * Design system
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_design_system',
	array(
		'title'    => __( 'Design System', 'niche-blog' ),
		'panel'    => 'theme_option_panel',
		'priority' => 5,
	)
);

$wp_customize->add_setting(
	'design_skin',
	array(
		'default'           => 'light',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	'design_skin',
	array(
		'label'    => __( 'Default Color Skin', 'niche-blog' ),
		'section'  => 'section_design_system',
		'settings' => 'design_skin',
		'type'     => 'select',
		'choices'  => array(
			'light' => __( 'Light', 'niche-blog' ),
			'dark'  => __( 'Dark', 'niche-blog' ),
			'auto'  => __( 'Match device', 'niche-blog' ),
		),
	)
);

$wp_customize->add_setting(
	'design_radius',
	array(
		'default'           => 14,
		'sanitize_callback' => 'niche_blog_sanitize_number_range',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'design_radius',
	array(
		'label'       => __( 'Corner Radius', 'niche-blog' ),
		'description' => __( 'Pixels. 0 creates square corners.', 'niche-blog' ),
		'section'     => 'section_design_system',
		'settings'    => 'design_radius',
		'type'        => 'range',
		'input_attrs' => array(
			'min'  => 0,
			'max'  => 40,
			'step' => 1,
		),
	)
);

$wp_customize->add_setting(
	'image_radius',
	array(
		'default'           => 'theme',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'image_radius',
	array(
		'label'       => __( 'All images', 'niche-blog' ),
		'description' => __( 'The default corner style for every image. Use the options below to change it in one place.', 'niche-blog' ),
		'section'     => 'nb_section_images',
		'type'        => 'select',
		'choices'     => array(
			'theme'  => __( 'Follow Corner Radius', 'niche-blog' ),
			'none'   => __( 'Square (no rounding)', 'niche-blog' ),
			'small'  => __( 'Slightly rounded', 'niche-blog' ),
			'medium' => __( 'Rounded', 'niche-blog' ),
			'large'  => __( 'Very rounded', 'niche-blog' ),
		),
		'priority'    => 21,
	)
);

$wp_customize->add_setting(
	'archive_image_shape',
	array(
		'default'           => 'default',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'archive_image_shape',
	array(
		'label'       => __( 'Homepage and blog', 'niche-blog' ),
		'section'     => 'nb_section_images',
		'type'        => 'select',
		'choices'     => array(
			'default'  => __( 'Theme default (cropped)', 'niche-blog' ),
			'16-9'     => __( 'Wide 16:9 (cropped)', 'niche-blog' ),
			'1-1'      => __( 'Square 1:1 (cropped)', 'niche-blog' ),
		),
		'priority'    => 11,
	)
);

$wp_customize->add_setting(
	'archive_image_shape_archive',
	array(
		'default'           => 'inherit',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'archive_image_shape_archive',
	array(
		'label'       => __( 'Categories and archives', 'niche-blog' ),
		'section'     => 'nb_section_images',
		'type'        => 'select',
		'choices'     => array(
			'inherit'  => __( 'Same as homepage', 'niche-blog' ),
			'16-9'     => __( 'Wide 16:9 (cropped)', 'niche-blog' ),
			'1-1'      => __( 'Square 1:1 (cropped)', 'niche-blog' ),
		),
		'priority'    => 12,
	)
);

$wp_customize->add_setting(
	'archive_image_shape_search',
	array(
		'default'           => 'inherit',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'archive_image_shape_search',
	array(
		'label'       => __( 'Search results', 'niche-blog' ),
		'section'     => 'nb_section_images',
		'type'        => 'select',
		'choices'     => array(
			'inherit'  => __( 'Same as homepage', 'niche-blog' ),
			'16-9'     => __( 'Wide 16:9 (cropped)', 'niche-blog' ),
			'1-1'      => __( 'Square 1:1 (cropped)', 'niche-blog' ),
		),
		'priority'    => 13,
	)
);

$wp_customize->add_setting(
	'image_radius_thumbs',
	array(
		'default'           => 'inherit',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'image_radius_thumbs',
	array(
		'label'       => __( 'Blog and archive thumbnails', 'niche-blog' ),
		'description' => __( 'List-layout thumbnails and related post images. Grid cards keep the card corners.', 'niche-blog' ),
		'section'     => 'nb_section_images',
		'type'        => 'select',
		'priority'    => 22,
		'choices'     => array(
			'inherit' => __( 'Same as all images', 'niche-blog' ),
			'theme'   => __( 'Follow Corner Radius', 'niche-blog' ),
			'none'    => __( 'Square (no rounding)', 'niche-blog' ),
			'small'   => __( 'Slightly rounded', 'niche-blog' ),
			'medium'  => __( 'Rounded', 'niche-blog' ),
			'large'   => __( 'Very rounded', 'niche-blog' ),
		),
	)
);

$wp_customize->add_setting(
	'image_radius_posts',
	array(
		'default'           => 'inherit',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'image_radius_posts',
	array(
		'label'       => __( 'Images inside posts', 'niche-blog' ),
		'section'     => 'nb_section_images',
		'type'        => 'select',
		'priority'    => 23,
		'choices'     => array(
			'inherit' => __( 'Same as all images', 'niche-blog' ),
			'theme'   => __( 'Follow Corner Radius', 'niche-blog' ),
			'none'    => __( 'Square (no rounding)', 'niche-blog' ),
			'small'   => __( 'Slightly rounded', 'niche-blog' ),
			'medium'  => __( 'Rounded', 'niche-blog' ),
			'large'   => __( 'Very rounded', 'niche-blog' ),
		),
	)
);

$wp_customize->add_setting(
	'image_radius_pages',
	array(
		'default'           => 'inherit',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'image_radius_pages',
	array(
		'label'       => __( 'Images inside pages', 'niche-blog' ),
		'section'     => 'nb_section_images',
		'type'        => 'select',
		'priority'    => 24,
		'choices'     => array(
			'inherit' => __( 'Same as all images', 'niche-blog' ),
			'theme'   => __( 'Follow Corner Radius', 'niche-blog' ),
			'none'    => __( 'Square (no rounding)', 'niche-blog' ),
			'small'   => __( 'Slightly rounded', 'niche-blog' ),
			'medium'  => __( 'Rounded', 'niche-blog' ),
			'large'   => __( 'Very rounded', 'niche-blog' ),
		),
	)
);

$wp_customize->add_setting(
	'single_title_image',
	array(
		'default'           => 'separate',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'single_title_image',
	array(
		'label'       => __( 'Title block under a featured image', 'niche-blog' ),
		'description' => __( 'Applies to posts that have a featured image and use the separate title and meta styles.', 'niche-blog' ),
		'section'     => 'nb_section_single',
		'type'        => 'select',
		'priority'    => 5,
		'choices'     => array(
			'separate' => __( 'Inset with 5px space on every side', 'niche-blog' ),
			'joined'   => __( 'Joined to the image (square corners)', 'niche-blog' ),
		),
	)
);

$wp_customize->add_setting(
	'design_container_width',
	array(
		'default'           => 1200,
		'sanitize_callback' => 'niche_blog_sanitize_number_range',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'design_container_width',
	array(
		'label'       => __( 'Maximum Content Width', 'niche-blog' ),
		'description' => __( 'In pixels, between 960 and 1600. Used by the Default container.', 'niche-blog' ),
		'section'     => 'section_design_system',
		'settings'    => 'design_container_width',
		'type'        => 'range',
		'input_attrs' => array(
			'min'  => 960,
			'max'  => 1600,
			'step' => 10,
		),
	)
);

$wp_customize->add_setting(
	'design_font_scale',
	array(
		'default'           => 1,
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'design_font_scale',
	array(
		'label'    => __( 'Body Text Size', 'niche-blog' ),
		'section'  => 'section_design_system',
		'settings' => 'design_font_scale',
		'type'     => 'select',
		'choices'  => array(
			'0.9' => __( 'Small', 'niche-blog' ),
			'1'   => __( 'Default', 'niche-blog' ),
			'1.1' => __( 'Large', 'niche-blog' ),
			'1.2' => __( 'Extra Large', 'niche-blog' ),
		),
	)
);

/* -------------------------------------------------------------------------
 * Header enhancements
 * ---------------------------------------------------------------------- */
$niche_blog_header_options = array(
	'sticky_header'    => __( 'Sticky Header', 'niche-blog' ),
	'header_search'    => __( 'Header Search Panel', 'niche-blog' ),
	'dark_mode_toggle' => __( 'Dark Mode Toggle', 'niche-blog' ),
	'scroll_reveal'    => __( 'Scroll Reveal Animations', 'niche-blog' ),
	'hover_effects'    => __( 'Content Hover Effects (shadow, lift and animation)', 'niche-blog' ),
);

// Sticky Header is a PRO option (its locked note is added with the header size options).
if ( ! defined( 'NICHE_BLOG_PRO_VERSION' ) ) {
	unset( $niche_blog_header_options['sticky_header'] );
}

foreach ( $niche_blog_header_options as $niche_blog_option_id => $niche_blog_option_label ) {
	$wp_customize->add_setting(
		$niche_blog_option_id,
		array(
			'default'           => ! in_array( $niche_blog_option_id, array( 'scroll_reveal', 'hover_effects' ), true ),
			'sanitize_callback' => 'niche_blog_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		$niche_blog_option_id,
		array(
			'label'    => $niche_blog_option_label,
			'section'  => 'section_header_settings',
			'settings' => $niche_blog_option_id,
			'type'     => 'checkbox',
		)
	);
}

/* -------------------------------------------------------------------------
 * Blog features
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_blog_features',
	array(
		'title'    => __( 'Blog Features', 'niche-blog' ),
		'panel'    => 'theme_option_panel',
		'priority' => 15,
	)
);

$wp_customize->add_setting(
	'blog_layout',
	array(
		'default'           => 'grid',
		'sanitize_callback' => 'niche_blog_sanitize_select',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'blog_layout',
	array(
		'label'    => __( 'Archive Layout', 'niche-blog' ),
		'section'  => 'section_blog_features',
		'settings' => 'blog_layout',
		'type'     => 'select',
		'choices'  => array(
			'grid' => __( 'Card Grid', 'niche-blog' ),
			'list' => __( 'List', 'niche-blog' ),
		),
	)
);

$niche_blog_feature_options = array(
	'show_reading_time'  => __( 'Show Reading Time', 'niche-blog' ),
	'show_updated_date'  => __( 'Show Last Updated Date', 'niche-blog' ),
	'show_author_box'    => __( 'Show Author Box On Posts', 'niche-blog' ),
	'show_related_posts' => __( 'Show Related Posts', 'niche-blog' ),
	'show_share_buttons' => __( 'Show Social Share Buttons', 'niche-blog' ),
);

foreach ( $niche_blog_feature_options as $niche_blog_option_id => $niche_blog_option_label ) {
	$wp_customize->add_setting(
		$niche_blog_option_id,
		array(
			'default'           => true,
			'sanitize_callback' => 'niche_blog_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		$niche_blog_option_id,
		array(
			'label'    => $niche_blog_option_label,
			'section'  => 'section_blog_features',
			'settings' => $niche_blog_option_id,
			'type'     => 'checkbox',
		)
	);
}

$wp_customize->add_setting(
	'excerpt_more_text',
	array(
		'default'           => __( 'Continue reading', 'niche-blog' ),
		'sanitize_callback' => 'niche_blog_sanitize_text',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'excerpt_more_text',
	array(
		'label'    => __( 'Read More Label', 'niche-blog' ),
		'section'  => 'section_blog_features',
		'settings' => 'excerpt_more_text',
		'type'     => 'text',
	)
);

$wp_customize->add_section(
	'section_reset_settings',
	array(
		'title'       => __( 'Reset Settings', 'niche-blog' ),
		'description' => __( 'Reset every Niche Blog option to its original default.', 'niche-blog' ),
		'priority'    => 200,
	)
);

$wp_customize->add_control(
	new Niche_Blog_Reset_Control(
		$wp_customize,
		'nb_reset_settings',
		array(
			'label'       => __( 'Restore Defaults', 'niche-blog' ),
			'description' => __( 'This resets every Niche Blog option. Click Save & Publish to apply the changes.', 'niche-blog' ),
			'section'     => 'section_reset_settings',
			'settings'    => array(),
		)
	)
);

/* -------------------------------------------------------------------------
 * Images: every image option on one page
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'nb_section_images',
	array(
		'title'       => __( 'Images', 'niche-blog' ),
		'description' => __( 'Shape, corners and loading for the images on your site.', 'niche-blog' ),
		'panel'       => 'theme_option_panel',
		'priority'    => 5,
	)
);

$niche_blog_image_headings = array(
	'images_heading_shape'   => array( 'dashicons-image-crop', __( 'Site image shape', 'niche-blog' ), __( 'How featured images are shaped in lists. "Original proportions" shows each whole image with no cropping.', 'niche-blog' ), 10 ),
	'images_heading_corners' => array( 'dashicons-art', __( 'Corners', 'niche-blog' ), __( 'Rounded or square corners for images in posts and pages.', 'niche-blog' ), 20 ),
	'images_heading_loading' => array( 'dashicons-visibility', __( 'Loading and viewing', 'niche-blog' ), __( 'Lazy loading and click-to-enlarge for images.', 'niche-blog' ), 30 ),
);

foreach ( $niche_blog_image_headings as $niche_blog_heading_id => $niche_blog_heading ) {
	$wp_customize->add_setting( $niche_blog_heading_id, array( 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		new Niche_Blog_Heading_Control(
			$wp_customize,
			$niche_blog_heading_id,
			array(
				'label'       => $niche_blog_heading[1],
				'description' => $niche_blog_heading[2],
				'icon'        => $niche_blog_heading[0],
				'section'         => 'nb_section_images',
				'settings'        => array(),
				'priority'        => $niche_blog_heading[3],
				'active_callback' => 'images_heading_loading' === $niche_blog_heading_id
					? static function () use ( $wp_customize ) {
						// These options can be locked in the free version, so hide the heading with them.
						return (bool) ( $wp_customize->get_control( 'perf_lazy_load' ) || $wp_customize->get_control( 'perf_lightbox' ) );
					}
					: '__return_true',
			)
		)
	);
}

/* -------------------------------------------------------------------------
 * Buttons: one style for filled and outlined buttons
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'nb_section_buttons',
	array(
		'title'       => __( 'Buttons', 'niche-blog' ),
		'description' => __( 'One look for every button: filled and outlined buttons in posts and pages, forms, comments and search share the same shape, size and text style.', 'niche-blog' ),
		'panel'       => 'theme_option_panel',
		'priority'    => 6,
	)
);

$niche_blog_button_headings = array(
	'buttons_heading_style' => array( 'dashicons-admin-customizer', __( 'Style', 'niche-blog' ), __( 'Filled or outlined buttons in forms, comments and search.', 'niche-blog' ), 5 ),
	'buttons_heading_shape' => array( 'dashicons-admin-appearance', __( 'Shape and size', 'niche-blog' ), __( 'The outline of the button and how much room the text has.', 'niche-blog' ), 10 ),
	'buttons_heading_text'  => array( 'dashicons-editor-textcolor', __( 'Text', 'niche-blog' ), __( 'How the button label is written.', 'niche-blog' ), 30 ),
);

foreach ( $niche_blog_button_headings as $niche_blog_heading_id => $niche_blog_heading ) {
	$wp_customize->add_setting( $niche_blog_heading_id, array( 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		new Niche_Blog_Heading_Control(
			$wp_customize,
			$niche_blog_heading_id,
			array(
				'label'       => $niche_blog_heading[1],
				'description' => $niche_blog_heading[2],
				'icon'        => $niche_blog_heading[0],
				'section'     => 'nb_section_buttons',
				'settings'    => array(),
				'priority'    => $niche_blog_heading[3],
			)
		)
	);
}

$niche_blog_button_selects = array(
	'btn_style'  => array(
		'label'       => __( 'Button style', 'niche-blog' ),
		'description' => __( 'Buttons you add in the block editor keep the style chosen there.', 'niche-blog' ),
		'default'     => 'filled',
		'priority'    => 6,
		'choices'     => array(
			'filled'   => __( 'Filled', 'niche-blog' ),
			'outlined' => __( 'Outlined', 'niche-blog' ),
		),
	),
	'btn_shape'  => array(
		'label'    => __( 'Corner shape', 'niche-blog' ),
		'default'  => 'rounded',
		'priority' => 11,
		'choices'  => array(
			'square'  => __( 'Square', 'niche-blog' ),
			'soft'    => __( 'Slightly rounded', 'niche-blog' ),
			'rounded' => __( 'Rounded', 'niche-blog' ),
			'pill'    => __( 'Pill', 'niche-blog' ),
		),
	),
	'btn_size'   => array(
		'label'    => __( 'Size', 'niche-blog' ),
		'default'  => 'medium',
		'priority' => 12,
		'choices'  => array(
			'small'  => __( 'Small', 'niche-blog' ),
			'medium' => __( 'Medium', 'niche-blog' ),
			'large'  => __( 'Large', 'niche-blog' ),
		),
	),
	'btn_border' => array(
		'label'       => __( 'Border thickness', 'niche-blog' ),
		'description' => __( 'Filled buttons keep the same border, so they match outlined buttons exactly.', 'niche-blog' ),
		'default'     => '2',
		'priority'    => 13,
		'choices'     => array(
			'1' => __( 'Thin (1 px)', 'niche-blog' ),
			'2' => __( 'Medium (2 px)', 'niche-blog' ),
			'3' => __( 'Thick (3 px)', 'niche-blog' ),
		),
	),
	'btn_hover'   => array(
		'label'       => __( 'Hover effect', 'niche-blog' ),
		'description' => __( 'What a button does when the pointer is over it.', 'niche-blog' ),
		'default'     => 'darken',
		'priority'    => 14,
		'choices'     => array(
			'none'   => __( 'None', 'niche-blog' ),
			'darken' => __( 'Darken', 'niche-blog' ),
			'lift'   => __( 'Lift up', 'niche-blog' ),
			'grow'   => __( 'Grow slightly', 'niche-blog' ),
		),
	),
	'btn_shadow'  => array(
		'label'    => __( 'Shadow', 'niche-blog' ),
		'default'  => 'none',
		'priority' => 15,
		'choices'  => array(
			'none'   => __( 'No shadow', 'niche-blog' ),
			'soft'   => __( 'Soft shadow', 'niche-blog' ),
			'strong' => __( 'Strong shadow', 'niche-blog' ),
		),
	),
	'btn_spacing' => array(
		'label'    => __( 'Letter spacing', 'niche-blog' ),
		'default'  => 'normal',
		'priority' => 33,
		'choices'  => array(
			'normal' => __( 'Normal', 'niche-blog' ),
			'wide'   => __( 'Wide', 'niche-blog' ),
		),
	),
	'btn_weight' => array(
		'label'    => __( 'Text weight', 'niche-blog' ),
		'default'  => '700',
		'priority' => 31,
		'choices'  => array(
			'500' => __( 'Medium', 'niche-blog' ),
			'600' => __( 'Semi-bold', 'niche-blog' ),
			'700' => __( 'Bold', 'niche-blog' ),
			'800' => __( 'Extra bold', 'niche-blog' ),
		),
	),
);

foreach ( $niche_blog_button_selects as $niche_blog_button_id => $niche_blog_button ) {
	$wp_customize->add_setting(
		$niche_blog_button_id,
		array(
			'default'           => $niche_blog_button['default'],
			'sanitize_callback' => 'niche_blog_sanitize_select',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		$niche_blog_button_id,
		array(
			'label'       => $niche_blog_button['label'],
			'description' => isset( $niche_blog_button['description'] ) ? $niche_blog_button['description'] : '',
			'section'     => 'nb_section_buttons',
			'type'        => 'select',
			'choices'     => $niche_blog_button['choices'],
			'priority'    => $niche_blog_button['priority'],
		)
	);
}

$wp_customize->add_setting(
	'btn_uppercase',
	array(
		'default'           => false,
		'sanitize_callback' => 'niche_blog_sanitize_checkbox',
		'transport'         => 'refresh',
	)
);
$wp_customize->add_control(
	'btn_uppercase',
	array(
		'label'    => __( 'Uppercase text', 'niche-blog' ),
		'section'  => 'nb_section_buttons',
		'type'     => 'checkbox',
		'priority' => 32,
	)
);

/* -------------------------------------------------------------------------
 * Merged panel sections
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_appearance',
	array(
		'title'       => __( 'Colors & Design', 'niche-blog' ),
		'description' => __( 'Color profiles, custom palette, skin, radius, width and text scale in one place.', 'niche-blog' ),
		'panel'       => 'theme_option_panel',
		'priority'    => 4,
	)
);

$wp_customize->add_section(
	'section_content_settings',
	array(
		'title'       => __( 'Blog & Page Settings', 'niche-blog' ),
		'description' => __( 'Archive metadata, reading features, grid columns, page width and excerpt length in one place.', 'niche-blog' ),
		'panel'       => 'theme_option_panel',
		'priority'    => 10,
	)
);

/* Optional title and meta presentations. */
$niche_blog_entry_style_options = array(
	'nb_style_entry_title' => array(
		__( 'Separate Title Style', 'niche-blog' ),
		__( 'Give each entry title its own accented heading block.', 'niche-blog' ),
	),
	'nb_style_entry_meta' => array(
		__( 'Separate Meta Style', 'niche-blog' ),
		__( 'Show date, author and reading time in a distinct meta card.', 'niche-blog' ),
	),
);

foreach ( $niche_blog_entry_style_options as $niche_blog_style_id => $niche_blog_style_data ) {
	$wp_customize->add_setting(
		$niche_blog_style_id,
		array(
			'default'           => true,
			'sanitize_callback' => 'niche_blog_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		$niche_blog_style_id,
		array(
			'label'       => $niche_blog_style_data[0],
			'description' => $niche_blog_style_data[1],
			'section'     => 'section_content_settings',
			'settings'    => $niche_blog_style_id,
			'type'        => 'checkbox',
		)
	);
}

/* Move the requested sections into the two merged sections. */
$niche_blog_section_merge = array(
	'section_blog_settings'  => 'section_content_settings',
	'section_blog_features'  => 'section_content_settings',
	'section_post_grid'      => 'section_content_settings',
	'section_page_layout'    => 'section_content_settings',
	'section_excerpt_length' => 'section_content_settings',
	'section_color_profiles' => 'section_appearance',
	'section_design_system'  => 'section_appearance',
);

foreach ( $wp_customize->controls() as $niche_blog_control ) {
	if ( isset( $niche_blog_section_merge[ $niche_blog_control->section ] ) ) {
		$niche_blog_control->section = $niche_blog_section_merge[ $niche_blog_control->section ];
	}
}

foreach ( array_keys( $niche_blog_section_merge ) as $niche_blog_old_section ) {
	$wp_customize->remove_section( $niche_blog_old_section );
}

/* -------------------------------------------------------------------------
 * Panel presentation
 * ---------------------------------------------------------------------- */
$niche_blog_section_copy = array(
	'section_appearance' => array(
		4,
		__( 'Color profiles, custom palette, skin, radius, width and text scale in one place.', 'niche-blog' ),
	),
	'section_content_settings' => array(
		10,
		__( 'Archive metadata, reading features, grid columns, page width and excerpt length in one place.', 'niche-blog' ),
	),
	'section_header_settings' => array(
		20,
		__( 'Choose the header layout and enable visitor-facing tools.', 'niche-blog' ),
	),
	'section_sidebar' => array(
		60,
		__( 'Assign a sidebar layout to each content area.', 'niche-blog' ),
	),
	'social' => array(
		70,
		__( 'Add profile URLs to display social links in the header.', 'niche-blog' ),
	),
);

foreach ( $niche_blog_section_copy as $niche_blog_section_id => $niche_blog_section_data ) {
	$niche_blog_section = $wp_customize->get_section( $niche_blog_section_id );

	if ( $niche_blog_section ) {
		$niche_blog_section->priority    = $niche_blog_section_data[0];
		$niche_blog_section->description = $niche_blog_section_data[1];
	}
}
