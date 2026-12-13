<?php
/**
 * Options that belong to Niche Blog PRO.
 *
 * Without the PRO plugin these options keep a fixed value (their default, or off) and their
 * Customizer controls are replaced by a short note. Saved values stay in the database and apply
 * again as soon as the PRO plugin is active.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Groups of PRO options.
 *
 * Groups with 'remove' set hide their whole section in the free theme. Each other group has a note label and description (shown in the free Customizer), and the setting ids
 * with the value the free theme uses instead of the saved one.
 *
 * @return array
 */
function niche_blog_pro_lock_groups() {
	$groups = array(
		'announcement' => array(
			'remove'   => true,
			'label'    => __( 'Announcement Bar', 'niche-blog' ),
			'text'     => __( 'Show a message bar above the header with an optional link that visitors can dismiss.', 'niche-blog' ),
			'settings' => array(
				'ab_enabled'     => false,
				'ab_text'        => '',
				'ab_link_text'   => '',
				'ab_link_url'    => '',
				'ab_dismissible' => true,
			),
		),
		'blog_styles'  => array(
			'label'    => __( 'Animations and Card Styles', 'niche-blog' ),
			'text'     => __( 'Scroll reveal animations, hover effects, category badge styling and separate title and meta styles.', 'niche-blog' ),
			'settings' => array(
				'scroll_reveal'            => false,
				'hover_effects'            => false,
				'category_badge_style'     => 'soft',
				'category_badge_radius'    => 20,
				'category_badge_size'      => 12,
				'category_badge_uppercase' => true,
				'nb_style_entry_title'     => true,
				'nb_style_entry_meta'      => true,
			),
		),
		'single'       => array(
			'label'    => __( 'Author Box, Related Posts and Share Buttons', 'niche-blog' ),
			'text'     => __( 'Keep readers on your site with an author box, related posts and social share buttons under each post.', 'niche-blog' ),
			'settings' => array(
				'show_author_box'    => false,
				'show_related_posts' => false,
				'show_share_buttons' => false,
			),
		),
		'back_to_top'  => array(
			'label'    => __( 'Back-to-top Button', 'niche-blog' ),
			'text'     => __( 'A floating button that takes readers back to the top of long pages.', 'niche-blog' ),
			'settings' => array(
				'show_back_to_top' => false,
			),
		),
		'layout'       => array(
			'remove'   => true,
			'label'    => __( 'Page Layout and Sidebars', 'niche-blog' ),
			'text'     => __( 'Set the maximum content width, the container style of each page type and the sidebar position. The free theme uses a 1200 px content width.', 'niche-blog' ),
			'settings' => array(
				'design_container_width'  => 1200,
				'page_container_width'    => 'default',
				'container_width_blog'    => 'inherit',
				'container_width_single'  => 'inherit',
				'container_width_archive' => 'inherit',
				'container_width_page'    => 'inherit',
				'blog_sidebar'            => 'no-sidebar',
				'single_post_sidebar'     => 'right-sidebar',
				'archive_sidebar'         => 'right-sidebar',
				'page_sidebar'            => 'right-sidebar',
			),
		),
		'performance'  => array(
			'label'    => __( 'Advanced Speed Options', 'niche-blog' ),
			'text'     => __( 'Instant page navigation, local Google Fonts, CSS preload and the optimized group block.', 'niche-blog' ),
			'settings' => array(
				'perf_instant_navigation' => false,
				'perf_local_fonts'        => true,
				'perf_css_preload'        => false,
				'perf_optimized_group'    => false,
			),
		),
		'images'       => array(
			'label'    => __( 'Image Extras', 'niche-blog' ),
			'text'     => __( 'Photo 3:2, classic 4:3 and original-proportions image shapes, the single post image shape, lazy load control, lightbox, image hover zoom and automatic WebP or AVIF conversion.', 'niche-blog' ),
			'settings' => array(
				'perf_lazy_load' => true,
				'perf_lightbox'  => false,
			),
		),
		'error_404'    => array(
			'remove'   => true,
			'label'    => __( '404 Page Designer', 'niche-blog' ),
			'text'     => __( 'Design the not-found page: layout, style, heading, message, illustration, search form, recent articles and a button.', 'niche-blog' ),
			'settings' => array(
				'nf_404_layout'      => 'centered',
				'nf_404_style'       => 'plain',
				'nf_404_show_code'   => true,
				'nf_404_title'       => '',
				'nf_404_message'     => '',
				'nf_404_image'       => '',
				'nf_404_show_search' => true,
				'nf_404_show_posts'  => true,
				'nf_404_posts_count' => 6,
				'nf_404_show_button' => false,
				'nf_404_button_text' => '',
				'nf_404_button_url'  => '',
			),
		),
		'custom_color' => array(
			'label'    => __( 'Custom Colors and Corner Radius', 'niche-blog' ),
			'text'     => __( 'Pick your own accent, background, text and border colors, and set the corner radius.', 'niche-blog' ),
			'settings' => array(
				'design_radius' => 14,
			),
		),
	);

	/**
	 * Filter the PRO option groups.
	 *
	 * @param array $groups Groups.
	 */
	return apply_filters( 'niche_blog_pro_lock_groups', $groups );
}

