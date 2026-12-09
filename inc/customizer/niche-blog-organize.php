<?php
/**
 * Arrange every Niche Blog Customizer control into task-based categories.
 *
 * Runs after all options are registered, so each control keeps its original
 * setting and only changes the section it is shown in.
 *
 * @package niche_blog
 */

$niche_blog_layout = array(
	'section_appearance'      => array(
		'priority'    => 4,
		'title'       => __( 'Colors & Design', 'niche-blog' ),
		'description' => __( 'Color profiles, custom palette, skin, corner radius, site width and text size.', 'niche-blog' ),
		'controls'    => array(),
	),
	'section_header_settings' => array(
		'priority'    => 10,
		'title'       => __( 'Header & Navigation', 'niche-blog' ),
		'description' => __( 'Header layout, sticky header, search panel and the dark mode switch.', 'niche-blog' ),
		'controls'    => array( 'header_layout', 'sticky_header', 'header_search', 'dark_mode_toggle' ),
	),
	'nb_section_archives'     => array(
		'priority'    => 15,
		'title'       => __( 'Blog & Archives', 'niche-blog' ),
		'description' => __( 'Layout, columns, excerpts and meta for the blog page, categories, tags, authors and search.', 'niche-blog' ),
		'controls'    => array( 'blog_layout', 'blog_grid_columns', 'archive_grid_columns', 'excerpt_length', 'excerpt_more_text', 'hide_cat_links', 'category_badge_style', 'category_badge_radius', 'category_badge_size', 'category_badge_uppercase', 'hide_posted_on', 'hide_entry_meta', 'nb_style_entry_title', 'nb_style_entry_meta', 'scroll_reveal', 'hover_effects' ),
	),
	'nb_section_single'       => array(
		'priority'    => 20,
		'title'       => __( 'Single Posts', 'niche-blog' ),
		'description' => __( 'What readers see on an individual post: reading time, author box, related posts and sharing.', 'niche-blog' ),
		'controls'    => array( 'show_reading_time', 'show_updated_date', 'show_author_box', 'show_related_posts', 'show_share_buttons' ),
	),
	'nb_section_layout'       => array(
		'priority'    => 25,
		'title'       => __( 'Page Layout & Sidebars', 'niche-blog' ),
		'description' => __( 'Content width and the sidebar position for each type of page.', 'niche-blog' ),
		'controls'    => array( 'page_container_width', 'blog_sidebar', 'single_post_sidebar', 'archive_sidebar', 'page_sidebar' ),
	),
	'section_announcement'    => array(
		'priority'    => 30,
		'title'       => __( 'Announcement Bar', 'niche-blog' ),
		'description' => __( 'A dismissible message above the header.', 'niche-blog' ),
		'controls'    => array(),
	),
	'section_content_extras'  => array(
		'priority'    => 35,
		'title'       => __( 'Content & Links', 'niche-blog' ),
		'description' => __( 'Heading anchors, outbound link behavior and the back-to-top button.', 'niche-blog' ),
		'controls'    => array(),
	),
	'section_seo_ai'          => array(
		'priority'    => 40,
		'title'       => __( 'SEO & Structured Data', 'niche-blog' ),
		'description' => __( 'Structured data and social cards. Paused automatically when an SEO plugin is active.', 'niche-blog' ),
		'controls'    => array(),
	),
	'social'                  => array(
		'priority'    => 45,
		'title'       => __( 'Social Links', 'niche-blog' ),
		'description' => __( 'Profile URLs shown as icons in the header. Drag a field by its handle, or use the arrows, to change the order of the icons.', 'niche-blog' ),
		'controls'    => array(),
	),
	'panel_performance'       => array(
		'priority'    => 50,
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
