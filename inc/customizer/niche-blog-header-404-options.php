<?php
/**
 * Customizer: logo size, site title and tagline, header size, and the 404 page.
 *
 * Included from niche_blog_customize_register() after the other option files.
 *
 * @package niche_blog
 *
 * @var WP_Customize_Manager $wp_customize Customizer object.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Site identity: logo size and separate title / tagline switches
 * ---------------------------------------------------------------------- */

// Core has one combined "Display Site Title and Tagline" checkbox. Replace it with two separate switches.
$wp_customize->remove_control( 'display_header_text' );

/**
 * Describe the uploaded logo so the size controls can show real details.
 *
 * @return string
 */
if ( ! function_exists( 'niche_blog_logo_details_text' ) ) :
function niche_blog_logo_details_text() {
	$logo_id = absint( get_theme_mod( 'custom_logo' ) );
	$text    = __( 'Sets how wide your logo is shown. Height follows automatically so the logo is never stretched.', 'niche-blog' );

	if ( ! $logo_id ) {
		return $text . ' ' . __( 'Upload a logo above to see its details here.', 'niche-blog' );
	}

	$meta = wp_get_attachment_metadata( $logo_id );
	$mime = get_post_mime_type( $logo_id );
	$path = get_attached_file( $logo_id );
	$kb   = ( $path && file_exists( $path ) ) ? size_format( (int) filesize( $path ), 1 ) : '';

	if ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
		$width  = (int) $meta['width'];
		$height = (int) $meta['height'];
		$type   = $mime ? strtoupper( preg_replace( '#^image/#', '', $mime ) ) : '';
		$type   = 'SVG+XML' === $type ? 'SVG' : $type;

		$text .= ' ' . sprintf(
			/* translators: 1: width in pixels, 2: height in pixels, 3: file type, 4: file size. */
			__( 'Current logo: %1$d x %2$d px, %3$s, %4$s.', 'niche-blog' ),
			$width,
			$height,
			$type,
			$kb ? $kb : __( 'size unknown', 'niche-blog' )
		);
		$text .= ' ' . sprintf(
			/* translators: %d: recommended minimum width in pixels. */
			__( 'For sharp images on high-density screens, upload a logo at least twice as wide as the size you choose (%d px or more for a 100 px logo, for example).', 'niche-blog' ),
			200
		);
	} elseif ( 'image/svg+xml' === $mime ) {
		$text .= ' ' . __( 'Current logo: SVG (scales to any size without losing sharpness).', 'niche-blog' );
	}

	return $text;
}
endif;

$niche_blog_logo_sliders = array(
	'logo_width'        => array( __( 'Logo width on desktop', 'niche-blog' ), niche_blog_logo_details_text() . ' ' . __( 'Auto keeps the theme default.', 'niche-blog' ), 600, 8.1 ),
	'logo_width_mobile' => array( __( 'Logo width on mobile', 'niche-blog' ), __( 'Used on screens up to 768 px wide. Auto uses the desktop size, shrunk to fit.', 'niche-blog' ), 400, 8.3 ),
);

foreach ( $niche_blog_logo_sliders as $niche_blog_logo_id => $niche_blog_logo_slider ) {
	$wp_customize->add_setting(
		$niche_blog_logo_id,
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new Niche_Blog_Slider_Control(
			$wp_customize,
			$niche_blog_logo_id,
			array(
				'label'       => $niche_blog_logo_slider[0],
				'description' => $niche_blog_logo_slider[1],
				'section'     => 'title_tagline',
				'priority'    => $niche_blog_logo_slider[3],
				'input_attrs' => array(
					'min'  => 0,
					'max'  => $niche_blog_logo_slider[2],
					'step' => 5,
				),
			)
		)
	);
}

