<?php
/**
 * Arrange every Niche Blog Customizer control into task-based categories.
 *
 * Runs after all options are registered, so each control keeps its original
 * setting and only changes the section it is shown in.
 *
 * @package niche_blog
 */

/**
 * Add a display-only heading that groups the controls below it.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param string               $id           Heading id.
 * @param string               $section      Section id.
 * @param array                $data         Icon, label and description.
 * @return void
 */
if ( ! function_exists( 'niche_blog_organize_heading' ) ) {
	function niche_blog_organize_heading( $wp_customize, $id, $section, $data ) {
		if ( $wp_customize->get_control( $id ) ) {
			return;
		}

		$wp_customize->add_setting( $id, array( 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control(
			new Niche_Blog_Heading_Control(
				$wp_customize,
				$id,
				array(
					'label'       => $data[1],
					'description' => isset( $data[2] ) ? $data[2] : '',
					'icon'        => $data[0],
					'section'     => $section,
					'settings'    => array(),
				)
			)
		);
	}
}

/*
 * Every section of Niche Blog Options, in menu order. An entry in "controls" is a
 * control id, or an array( icon, label, description ) for a heading that groups
 * the controls after it. PRO options are added after these by the PRO plugin.
 */
$niche_blog_layout = array(
	'section_appearance'      => array(
		'priority'    => 4,
		'title'       => __( 'Colors & Design', 'niche-blog' ),
		'description' => __( 'Color profile, custom palette, corner radius, skin and text size.', 'niche-blog' ),
		'controls'    => array(
			array( 'dashicons-art', __( 'Color profile', 'niche-blog' ), __( 'Start from a ready-made palette.', 'niche-blog' ) ),
			'color_profile',
			array( 'dashicons-admin-appearance', __( 'Custom colors', 'niche-blog' ), __( 'Fine-tune every color of the site.', 'niche-blog' ) ),
			'design_accent',
			'color_bg',
			'color_bg_soft',
			'color_text',
			'color_muted',
			'color_border',
			'color_card',
			array( 'dashicons-editor-textcolor', __( 'Style and text', 'niche-blog' ), __( 'Skin, rounded corners and body text size.', 'niche-blog' ) ),
			'design_skin',
			'design_radius',
			'design_font_scale',
		),
	),
	'section_header_settings' => array(
		'priority'    => 10,
		'title'       => __( 'Header & Navigation', 'niche-blog' ),
		'description' => __( 'Header layout, sticky header, search panel and the dark mode switch.', 'niche-blog' ),
		'controls'    => array(
			array( 'dashicons-align-wide', __( 'Layout', 'niche-blog' ), __( 'How the logo, menu and icons are arranged.', 'niche-blog' ) ),
			'header_layout',
			'header_size',
			array( 'dashicons-admin-generic', __( 'Behavior', 'niche-blog' ), __( 'What the header does while visitors browse.', 'niche-blog' ) ),
			'sticky_header',
			'header_shrink_on_scroll',
			'header_search',
			'dark_mode_toggle',
		),
	),
	'nb_section_layout'       => array(
		'priority'    => 14,
		'title'       => __( 'Page Layout & Sidebars', 'niche-blog' ),
		'description' => __( 'Content width, the container style of each page type and the sidebar position.', 'niche-blog' ),
		'controls'    => array(
			array( 'dashicons-editor-expand', __( 'Content width', 'niche-blog' ), __( 'How wide the main content area can grow.', 'niche-blog' ) ),
			'design_container_width',
			'page_container_width',
			array( 'dashicons-layout', __( 'Layout for each page type', 'niche-blog' ), __( 'Give the blog, posts, archives and pages their own container style.', 'niche-blog' ) ),
			'container_width_blog',
			'container_width_single',
			'container_width_archive',
			'container_width_page',
			array( 'dashicons-align-pull-right', __( 'Sidebars', 'niche-blog' ), __( 'Where the sidebar sits on each type of page.', 'niche-blog' ) ),
			'blog_sidebar',
			'single_post_sidebar',
			'archive_sidebar',
			'page_sidebar',
		),
	),
	'nb_section_archives'     => array(
		'priority'    => 18,
		'title'       => __( 'Blog & Archives', 'niche-blog' ),
		'description' => __( 'Layout, columns, excerpts and meta for the blog page, categories, tags, authors and search.', 'niche-blog' ),
		'controls'    => array(
			array( 'dashicons-grid-view', __( 'Layout', 'niche-blog' ), __( 'List or grid, and the number of columns.', 'niche-blog' ) ),
			'blog_layout',
			'blog_grid_columns',
			'archive_grid_columns',
			array( 'dashicons-text-page', __( 'Excerpt', 'niche-blog' ), __( 'The short text shown for each post.', 'niche-blog' ) ),
			'excerpt_length',
			'excerpt_more_text',
			array( 'dashicons-tag', __( 'Meta and badges', 'niche-blog' ), __( 'Dates, categories and the category badge.', 'niche-blog' ) ),
			'hide_posted_on',
			'hide_entry_meta',
			'hide_cat_links',
			'category_badge_style',
			'category_badge_radius',
			'category_badge_size',
			'category_badge_uppercase',
			array( 'dashicons-admin-appearance', __( 'Card style and motion', 'niche-blog' ), __( 'Title and meta blocks, hover and reveal effects.', 'niche-blog' ) ),
			'nb_style_entry_title',
			'nb_style_entry_meta',
			'hover_effects',
			'scroll_reveal',
		),
	),
	'nb_section_single'       => array(
		'priority'    => 22,
		'title'       => __( 'Single Posts', 'niche-blog' ),
		'description' => __( 'What readers see on an individual post: the title block, reading time, author box, related posts and sharing.', 'niche-blog' ),
		'controls'    => array(
			array( 'dashicons-format-image', __( 'Featured image', 'niche-blog' ), __( 'How the title block sits under the image.', 'niche-blog' ) ),
			'single_title_image',
			array( 'dashicons-admin-post', __( 'Post details and boxes', 'niche-blog' ), __( 'Extra information shown with each post.', 'niche-blog' ) ),
			'show_reading_time',
			'show_updated_date',
			'show_author_box',
			'show_related_posts',
			'show_share_buttons',
		),
	),
	'nb_section_images'       => array(
		'priority'    => 26,
		'title'       => __( 'Images', 'niche-blog' ),
		'description' => __( 'Shape, corners and loading for the images on your site.', 'niche-blog' ),
		'controls'    => array(),
	),
	'nb_section_buttons'      => array(
		'priority'    => 27,
		'title'       => __( 'Buttons', 'niche-blog' ),
		'description' => __( 'One look for every button: filled and outlined buttons in posts and pages, forms, comments and search share the same shape, size and text style.', 'niche-blog' ),
		'controls'    => array(),
	),
	'section_announcement'    => array(
		'priority'    => 34,
		'title'       => __( 'Announcement Bar', 'niche-blog' ),
		'description' => __( 'A dismissible message above the header.', 'niche-blog' ),
		'controls'    => array(),
	),
	'section_content_extras'  => array(
		'priority'    => 38,
		'title'       => __( 'Content & Links', 'niche-blog' ),
		'description' => __( 'Heading anchors, outbound link behavior and the back-to-top button.', 'niche-blog' ),
		'controls'    => array(
			array( 'dashicons-admin-links', __( 'Links', 'niche-blog' ), __( 'Anchors on headings and how outside links open.', 'niche-blog' ) ),
			'heading_anchors',
			'ext_links_new_tab',
			'ext_links_nofollow',
			array( 'dashicons-arrow-up-alt', __( 'Back to top', 'niche-blog' ), __( 'A floating button for long pages.', 'niche-blog' ) ),
			'show_back_to_top',
		),
	),
	'social'                  => array(
		'priority'    => 42,
		'title'       => __( 'Social Links', 'niche-blog' ),
		'description' => __( 'Profile URLs shown as icons in the header. Drag a field by its handle, or use the arrows, to change the order of the icons.', 'niche-blog' ),
		'controls'    => array(),
	),
	'section_seo_ai'          => array(
		'priority'    => 46,
		'title'       => __( 'SEO & Structured Data', 'niche-blog' ),
		'description' => __( 'Structured data and social cards. Paused automatically when an SEO plugin is active.', 'niche-blog' ),
		'controls'    => array(),
	),
	'section_404'             => array(
		'priority'    => 50,
		'title'       => __( '404 Page', 'niche-blog' ),
		'description' => __( 'The page visitors see when a link is broken.', 'niche-blog' ),
		'controls'    => array(),
	),
	'panel_performance'       => array(
		'priority'    => 54,
		'title'       => __( 'Performance', 'niche-blog' ),
		'description' => __( 'Switches that make pages smaller and faster.', 'niche-blog' ),
		'controls'    => array(),
	),
);

foreach ( $niche_blog_layout as $niche_blog_section_id => $niche_blog_data ) {
	$niche_blog_section = $wp_customize->get_section( $niche_blog_section_id );

	if ( ! $niche_blog_section ) {
		$wp_customize->add_section(
			$niche_blog_section_id,
			array(
				'title' => $niche_blog_data['title'],
				'panel' => 'theme_option_panel',
			)
		);
		$niche_blog_section = $wp_customize->get_section( $niche_blog_section_id );
	}

	$niche_blog_section->panel       = 'theme_option_panel';
	$niche_blog_section->priority    = $niche_blog_data['priority'];
	$niche_blog_section->title       = $niche_blog_data['title'];
	$niche_blog_section->description = $niche_blog_data['description'];

	$niche_blog_order = 10;

	foreach ( $niche_blog_data['controls'] as $niche_blog_control_id ) {
		if ( is_array( $niche_blog_control_id ) ) {
			$niche_blog_heading_id = 'org_h_' . $niche_blog_section_id . '_' . $niche_blog_order;

			niche_blog_organize_heading( $wp_customize, $niche_blog_heading_id, $niche_blog_section_id, $niche_blog_control_id );
			$niche_blog_control_id = $niche_blog_heading_id;
		}

		$niche_blog_control = $wp_customize->get_control( $niche_blog_control_id );

		if ( $niche_blog_control ) {
			$niche_blog_control->section  = $niche_blog_section_id;
			$niche_blog_control->priority = $niche_blog_order;
			$niche_blog_order            += 10;
		}
	}
}

// Remove sections that no longer hold any control.
foreach ( array( 'section_content_settings', 'section_sidebar' ) as $niche_blog_old_section ) {
	$niche_blog_empty = true;

	foreach ( $wp_customize->controls() as $niche_blog_control ) {
		if ( $niche_blog_old_section === $niche_blog_control->section ) {
			$niche_blog_empty = false;
			break;
		}
	}

	if ( $niche_blog_empty ) {
		$wp_customize->remove_section( $niche_blog_old_section );
	}
}

// Reset stays last, outside the panel.
$niche_blog_reset = $wp_customize->get_section( 'section_reset_settings' );

if ( $niche_blog_reset ) {
	$niche_blog_reset->priority = 200;
}
