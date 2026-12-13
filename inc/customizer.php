<?php
/**
 * Niche Blog Theme Customizer
 *
 * @package niche_blog
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function niche_blog_customize_register( $wp_customize ) {
	$postmessage_settings = array( 'blogname', 'blogdescription', 'header_textcolor' );

	foreach ( $postmessage_settings as $setting_id ) {
		$setting = $wp_customize->get_setting( $setting_id );

		if ( $setting ) {
			$setting->transport = 'postMessage';
		}
	}

	// Load sanitize functions.
	require_once get_theme_file_path( 'inc/sanitize.php' );

	// Load the visual color profile control.
	require_once get_theme_file_path( 'inc/customizer/class-niche-blog-profile-control.php' );

	// Load the reset settings control.
	require_once get_theme_file_path( 'inc/customizer/class-niche-blog-reset-control.php' );

	// Load the PRO information card shown while the PRO plugin is not active.
	require_once get_theme_file_path( 'inc/customizer/pro-card.php' );

	// Load the social icon order control.
	require_once get_theme_file_path( 'inc/customizer/class-niche-blog-social-order-control.php' );

	// Load the heading control (groups options inside a section).
	require_once get_theme_file_path( 'inc/customizer/class-niche-blog-heading-control.php' );

	// Load the slider control (logo size).
	require_once get_theme_file_path( 'inc/customizer/class-niche-blog-slider-control.php' );

	// Load theme options.
	include get_theme_file_path( 'inc/customizer/niche-blog-theme-options.php' );

	// Load extra options (SEO & AI, announcement bar, content extras).
	include get_theme_file_path( 'inc/customizer/niche-blog-extra-options.php' );

	// Logo size, site title and tagline switches, header size and the 404 page.
	include get_theme_file_path( 'inc/customizer/niche-blog-header-404-options.php' );

	// Arrange every control into task-based categories.
	include get_theme_file_path( 'inc/customizer/niche-blog-organize.php' );

	// PRO options: replace their controls with a short note when the PRO plugin is not active.
	niche_blog_pro_lock_customizer( $wp_customize );

	// Remember theme option defaults for the reset control.
	global $niche_blog_reset_defaults;
	$niche_blog_reset_defaults = array();

	foreach ( $wp_customize->controls() as $niche_blog_control ) {
		$niche_blog_section = $wp_customize->get_section( $niche_blog_control->section );

		if ( ! $niche_blog_section || 'theme_option_panel' !== $niche_blog_section->panel ) {
			continue;
		}

		foreach ( $niche_blog_control->settings as $niche_blog_setting ) {
			if ( 'theme_mod' === $niche_blog_setting->type ) {
				$niche_blog_reset_defaults[ $niche_blog_setting->id ] = $niche_blog_setting->default;
			}
		}
	}

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial( 'blogname', array(
			'selector'        => '.site-title a',
			'render_callback' => 'niche_blog_customize_partial_blogname',
		) );
		$wp_customize->selective_refresh->add_partial( 'blogdescription', array(
			'selector'        => '.site-identity-description',
			'render_callback' => 'niche_blog_customize_partial_blogdescription',
		) );
	}
}
add_action( 'customize_register', 'niche_blog_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function niche_blog_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function niche_blog_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Enqueue Customizer controls for color profile presets.
 *
 * @return void
 */