$wp_customize->add_setting(
	'show_site_title',
	array(
		'default'           => true,
		'sanitize_callback' => 'niche_blog_sanitize_checkbox',
	)
);
$wp_customize->add_control(
	'show_site_title',
	array(
		'label'       => __( 'Display Site Title', 'niche-blog' ),
		'description' => __( 'When off, the title stays in the page for screen readers and search engines but is not shown.', 'niche-blog' ),
		'section'     => 'title_tagline',
		'type'        => 'checkbox',
		'priority'    => 25,
	)
);

$wp_customize->add_setting(
	'show_tagline',
	array(
		'default'           => true,
		'sanitize_callback' => 'niche_blog_sanitize_checkbox',
	)
);
$wp_customize->add_control(
	'show_tagline',
	array(
		'label'    => __( 'Display Tagline', 'niche-blog' ),
		'section'  => 'title_tagline',
		'type'     => 'checkbox',
		'priority' => 26,
	)
);

/* -------------------------------------------------------------------------
 * Site identity: grouped layout with branding, title and tagline options
 * ---------------------------------------------------------------------- */

$niche_blog_identity_headings = array(
	'identity_heading_logo'  => array( 'dashicons-format-image', __( 'Logo', 'niche-blog' ), __( 'Upload your logo and choose how large it appears.', 'niche-blog' ), 5 ),
	'identity_heading_text'  => array( 'dashicons-editor-textcolor', __( 'Site title and tagline', 'niche-blog' ), __( 'The name and short description shown in the header.', 'niche-blog' ), 15 ),
	'identity_heading_icon'  => array( 'dashicons-admin-site-alt3', __( 'Browser tab icon', 'niche-blog' ), __( 'The small icon shown in browser tabs and bookmarks.', 'niche-blog' ), 30 ),
);