/**
 * Setting ids of the custom palette (locked with the Custom color profile).
 *
 * @return array
 */
function niche_blog_pro_custom_color_ids() {
	return array( 'design_accent', 'color_bg', 'color_bg_soft', 'color_text', 'color_muted', 'color_border', 'color_card' );
}

/**
 * Apply the locked values on the front end and in the Customizer preview.
 *
 * @return void
 */
function niche_blog_pro_apply_locks() {
	if ( defined( 'NICHE_BLOG_PRO_VERSION' ) ) {
		return;
	}

	foreach ( niche_blog_pro_lock_groups() as $group ) {
		foreach ( $group['settings'] as $id => $locked ) {
			add_filter(
				'theme_mod_' . $id,
				static function () use ( $locked ) {
					return $locked;
				}
			);
		}
	}

	// The Custom color profile is a PRO option; the default profile is used instead.
	add_filter(
		'theme_mod_color_profile',
		static function ( $value ) {
			return 'custom' === $value ? 'default' : $value;
		}
	);
}
add_action( 'after_setup_theme', 'niche_blog_pro_apply_locks', 20 );

/**
 * Replace the PRO controls in the Customizer with one note per group.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function niche_blog_pro_lock_customizer( $wp_customize ) {
	if ( defined( 'NICHE_BLOG_PRO_VERSION' ) ) {
		return;
	}

	foreach ( niche_blog_pro_lock_groups() as $slug => $group ) {
		$ids = array_keys( $group['settings'] );

		if ( 'custom_color' === $slug ) {
			$ids = array_merge( $ids, niche_blog_pro_custom_color_ids() );
		}

		$section  = '';
		$priority = 0;

		foreach ( $ids as $id ) {
			$control = $wp_customize->get_control( $id );

			if ( ! $control ) {
				continue;
			}

			if ( '' === $section ) {
				$section  = $control->section;
				$priority = $control->priority;
			}

			$wp_customize->remove_control( $id );
		}

		if ( '' === $section ) {
			continue;
		}

		// Whole sections that only hold PRO options are not shown at all in the free theme.
		if ( ! empty( $group['remove'] ) ) {
			$wp_customize->remove_section( $section );
			continue;
		}

		$wp_customize->add_control(
			new Niche_Blog_Pro_Note_Control(
				$wp_customize,
				'nb_pro_lock_' . $slug,
				array(
					'label'       => $group['label'],
					'description' => $group['text'],
					'section'     => $section,
					'settings'    => array(),
					'priority'    => $priority,
				)
			)
		);
	}

	// Per page type button styles exist only in the PRO plugin, so the note is added by hand.
	if ( $wp_customize->get_section( 'nb_section_buttons' ) ) {
		$wp_customize->add_control(
			new Niche_Blog_Pro_Note_Control(
				$wp_customize,
				'nb_pro_lock_button_styles',
				array(
					'label'       => __( 'Button Style per Page Type', 'niche-blog' ),
					'description' => __( 'Choose filled or outlined buttons separately for the homepage, archives, single posts and pages.', 'niche-blog' ),
					'section'     => 'nb_section_buttons',
					'settings'    => array(),
					'priority'    => 8,
				)
			)
		);
	}

	// The Custom tile of the color profile list is a PRO option too.
	$profile = $wp_customize->get_control( 'color_profile' );

	if ( $profile && isset( $profile->choices['custom'] ) ) {
		unset( $profile->choices['custom'] );
	}

	niche_blog_prune_empty_headings( $wp_customize );
}

/**
 * Remove group headings that no longer have an option under them.
 *
 * In the free theme the PRO options are gone, which can leave a heading alone.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function niche_blog_prune_empty_headings( $wp_customize ) {
	$by_section = array();

	foreach ( $wp_customize->controls() as $control ) {
		if ( 0 === strpos( $control->id, 'org_h_' ) || ! empty( $control->section ) ) {
			$by_section[ $control->section ][] = $control;
		}
	}

	foreach ( $by_section as $controls ) {
		usort(
			$controls,
			static function ( $a, $b ) {
				return $a->priority <=> $b->priority;
			}
		);

		$count = count( $controls );

		foreach ( $controls as $index => $control ) {
			if ( 0 !== strpos( $control->id, 'org_h_' ) ) {
				continue;
			}

			$next = $index + 1 < $count ? $controls[ $index + 1 ] : null;

			if ( ! $next || 0 === strpos( $next->id, 'org_h_' ) ) {
				$wp_customize->remove_control( $control->id );
			}
		}
	}
}