function niche_blog_customize_controls_js() {
	$palette = niche_blog_color_profile_palette( get_theme_mod( 'color_profile', 'default' ) );

	wp_enqueue_style(
		'niche-blog-customizer-ui',
		get_theme_file_uri( 'assets/css/customizer.css' ),
		array( 'customize-controls' ),
		niche_blog_asset_version( 'assets/css/customizer.css' )
	);

	wp_add_inline_style(
		'niche-blog-customizer-ui',
		':root{--nb-admin-accent:' . sanitize_hex_color( $palette['light']['accent'] ) . ';}'
	);

	wp_enqueue_script(
		'niche-blog-customizer-controls',
		get_theme_file_uri( 'assets/js/customizer-controls.js' ),
		array( 'customize-controls', 'jquery-ui-sortable' ),
		niche_blog_asset_version( 'assets/js/customizer-controls.js' ),
		true
	);

	wp_enqueue_script(
		'niche-blog-customizer-field-reset',
		get_theme_file_uri( 'assets/js/customizer-field-reset.js' ),
		array( 'customize-controls' ),
		niche_blog_asset_version( 'assets/js/customizer-field-reset.js' ),
		true
	);

	// The Customizer does not export default values, so hand them to the reset icons.
	global $wp_customize;

	$niche_blog_defaults = array();

	if ( $wp_customize instanceof WP_Customize_Manager ) {
		foreach ( $wp_customize->settings() as $niche_blog_setting ) {
			if ( null !== $niche_blog_setting->default ) {
				$niche_blog_defaults[ $niche_blog_setting->id ] = $niche_blog_setting->default;
			}
		}
	}

	wp_localize_script(
		'niche-blog-customizer-field-reset',
		'nicheBlogFieldReset',
		array(
			'label'    => __( 'Reset', 'niche-blog' ),
			'title'    => __( 'Reset to the default value', 'niche-blog' ),
			'defaults' => $niche_blog_defaults,
		)
	);

	$profiles = array();

	foreach ( niche_blog_color_profiles() as $slug => $profile ) {
		$profiles[ $slug ] = array(
			'label' => $profile['label'],
			'light' => $profile['light'],
		);
	}

	// Info popups: what each visual option does, and why you would use it.
	require_once get_theme_file_path( 'inc/option-help.php' );

	wp_localize_script(
		'niche-blog-customizer-controls',
		'nicheBlogHelp',
		array(
			'items' => niche_blog_get_option_help_data(),
			'i18n'  => array(
				'open'  => __( 'About this option', 'niche-blog' ),
				'close' => __( 'Close', 'niche-blog' ),
				'what'  => __( 'What it does', 'niche-blog' ),
				'why'   => __( 'Why use it', 'niche-blog' ),
				'zoom'  => __( 'Click the image to enlarge', 'niche-blog' ),
			),
		)
	);

	// Controls that belong to PRO get a small PRO badge, so it is clear which options are PRO.
	$niche_blog_pro_ids = niche_blog_pro_custom_color_ids();

	foreach ( niche_blog_pro_lock_groups() as $niche_blog_pro_group ) {
		$niche_blog_pro_ids = array_merge( $niche_blog_pro_ids, array_keys( $niche_blog_pro_group['settings'] ) );
	}

	wp_localize_script(
		'niche-blog-customizer-controls',
		'nicheBlogPro',
		array(
			'active'   => defined( 'NICHE_BLOG_PRO_VERSION' ),
			'ids'      => array_values( array_unique( $niche_blog_pro_ids ) ),
			'prefixes' => array( 'niche_blog_pro_', 'nbp_heading_' ),
			'sections' => array( 'nb_section_layout' ),
			'label'    => __( 'PRO', 'niche-blog' ),
			'title'    => __( 'This option is part of Niche Blog PRO', 'niche-blog' ),
		)
	);

	global $niche_blog_reset_defaults;
	$niche_blog_reset_settings = is_array( $niche_blog_reset_defaults ) ? $niche_blog_reset_defaults : array();

	wp_localize_script(
		'niche-blog-customizer-controls',
		'nicheBlogColorProfiles',
		array(
			'profiles' => $profiles,
			'reset'    => $niche_blog_reset_settings,
			'strings'  => array(
				'resetConfirm' => __( 'Reset all Niche Blog options to their defaults?', 'niche-blog' ),
				'resetDone'    => __( 'Settings reset. Click Save & Publish to apply.', 'niche-blog' ),
			),
			'map'      => array(
				'accent'  => 'design_accent',
				'bg'      => 'color_bg',
				'bg_soft' => 'color_bg_soft',
				'text'    => 'color_text',
				'muted'   => 'color_muted',
				'border'  => 'color_border',
				'card'    => 'color_card',
			),
		)
	);
}
add_action( 'customize_controls_enqueue_scripts', 'niche_blog_customize_controls_js' );

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function niche_blog_customize_preview_js() {
	wp_enqueue_script( 'niche-blog-customizer', get_theme_file_uri( 'assets/js/customizer.js' ), array( 'customize-preview' ), niche_blog_asset_version( 'assets/js/customizer.js' ), true );
}
add_action( 'customize_preview_init', 'niche_blog_customize_preview_js' );


/**
 * Hide the core Colors, Header Image and Background Image sections.
 *
 * The theme has its own color profiles and header options in Niche Blog
 * Options, so these core sections only add clutter. Values that were saved
 * earlier keep working on the front end.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function niche_blog_remove_core_sections( $wp_customize ) {
	foreach ( array( 'colors', 'header_image', 'background_image' ) as $section ) {
		$wp_customize->remove_section( $section );
	}
}
add_action( 'customize_register', 'niche_blog_remove_core_sections', 999 );