foreach ( $niche_blog_identity_headings as $niche_blog_heading_id => $niche_blog_heading ) {
	$wp_customize->add_setting( $niche_blog_heading_id, array( 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		new Niche_Blog_Heading_Control(
			$wp_customize,
			$niche_blog_heading_id,
			array(
				'label'       => $niche_blog_heading[1],
				'description' => $niche_blog_heading[2],
				'icon'        => $niche_blog_heading[0],
				'section'     => 'title_tagline',
				'settings'    => array(),
				'priority'    => $niche_blog_heading[3],
			)
		)
	);
}

// Logo and logo layout.
$wp_customize->add_setting(
	'branding_layout',
	array(
		'default'           => 'stacked',
		'sanitize_callback' => 'niche_blog_sanitize_select',
	)
);
$wp_customize->add_control(
	'branding_layout',
	array(
		'label'       => __( 'Logo and title layout', 'niche-blog' ),
		'description' => __( 'Show the title below the logo, or next to it on the same line.', 'niche-blog' ),
		'section'     => 'title_tagline',
		'type'        => 'radio',
		'priority'    => 10,
		'choices'     => array(
			'stacked' => __( 'Title below the logo', 'niche-blog' ),
			'inline'  => __( 'Title next to the logo', 'niche-blog' ),
		),
	)
);

// Logo for dark mode.
$wp_customize->add_setting( 'logo_dark', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
$wp_customize->add_control(
	new WP_Customize_Media_Control(
		$wp_customize,
		'logo_dark',
		array(
			'label'       => __( 'Logo for dark mode', 'niche-blog' ),
			'description' => __( 'Optional. Shown instead of the main logo when a visitor switches to dark mode, so a dark logo does not disappear on a dark header.', 'niche-blog' ),
			'section'     => 'title_tagline',
			'mime_type'   => 'image',
			'priority'    => 6,
		)
	)
);

// Logo corners.
$wp_customize->add_setting( 'logo_radius', array( 'default' => 'none', 'sanitize_callback' => 'niche_blog_sanitize_select' ) );
$wp_customize->add_control(
	'logo_radius',
	array(
		'label'    => __( 'Logo corners', 'niche-blog' ),
		'section'  => 'title_tagline',
		'type'     => 'select',
		'priority' => 9,
		'choices'  => array(
			'none'   => __( 'Square (no rounding)', 'niche-blog' ),
			'small'  => __( 'Slightly rounded', 'niche-blog' ),
			'medium' => __( 'Rounded', 'niche-blog' ),
			'circle' => __( 'Circle', 'niche-blog' ),
		),
	)
);

// Title style.
$wp_customize->add_setting( 'site_title_size', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
$wp_customize->add_control(
	new Niche_Blog_Slider_Control(
		$wp_customize,
		'site_title_size',
		array(
			'label'       => __( 'Title size', 'niche-blog' ),
			'description' => __( 'Auto keeps the theme default (28 px).', 'niche-blog' ),
			'section'     => 'title_tagline',
			'priority'    => 18,
			'input_attrs' => array( 'min' => 0, 'max' => 72, 'step' => 1 ),
		)
	)
);

$wp_customize->add_setting( 'site_title_weight', array( 'default' => 'default', 'sanitize_callback' => 'niche_blog_sanitize_select' ) );
$wp_customize->add_control(
	'site_title_weight',
	array(
		'label'    => __( 'Title weight', 'niche-blog' ),
		'section'  => 'title_tagline',
		'type'     => 'select',
		'priority' => 19,
		'choices'  => array(
			'default' => __( 'Default', 'niche-blog' ),
			'400'     => __( 'Regular', 'niche-blog' ),
			'600'     => __( 'Semi-bold', 'niche-blog' ),
			'700'     => __( 'Bold', 'niche-blog' ),
			'800'     => __( 'Extra bold', 'niche-blog' ),
		),
	)
);

$wp_customize->add_setting( 'site_title_transform', array( 'default' => 'none', 'sanitize_callback' => 'niche_blog_sanitize_select' ) );
$wp_customize->add_control(
	'site_title_transform',
	array(
		'label'    => __( 'Title letter case', 'niche-blog' ),
		'section'  => 'title_tagline',
		'type'     => 'select',
		'priority' => 20,
		'choices'  => array(
			'none'       => __( 'As typed', 'niche-blog' ),
			'uppercase'  => __( 'UPPERCASE', 'niche-blog' ),
			'capitalize' => __( 'Capitalize Each Word', 'niche-blog' ),
		),
	)
);

// Tagline style.
$wp_customize->add_setting( 'tagline_size', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
$wp_customize->add_control(
	new Niche_Blog_Slider_Control(
		$wp_customize,
		'tagline_size',
		array(
			'label'       => __( 'Tagline size', 'niche-blog' ),
			'description' => __( 'Auto keeps the theme default.', 'niche-blog' ),
			'section'     => 'title_tagline',
			'priority'    => 24,
			'input_attrs' => array( 'min' => 0, 'max' => 28, 'step' => 1 ),
		)
	)
);

$wp_customize->add_setting( 'tagline_dashes', array( 'default' => false, 'sanitize_callback' => 'niche_blog_sanitize_checkbox' ) );
$wp_customize->add_control(
	'tagline_dashes',
	array(
		'label'       => __( 'Show dashes around the tagline', 'niche-blog' ),
		'description' => __( 'Adds a short line before and after the tagline on large screens.', 'niche-blog' ),
		'section'     => 'title_tagline',
		'type'        => 'checkbox',
		'priority'    => 23,
	)
);

$wp_customize->add_setting( 'tagline_hide_mobile', array( 'default' => false, 'sanitize_callback' => 'niche_blog_sanitize_checkbox' ) );
$wp_customize->add_control(
	'tagline_hide_mobile',
	array(
		'label'    => __( 'Hide the tagline on phones', 'niche-blog' ),
		'section'  => 'title_tagline',
		'type'     => 'checkbox',
		'priority' => 25,
	)
);

// Order the core and existing controls to match the groups above.
$niche_blog_identity_order = array(
	'custom_logo'       => 5.5,
	'logo_width'        => 7,
	'logo_width_mobile' => 8,
	'blogname'          => 16,
	'show_site_title'   => 17,
	'blogdescription'   => 21,
	'show_tagline'      => 22,
	'site_icon'         => 31,
);
foreach ( $niche_blog_identity_order as $niche_blog_control_id => $niche_blog_priority ) {
	$niche_blog_control = $wp_customize->get_control( $niche_blog_control_id );
	if ( $niche_blog_control ) {
		$niche_blog_control->priority = $niche_blog_priority;
	}
}
$niche_blog_tagline_control = $wp_customize->get_control( 'show_tagline' );
if ( $niche_blog_tagline_control ) {
	$niche_blog_tagline_control->label       = __( 'Display Tagline', 'niche-blog' );
	$niche_blog_tagline_control->description = __( 'When off, the tagline is hidden from visitors.', 'niche-blog' );
}

/* -------------------------------------------------------------------------
 * Header size
 * ---------------------------------------------------------------------- */
if ( defined( 'NICHE_BLOG_PRO_VERSION' ) ) {
	$wp_customize->add_setting(
		'header_size',
		array(
			'default'           => 'default',
			'sanitize_callback' => 'niche_blog_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'header_size',
		array(
			'label'       => __( 'Header Size', 'niche-blog' ),
			'description' => __( 'Make the logo area shorter so more of the page shows above the fold.', 'niche-blog' ),
			'section'     => 'section_header_settings',
			'type'        => 'radio',
			'priority'    => 60,
			'choices'     => array(
				'default' => __( 'Default', 'niche-blog' ),
				'compact' => __( 'Compact (smaller logo, title and spacing)', 'niche-blog' ),
				'slim'    => __( 'Slim (smallest, tagline hidden)', 'niche-blog' ),
			),
		)
	);
} else {
	// Header Size is a PRO option: it is covered by the combined note further down.
}

if ( defined( 'NICHE_BLOG_PRO_VERSION' ) ) {
	$wp_customize->add_setting(
		'header_shrink_on_scroll',
		array(
			'default'           => false,
			'sanitize_callback' => 'niche_blog_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'header_shrink_on_scroll',
		array(
			'label'       => __( 'Shrink the header when scrolling', 'niche-blog' ),
			'description' => __( 'Works with the sticky header. The header becomes slim once the visitor scrolls down.', 'niche-blog' ),
			'section'     => 'section_header_settings',
			'type'        => 'checkbox',
			'priority'    => 70,
		)
	);
} else {
	// Sticky Header and Shrink on scroll are PRO options: show a locked note in the free theme.
	$wp_customize->add_control(
		new Niche_Blog_Pro_Note_Control(
			$wp_customize,
			'sticky_header_pro_note',
			array(
				'label'       => __( 'Sticky Header, Shrink on Scroll and Header Size', 'niche-blog' ),
				'description' => __( 'Keep the header visible while readers scroll, shrink it to a slim bar once they do, and choose a Compact or Slim header size.', 'niche-blog' ),
				'section'     => 'section_header_settings',
				'settings'    => array(),
				'priority'    => 65,
			)
		)
	);
}

/* -------------------------------------------------------------------------
 * 404 page
 * ---------------------------------------------------------------------- */
$wp_customize->add_section(
	'section_404',
	array(
		'title'       => __( '404 Page', 'niche-blog' ),
		'description' => __( 'Design the page visitors see when a link is broken. To preview it, open a URL that does not exist on your site.', 'niche-blog' ),
		'panel'       => 'theme_option_panel',
		'priority'    => 42,
	)
);

$niche_blog_404_fields = array(
	'nf_404_layout'        => array( 'radio', 'centered', __( 'Layout', 'niche-blog' ), '', 'niche_blog_sanitize_select' ),
	'nf_404_style'         => array( 'radio', 'plain', __( 'Style', 'niche-blog' ), '', 'niche_blog_sanitize_select' ),
	'nf_404_show_code'     => array( 'checkbox', true, __( 'Show the large 404 number', 'niche-blog' ), '', 'niche_blog_sanitize_checkbox' ),
	'nf_404_title'         => array( 'text', '', __( 'Heading', 'niche-blog' ), __( 'Leave empty for the default text.', 'niche-blog' ), 'sanitize_text_field' ),
	'nf_404_message'       => array( 'textarea', '', __( 'Message', 'niche-blog' ), __( 'Leave empty for the default text.', 'niche-blog' ), 'sanitize_textarea_field' ),
	'nf_404_image'         => array( 'image', '', __( 'Illustration', 'niche-blog' ), __( 'Optional image shown above the heading.', 'niche-blog' ), 'esc_url_raw' ),
	'nf_404_show_search'   => array( 'checkbox', true, __( 'Show the search form', 'niche-blog' ), '', 'niche_blog_sanitize_checkbox' ),
	'nf_404_show_posts'    => array( 'checkbox', true, __( 'Show recent articles', 'niche-blog' ), '', 'niche_blog_sanitize_checkbox' ),
	'nf_404_posts_count'   => array( 'number', 6, __( 'Number of recent articles', 'niche-blog' ), __( 'Between 2 and 12.', 'niche-blog' ), 'absint' ),
	'nf_404_show_button'   => array( 'checkbox', false, __( 'Show a button', 'niche-blog' ), '', 'niche_blog_sanitize_checkbox' ),
	'nf_404_button_text'   => array( 'text', '', __( 'Button text', 'niche-blog' ), __( 'Leave empty for "Back to homepage".', 'niche-blog' ), 'sanitize_text_field' ),
	'nf_404_button_url'    => array( 'url', '', __( 'Button link', 'niche-blog' ), __( 'Leave empty to link to your homepage.', 'niche-blog' ), 'esc_url_raw' ),
);

$niche_blog_404_priority = 10;

foreach ( $niche_blog_404_fields as $niche_blog_404_id => $niche_blog_404_field ) {
	list( $niche_blog_404_type, $niche_blog_404_default, $niche_blog_404_label, $niche_blog_404_desc, $niche_blog_404_sanitize ) = $niche_blog_404_field;

	$wp_customize->add_setting(
		$niche_blog_404_id,
		array(
			'default'           => $niche_blog_404_default,
			'sanitize_callback' => $niche_blog_404_sanitize,
		)
	);

	$niche_blog_404_args = array(
		'label'       => $niche_blog_404_label,
		'description' => $niche_blog_404_desc,
		'section'     => 'section_404',
		'priority'    => $niche_blog_404_priority,
	);

	$niche_blog_404_priority += 10;

	if ( 'image' === $niche_blog_404_type ) {
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $niche_blog_404_id, $niche_blog_404_args ) );
		continue;
	}

	$niche_blog_404_args['type'] = $niche_blog_404_type;

	if ( 'nf_404_layout' === $niche_blog_404_id ) {
		$niche_blog_404_args['choices'] = array(
			'centered' => __( 'Centered', 'niche-blog' ),
			'left'     => __( 'Left aligned', 'niche-blog' ),
		);
	}

	if ( 'nf_404_style' === $niche_blog_404_id ) {
		$niche_blog_404_args['choices'] = array(
			'plain' => __( 'Plain', 'niche-blog' ),
			'card'  => __( 'Boxed card', 'niche-blog' ),
		);
	}

	if ( 'nf_404_posts_count' === $niche_blog_404_id ) {
		$niche_blog_404_args['input_attrs'] = array(
			'min'  => 2,
			'max'  => 12,
			'step' => 1,
		);
	}

	$wp_customize->add_control( $niche_blog_404_id, $niche_blog_404_args );
}
