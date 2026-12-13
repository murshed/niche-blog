<?php
/**
 * Professional blog features.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return a theme option with a default.
 *
 * @param string $key     Option name.
 * @param mixed  $default Default value.
 * @return mixed
 */
function niche_blog_option( $key, $default = false ) {
	return get_theme_mod( $key, $default );
}

/**
 * Add professional body classes.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function niche_blog_pro_body_classes( $classes ) {
	$layout    = niche_blog_option( 'blog_layout', 'grid' );
	$classes[] = 'grid' === $layout ? 'nb-layout-grid' : 'nb-layout-list';

	if ( niche_blog_option( 'nb_style_entry_title', true ) ) {
		$classes[] = 'nb-entry-title-style';
	}

	if ( niche_blog_option( 'nb_style_entry_meta', true ) ) {
		$classes[] = 'nb-entry-meta-style';
	}

	// Title and meta blocks under a featured image: set apart with a small margin (default) or joined to the image.
	$classes[] = 'joined' === niche_blog_option( 'single_title_image', 'separate' ) ? 'nb-title-joined' : 'nb-title-separate';

	// Sticky Header and Shrink on scroll are Niche Blog PRO options.
	$niche_blog_is_pro = defined( 'NICHE_BLOG_PRO_VERSION' );

	if ( $niche_blog_is_pro && niche_blog_option( 'sticky_header', true ) ) {
		$classes[] = 'nb-sticky-header';
	}

	// Header Size is a Niche Blog PRO option.
	$header_size = defined( 'NICHE_BLOG_PRO_VERSION' ) ? niche_blog_option( 'header_size', 'default' ) : 'default';
	if ( in_array( $header_size, array( 'compact', 'slim' ), true ) ) {
		$classes[] = 'nb-header-' . $header_size;
	}
	if ( $niche_blog_is_pro && niche_blog_option( 'header_shrink_on_scroll', false ) ) {
		$classes[] = 'nb-header-shrink';
	}
	if ( absint( niche_blog_option( 'logo_width', 0 ) ) || absint( niche_blog_option( 'logo_width_mobile', 0 ) ) ) {
		$classes[] = 'nb-logo-custom';
	}
	if ( niche_blog_option( 'perf_scroll_to_id', false ) ) {
		$classes[] = 'nb-scroll-id';
	}
	if ( ! niche_blog_option( 'show_site_title', true ) ) {
		$classes[] = 'nb-hide-site-title';
	}
	if ( ! niche_blog_option( 'show_tagline', true ) ) {
		$classes[] = 'nb-hide-tagline';
	}
	if ( niche_blog_option( 'tagline_dashes', false ) ) {
		$classes[] = 'nb-tagline-dashes';
	}
	if ( 'inline' === niche_blog_option( 'branding_layout', 'stacked' ) ) {
		$classes[] = 'nb-branding-inline';
	}
	if ( niche_blog_option( 'tagline_hide_mobile', false ) ) {
		$classes[] = 'nb-tagline-hide-mobile';
	}
	if ( niche_blog_option( 'hover_effects', false ) ) {
		$classes[] = 'nb-hover-effects';
	}

	if ( niche_blog_option( 'scroll_reveal', false ) ) {
		$classes[] = 'nb-has-reveal';
	}

	if ( 'auto' === niche_blog_option( 'design_skin', 'light' ) ) {
		$classes[] = 'nb-skin-auto';
	}

	return $classes;
}
add_filter( 'body_class', 'niche_blog_pro_body_classes' );

/**
 * Return the built-in color profiles.
 *
 * @return array
 */
function niche_blog_color_profiles() {
	$profiles = array(
		'default' => array(
			'label' => __( 'Classic Blue', 'niche-blog' ),
			'light' => array(
				'accent'  => '#1d6ae0',
				'bg'      => '#ffffff',
				'bg_soft' => '#f6f8fb',
				'text'    => '#1f2933',
				'muted'   => '#667085',
				'border'  => '#e4e7ec',
				'card'    => '#ffffff',
			),
			'dark'  => array(
				'bg'      => '#0f172a',
				'bg_soft' => '#111c31',
				'text'    => '#e5e7eb',
				'muted'   => '#a5adba',
				'border'  => '#24324a',
				'card'    => '#131f36',
			),
		),
		'dark'    => array(
			'label' => __( 'Dark Mode', 'niche-blog' ),
			'light' => array(
				'accent'  => '#60a5fa',
				'bg'      => '#0f172a',
				'bg_soft' => '#111c31',
				'text'    => '#e5e7eb',
				'muted'   => '#a5adba',
				'border'  => '#24324a',
				'card'    => '#131f36',
			),
			'dark'  => array(
				'bg'      => '#0f172a',
				'bg_soft' => '#111c31',
				'text'    => '#e5e7eb',
				'muted'   => '#a5adba',
				'border'  => '#24324a',
				'card'    => '#131f36',
			),
		),
		'ocean'   => array(
			'label' => __( 'Ocean Teal', 'niche-blog' ),
			'light' => array(
				'accent'  => '#0b7285',
				'bg'      => '#f8fcfd',
				'bg_soft' => '#eaf6f8',
				'text'    => '#12333c',
				'muted'   => '#4f6c75',
				'border'  => '#cfe6ea',
				'card'    => '#ffffff',
			),
			'dark'  => array(
				'bg'      => '#07212a',
				'bg_soft' => '#0b2c37',
				'text'    => '#e0f2f5',
				'muted'   => '#9fc3cb',
				'border'  => '#1b4653',
				'card'    => '#0d3340',
			),
		),
		'forest'  => array(
			'label' => __( 'Forest Green', 'niche-blog' ),
			'light' => array(
				'accent'  => '#15803d',
				'bg'      => '#f8fcf9',
				'bg_soft' => '#ebf6ee',
				'text'    => '#173820',
				'muted'   => '#52705a',
				'border'  => '#d3e8d8',
				'card'    => '#ffffff',
			),
			'dark'  => array(
				'bg'      => '#0b2014',
				'bg_soft' => '#102d1c',
				'text'    => '#e3f3e7',
				'muted'   => '#a2c5aa',
				'border'  => '#244a30',
				'card'    => '#12331f',
			),
		),
		'rose'    => array(
			'label' => __( 'Rose', 'niche-blog' ),
			'light' => array(
				'accent'  => '#be123c',
				'bg'      => '#fffafb',
				'bg_soft' => '#fff0f3',
				'text'    => '#3d1524',
				'muted'   => '#875266',
				'border'  => '#f0d6de',
				'card'    => '#ffffff',
			),
			'dark'  => array(
				'bg'      => '#2a0d18',
				'bg_soft' => '#3a1322',
				'text'    => '#fbe8ee',
				'muted'   => '#d3a0b1',
				'border'  => '#5b2a3c',
				'card'    => '#3c1626',
			),
		),
		'violet'  => array(
			'label' => __( 'Violet', 'niche-blog' ),
			'light' => array(
				'accent'  => '#6d28d9',
				'bg'      => '#fbfaff',
				'bg_soft' => '#f1edff',
				'text'    => '#2b2045',
				'muted'   => '#6f6590',
				'border'  => '#ded5f5',
				'card'    => '#ffffff',
			),
			'dark'  => array(
				'bg'      => '#160f2b',
				'bg_soft' => '#1e153b',
				'text'    => '#ece7ff',
				'muted'   => '#b5a9d6',
				'border'  => '#3b2d63',
				'card'    => '#241a45',
			),
		),
		'amber'   => array(
			'label' => __( 'Amber', 'niche-blog' ),
			'light' => array(
				'accent'  => '#b45309',
				'bg'      => '#fffcf7',
				'bg_soft' => '#fff5e6',
				'text'    => '#3d2a12',
				'muted'   => '#856a45',
				'border'  => '#f0e0c4',
				'card'    => '#ffffff',
			),
			'dark'  => array(
				'bg'      => '#241a0c',
				'bg_soft' => '#30220f',
				'text'    => '#f9eedc',
				'muted'   => '#cdb58f',
				'border'  => '#5a4324',
				'card'    => '#362713',
			),
		),
	);

	/**
	 * Filter the color profiles. Niche Blog PRO adds extra palettes here.
	 *
	 * @param array $profiles Slug => profile (label, light, dark).
	 */
	return apply_filters( 'niche_blog_color_profiles', $profiles );
}

/**
 * Resolve the active color palette from the selected profile or custom colors.
 *
 * @param string $slug Profile slug.
 * @return array
 */
function niche_blog_color_profile_palette( $slug ) {
	$profiles = niche_blog_color_profiles();

	if ( 'custom' !== $slug && isset( $profiles[ $slug ] ) ) {
		return $profiles[ $slug ];
	}

	$defaults = $profiles['default'];
	$light    = array();

	foreach ( $defaults['light'] as $key => $fallback ) {
		$setting = 'accent' === $key ? 'design_accent' : 'color_' . $key;
		$value   = sanitize_hex_color( niche_blog_option( $setting, $fallback ) );
		$light[ $key ] = $value ? $value : $fallback;
	}

	return array(
		'label' => __( 'Custom', 'niche-blog' ),
		'light' => $light,
		'dark'  => $defaults['dark'],
	);
}

/**
 * Make the selected color profile available to the block editor.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme data object.
 * @return WP_Theme_JSON_Data
 */
function niche_blog_theme_json_profile_colors( $theme_json ) {
	if ( ! is_object( $theme_json ) || ! method_exists( $theme_json, 'update_with' ) ) {
		return $theme_json;
	}

	$light = niche_blog_color_profile_palette( niche_blog_option( 'color_profile', 'default' ) );
	$light = $light['light'];

	$data = array(
		'version'  => 2,
		'settings' => array(
			'color' => array(
				'palette' => array(
					array(
						'name'  => __( 'Accent', 'niche-blog' ),
						'slug'  => 'accent',
						'color' => $light['accent'],
					),
					array(
						'name'  => __( 'Ink', 'niche-blog' ),
						'slug'  => 'ink',
						'color' => $light['text'],
					),
					array(
						'name'  => __( 'Muted', 'niche-blog' ),
						'slug'  => 'muted',
						'color' => $light['muted'],
					),
					array(
						'name'  => __( 'Surface', 'niche-blog' ),
						'slug'  => 'surface',
						'color' => $light['card'],
					),
					array(
						'name'  => __( 'Soft', 'niche-blog' ),
						'slug'  => 'soft',
						'color' => $light['bg_soft'],
					),
					array(
						'name'  => __( 'Border', 'niche-blog' ),
						'slug'  => 'border',
						'color' => $light['border'],
					),
				),
			),
		),
		'styles'   => array(
			'color'    => array(
				'background' => $light['bg'],
				'text'       => $light['text'],
			),
			'elements' => array(
				'link' => array(
					'color' => array( 'text' => $light['accent'] ),
				),
			),
		),
	);

	return $theme_json->update_with( $data );
}
add_filter( 'wp_theme_json_data_theme', 'niche_blog_theme_json_profile_colors' );

/**
 * Relative luminance of a hex color.
 *
 * @param string $hex Hex color.
 * @return float
 */
function niche_blog_color_luminance( $hex ) {
	$hex = ltrim( (string) $hex, '#' );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return 0.0;
	}

	$channels = array();

	foreach ( array( 0, 2, 4 ) as $offset ) {
		$value      = hexdec( substr( $hex, $offset, 2 ) ) / 255;
		$channels[] = $value <= 0.03928 ? $value / 12.92 : pow( ( $value + 0.055 ) / 1.055, 2.4 );
	}

	return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * WCAG contrast ratio between two hex colors.
 *
 * @param string $a First color.
 * @param string $b Second color.
 * @return float
 */
function niche_blog_contrast_ratio( $a, $b ) {
	$la = niche_blog_color_luminance( $a );
	$lb = niche_blog_color_luminance( $b );

	return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
}

/**
 * Mix a hex color toward white or black.
 *
 * @param string $hex    Hex color.
 * @param string $target Target hex.
 * @param float  $amount 0 to 1.
 * @return string
 */
function niche_blog_mix_color( $hex, $target, $amount ) {
	$hex    = ltrim( $hex, '#' );
	$target = ltrim( $target, '#' );
	$out    = '#';

	foreach ( array( 0, 2, 4 ) as $offset ) {
		$from = hexdec( substr( $hex, $offset, 2 ) );
		$to   = hexdec( substr( $target, $offset, 2 ) );
		$out .= str_pad( dechex( (int) round( $from + ( $to - $from ) * $amount ) ), 2, '0', STR_PAD_LEFT );
	}

	return $out;
}

/**
 * Accent shade that stays readable as text on the given surfaces.
 *
 * Light skins darken the accent, dark skins lighten it, in small steps, until
 * every surface reaches the contrast target.
 *
 * @param string   $accent   Accent hex.
 * @param string[] $surfaces Background hex colors.
 * @param bool     $dark     Whether the surfaces are dark.
 * @param float    $min      Minimum contrast ratio.
 * @return string
 */
function niche_blog_readable_accent( $accent, array $surfaces, $dark, $min = 4.5 ) {
	$target = $dark ? '#ffffff' : '#000000';

	for ( $step = 0; $step <= 20; $step++ ) {
		$candidate = niche_blog_mix_color( $accent, $target, $step / 20 );
		$ok        = true;

		foreach ( $surfaces as $surface ) {
			if ( niche_blog_contrast_ratio( $candidate, $surface ) < $min ) {
				$ok = false;
				break;
			}
		}

		if ( $ok ) {
			return $candidate;
		}
	}

	return $target;
}

/**
 * Text color that is readable on top of the accent color.
 *
 * @param string $accent Accent hex.
 * @return string
 */
function niche_blog_on_accent( $accent ) {
	return niche_blog_contrast_ratio( '#ffffff', $accent ) >= 4.5 ? '#ffffff' : '#0b1220';
}

function niche_blog_dynamic_css() {
	$palette   = niche_blog_color_profile_palette( niche_blog_option( 'color_profile', 'default' ) );
	$light     = $palette['light'];
	$dark      = $palette['dark'];
	$radius    = absint( niche_blog_option( 'design_radius', 14 ) );
	$container = absint( niche_blog_option( 'design_container_width', 1200 ) );
	$scale     = floatval( niche_blog_option( 'design_font_scale', 1 ) );

	$radius    = max( 0, min( 40, $radius ) );
	$container = max( 960, min( 1600, $container ) );
	$scale     = max( 0.85, min( 1.3, $scale ) );

	$css  = ":root{--nb-accent:{$light['accent']};--nb-radius:{$radius}px;--nb-container:{$container}px;--nb-font-scale:{$scale};";
	$css .= "--nb-bg:{$light['bg']};--nb-bg-soft:{$light['bg_soft']};--nb-text:{$light['text']};";
	$css .= "--nb-muted:{$light['muted']};--nb-border:{$light['border']};--nb-card:{$light['card']};}";
	$ink_light = niche_blog_readable_accent( $light['accent'], array( $light['bg'], $light['bg_soft'], $light['card'] ), false );
	$ink_dark  = niche_blog_readable_accent( $light['accent'], array( $dark['bg'], $dark['bg_soft'], $dark['card'] ), true );
	$on_accent = niche_blog_on_accent( $light['accent'] );

	$css  = substr( $css, 0, -1 ) . "--nb-accent-ink:{$ink_light};--nb-on-accent:{$on_accent};}";
	$css .= 'html[data-theme="dark"]{--nb-bg:' . $dark['bg'] . ';--nb-bg-soft:' . $dark['bg_soft'] . ';--nb-text:' . $dark['text'] . ';';
	$css .= "--nb-muted:{$dark['muted']};--nb-border:{$dark['border']};--nb-card:{$dark['card']};--nb-accent-ink:{$ink_dark};}";

	// Logo size set in the Customizer.
	$logo_width  = max( 0, min( 600, absint( niche_blog_option( 'logo_width', 0 ) ) ) );
	$logo_mobile = max( 0, min( 400, absint( niche_blog_option( 'logo_width_mobile', 0 ) ) ) );

	if ( $logo_width ) {
		$css .= ".site-branding-logo img.custom-logo{width:{$logo_width}px;max-width:100%;height:auto;max-height:none;}";
	}

	if ( $logo_mobile ) {
		$css .= "@media(max-width:768px){.site-branding-logo img.custom-logo{width:{$logo_mobile}px;max-width:100%;height:auto;max-height:none;}}";
	}

	// Image and logo corners.
	$image_radii = array( 'none' => '0', 'small' => '6px', 'medium' => '12px', 'large' => '24px' );
	$logo_radii  = array( 'none' => '0', 'small' => '6px', 'medium' => '12px', 'circle' => '50%' );
	$image_key   = (string) niche_blog_option( 'image_radius', 'theme' );
	$logo_key    = (string) niche_blog_option( 'logo_radius', 'none' );

	// Shape of featured images, set separately for the homepage/blog, archives and search results.
	$shape_ratios   = array( '16-9' => '16 / 9', '3-2' => '3 / 2', '4-3' => '4 / 3', '1-1' => '1 / 1' );
	$shape_contexts = array(
		'archive_image_shape'         => 'body.home,body.blog',
		'archive_image_shape_archive' => 'body.archive',
		'archive_image_shape_search'  => 'body.search',
	);
	$shape_base = (string) niche_blog_option( 'archive_image_shape', 'default' );

	foreach ( $shape_contexts as $shape_setting => $shape_scope ) {
		$shape_key = (string) niche_blog_option( $shape_setting, 'archive_image_shape' === $shape_setting ? 'default' : 'inherit' );
		if ( 'inherit' === $shape_key ) {
			$shape_key = $shape_base;
		}
		// Photo 3:2, classic 4:3 and original proportions need the extension plugin; without it the theme default applies.
		if ( ! defined( 'NICHE_BLOG_PRO_VERSION' ) && in_array( $shape_key, array( '3-2', '4-3', 'original' ), true ) ) {
			$shape_key = 'default';
		}
		$shape_sel = array();
		foreach ( explode( ',', $shape_scope ) as $shape_body ) {
			$shape_sel[] = $shape_body . '.nb-layout-grid .blog-post-item .featured-image img';
			$shape_sel[] = $shape_body . '.nb-layout-list .featured-image img';
		}
		$shape_sel = implode( ',', $shape_sel );

		if ( isset( $shape_ratios[ $shape_key ] ) ) {
			$css .= "{$shape_sel}{aspect-ratio:{$shape_ratios[ $shape_key ]};object-fit:cover;}";
		} elseif ( 'original' === $shape_key ) {
			$css .= "{$shape_sel}{aspect-ratio:revert-layer;height:auto;object-fit:contain;}";
			foreach ( explode( ',', $shape_scope ) as $shape_body ) {
				$css .= "{$shape_body}.nb-layout-list .featured-image{align-self:flex-start;}";
			}
		}
	}

	if ( isset( $image_radii[ $image_key ] ) ) {
		$css .= ":root{--nb-img-radius:{$image_radii[ $image_key ]};}";
	}
	// Corners for images in one place (blog thumbnails, posts, pages) override the "All images" style.
	$corner_values  = $image_radii + array( 'theme' => 'var(--nb-radius)' );
	$corner_targets = array(
		'image_radius_thumbs' => 'body.nb-layout-list .featured-image,body .nb-related-image',
		'image_radius_posts'  => 'body.single-post .blog-post-item .entry-content img,body.single-post .blog-post-item .entry-content figure,body.single-post .blog-post-item .entry-content figure img',
		'image_radius_pages'  => 'body.page .single-page-wrapper .entry-content img,body.page .single-page-wrapper .entry-content figure',
	);
	foreach ( $corner_targets as $corner_setting => $corner_selector ) {
		$corner_key = (string) niche_blog_option( $corner_setting, 'inherit' );
		if ( isset( $corner_values[ $corner_key ] ) ) {
			$css .= "{$corner_selector}{border-radius:{$corner_values[ $corner_key ]};}";
		}
	}
	if ( isset( $logo_radii[ $logo_key ] ) && 'none' !== $logo_key ) {
		$css .= ":root{--nb-logo-radius:{$logo_radii[ $logo_key ]};}";
	}

	// One style for filled and outlined buttons: same shape, size, border and text.
	$btn_radii   = array( 'square' => '0', 'soft' => '6px', 'rounded' => '10px', 'pill' => '999px' );
	$btn_sizes   = array(
		'small'  => array( '8px', '18px', '13px' ),
		'medium' => array( '12px', '26px', '15px' ),
		'large'  => array( '16px', '34px', '17px' ),
	);
	$btn_shape   = (string) niche_blog_option( 'btn_shape', 'rounded' );
	$btn_size    = (string) niche_blog_option( 'btn_size', 'medium' );
	$btn_border  = max( 1, min( 3, absint( niche_blog_option( 'btn_border', 2 ) ) ) );
	$btn_weight  = in_array( (string) niche_blog_option( 'btn_weight', '700' ), array( '500', '600', '700', '800' ), true ) ? (string) niche_blog_option( 'btn_weight', '700' ) : '700';
	$btn_case    = niche_blog_option( 'btn_uppercase', false ) ? 'uppercase' : 'none';
	$btn_spacing = niche_blog_option( 'btn_uppercase', false ) ? '.06em' : 'normal';
	$btn_radius  = isset( $btn_radii[ $btn_shape ] ) ? $btn_radii[ $btn_shape ] : $btn_radii['rounded'];
	$btn_pad     = isset( $btn_sizes[ $btn_size ] ) ? $btn_sizes[ $btn_size ] : $btn_sizes['medium'];
	$btn_look    = "padding:{$btn_pad[0]} {$btn_pad[1]};font-size:{$btn_pad[2]};font-weight:{$btn_weight};line-height:1.3;letter-spacing:{$btn_spacing};text-transform:{$btn_case};text-decoration:none;border-radius:{$btn_radius};border-width:{$btn_border}px;border-style:solid;box-sizing:border-box;";

	// Block editor buttons (filled and outlined): selectors are specific enough to win over the block library.
	$css .= "body .wp-block-button .wp-block-button__link,body .wp-block-button__link.wp-element-button,body .wp-block-button.is-style-fill>.wp-block-button__link{{$btn_look}border-color:transparent;}";
	$css .= "body .wp-block-button.is-style-outline>.wp-block-button__link,body .wp-block-button__link.is-style-outline{{$btn_look}border-color:currentColor;}";
	// Buttons in forms, comments, search and file blocks.
	$css .= "body .wp-block-search__button,body .wp-block-file .wp-block-file__button,body input[type=\"submit\"],body input[type=\"button\"],body input[type=\"reset\"],body .button,body .btn,body .reply a{{$btn_look}}";

	// Default colors for block buttons without their own colors, so filled and outlined buttons use the same accent.
	$css .= 'body .wp-block-button:not(.is-style-outline)>.wp-block-button__link:not(.has-background){background-color:var(--nb-accent,#1d6ae0);}';
	$css .= 'body .wp-block-button:not(.is-style-outline)>.wp-block-button__link:not(.has-text-color){color:var(--nb-on-accent,#fff);}';
	$css .= 'body .wp-block-button.is-style-outline>.wp-block-button__link:not(.has-text-color){color:var(--nb-accent-ink,var(--nb-accent,#1d6ae0));}';
	$css .= 'body .wp-block-button.is-style-outline>.wp-block-button__link:not(.has-background){background-color:transparent;}';
	// Outlined hover: a soft tint of the button's own color. The text and the border keep their color, so it works for any color.
	$css .= 'body .wp-block-button.is-style-outline>.wp-block-button__link:not(.has-background):hover,body .wp-block-button.is-style-outline>.wp-block-button__link:not(.has-background):focus-visible{background-color:rgba(29,106,224,.12);background-color:color-mix(in srgb,currentColor 14%,transparent);}';
	$css .= 'body .wp-block-button.is-style-outline>.wp-block-button__link:not(.has-text-color):hover,body .wp-block-button.is-style-outline>.wp-block-button__link:not(.has-text-color):focus-visible{color:var(--nb-accent-ink,var(--nb-accent,#1d6ae0));}';
	$css .= 'body .wp-block-button:not(.is-style-outline)>.wp-block-button__link:not(.has-text-color):hover{color:var(--nb-on-accent,#fff);}';

	// Hover effect, shadow and letter spacing for every button.
	$btn_all = 'body .wp-block-button .wp-block-button__link,body .wp-block-search__button,body .wp-block-file .wp-block-file__button,body input[type="submit"],body input[type="button"],body input[type="reset"],body .button,body .btn,body .reply a';
	$btn_all_hover = 'body .wp-block-button .wp-block-button__link:hover,body .wp-block-button .wp-block-button__link:focus-visible,body .wp-block-search__button:hover,body .wp-block-file .wp-block-file__button:hover,body input[type="submit"]:hover,body input[type="button"]:hover,body input[type="reset"]:hover,body .button:hover,body .btn:hover,body .reply a:hover';
	$btn_shadows = array(
		'soft'   => '0 4px 12px rgba(15,23,42,.16)',
		'strong' => '0 10px 24px rgba(15,23,42,.28)',
	);
	$btn_shadow  = (string) niche_blog_option( 'btn_shadow', 'none' );
	$btn_hover_k = (string) niche_blog_option( 'btn_hover', 'darken' );
	$btn_track   = (string) niche_blog_option( 'btn_spacing', 'normal' );

	$css .= "{$btn_all}{transition:background-color .2s ease,color .2s ease,border-color .2s ease,transform .2s ease,box-shadow .2s ease,filter .2s ease;}";

	if ( isset( $btn_shadows[ $btn_shadow ] ) ) {
		$css .= "{$btn_all}{box-shadow:{$btn_shadows[ $btn_shadow ]};}";
	} else {
		$css .= "{$btn_all}{box-shadow:none;}";
	}

	if ( 'wide' === $btn_track && 'uppercase' !== $btn_case ) {
		$css .= "{$btn_all}{letter-spacing:.06em;}";
	}

	switch ( $btn_hover_k ) {
		case 'none':
			$css .= "{$btn_all_hover}{filter:none;transform:none;}";
			break;
		case 'lift':
			$css .= "{$btn_all_hover}{filter:none;transform:translateY(-2px);box-shadow:0 10px 22px rgba(15,23,42,.24);}";
			break;
		case 'grow':
			$css .= "{$btn_all_hover}{filter:none;transform:scale(1.04);}";
			break;
		default:
			$css .= "{$btn_all_hover}{filter:brightness(.92);transform:none;}";
	}

	// Content that holds only buttons must not shrink to the width of the buttons.
	$css .= 'body.single .blog-post-item .entry-content,body.page .entry-content{width:100%;box-sizing:border-box;}';
	$css .= 'body.single-post .blog-post-item .entry-content{padding-left:20px;padding-right:20px;}';
	$css .= 'body .entry-content .wp-block-buttons{margin-top:0;margin-bottom:16px;gap:12px;}body .entry-content .wp-block-buttons:last-child{margin-bottom:0;}';
	$css .= '@media (max-width:600px){body.single-post .blog-post-item .entry-content{padding-left:14px;padding-right:14px;}}';

	// Filled or outlined style for the buttons the theme draws itself (forms, comments, search).
	$btn_theme_sel = array( 'input[type="submit"]', 'input[type="button"]', 'input[type="reset"]', '.button', '.btn', '.reply a', '.wp-block-search__button', '.wp-block-file .wp-block-file__button' );
	$btn_normal    = array();
	$btn_hover     = array();
	foreach ( $btn_theme_sel as $btn_one ) {
		$btn_normal[] = 'body ' . $btn_one;
		$btn_hover[]  = 'body ' . $btn_one . ':hover';
	}
	$btn_normal = implode( ',', $btn_normal );
	$btn_hover  = implode( ',', $btn_hover );

	if ( 'outlined' === niche_blog_option( 'btn_style', 'filled' ) ) {
		$css .= "{$btn_normal}{background-color:transparent;color:var(--nb-accent-ink,var(--nb-accent,#1d6ae0));border-color:var(--nb-accent,#1d6ae0);}";
		$css .= "{$btn_hover}{background-color:rgba(29,106,224,.12);background-color:color-mix(in srgb,var(--nb-accent,#1d6ae0) 14%,transparent);color:var(--nb-accent-ink,var(--nb-accent,#1d6ae0));}";
	} else {
		$css .= "{$btn_normal}{background-color:var(--nb-accent,#1d6ae0);color:var(--nb-on-accent,#fff);border-color:var(--nb-accent,#1d6ae0);}";
		$css .= "{$btn_hover}{background-color:var(--nb-accent,#1d6ae0);color:var(--nb-on-accent,#fff);}";
	}

	// Site title and tagline style.
	$title_size   = max( 0, min( 72, absint( niche_blog_option( 'site_title_size', 0 ) ) ) );
	$tagline_size = max( 0, min( 28, absint( niche_blog_option( 'tagline_size', 0 ) ) ) );
	$title_weight = niche_blog_option( 'site_title_weight', 'default' );
	$title_case   = niche_blog_option( 'site_title_transform', 'none' );

	if ( $title_size ) {
		$css .= ".site-title{font-size:{$title_size}px;}";
	}
	if ( in_array( (string) $title_weight, array( '400', '600', '700', '800' ), true ) ) {
		$css .= ".site-title{font-weight:{$title_weight};}";
	}
	if ( in_array( $title_case, array( 'uppercase', 'capitalize' ), true ) ) {
		$css .= ".site-title{text-transform:{$title_case};}";
	}
	if ( $tagline_size ) {
		$css .= ".site-identity-description{font-size:{$tagline_size}px;}";
	}

	// Category badge: radius, style, size and case.
	$badge_radius = max( 0, min( 20, absint( niche_blog_option( 'category_badge_radius', 20 ) ) ) );
	$badge_size   = max( 10, min( 16, absint( niche_blog_option( 'category_badge_size', 12 ) ) ) );
	$badge_style  = niche_blog_option( 'category_badge_style', 'soft' );

	$css .= ".nb-category{border-radius:{$badge_radius}px;font-size:{$badge_size}px;";

	if ( ! niche_blog_option( 'category_badge_uppercase', true ) ) {
		$css .= 'text-transform:none;letter-spacing:0.02em;';
	}

	$css .= '}';

	if ( 'solid' === $badge_style ) {
		$css .= '.nb-category,.nb-category:hover{background:var(--nb-accent);color:var(--nb-on-accent,#fff);}.nb-category:hover{filter:brightness(1.08);}';
	} elseif ( 'outline' === $badge_style ) {
		$css .= '.nb-category{background:transparent;box-shadow:inset 0 0 0 1.5px var(--nb-accent);}';
	}

	return $css;
}

/**
 * Output a tiny early script to set the color theme before paint.
 *
 * @return void
 */
function niche_blog_print_theme_script() {
	$skin        = wp_json_encode( niche_blog_option( 'design_skin', 'light' ) );
	$toggle      = niche_blog_option( 'dark_mode_toggle', true ) ? 'true' : 'false';
	$profile_dark = 'dark' === niche_blog_option( 'color_profile', 'default' ) ? 'true' : 'false';

	echo "<script>(function(){try{var skin={$skin};var allow={$toggle};var profileDark={$profile_dark};var stored=null;if(allow){var storedSkin=localStorage.getItem('nicheBlogThemeSkin');if(storedSkin&&storedSkin!==skin){localStorage.removeItem('nicheBlogTheme');localStorage.removeItem('nicheBlogThemeSkin');}else{stored=localStorage.getItem('nicheBlogTheme');}}var dark=profileDark||'dark'===skin;if('auto'===skin&&!profileDark&&window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches){dark=true;}if('light'===stored&&!profileDark){dark=false;}if('dark'===stored){dark=true;}if(dark){document.documentElement.setAttribute('data-theme','dark');}else{document.documentElement.removeAttribute('data-theme');}}catch(e){}})();</script>";
}
add_action( 'wp_head', 'niche_blog_print_theme_script', 0 );

/**
 * Return an inline SVG for a pro feature control.
 *
 * @param string $name Icon name.
 * @return string
 */
function niche_blog_pro_icon( $name ) {
	$icons = array(
		'search' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M21 21l-4.35-4.35M10 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z"/></svg>',
		'close'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"/></svg>',
		'sun'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>',
		'moon'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>',
		'clock'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
		'calendar' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4m8-4v4M3 10h18"/></svg>',
		'user'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>',
		'refresh'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 11a8 8 0 0 0-14.9-3M4 5v3.5h3.5M4 13a8 8 0 0 0 14.9 3M20 19v-3.5h-3.5"/></svg>',
		'link'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M10 13a5 5 0 0 0 7.5.5l2-2a5 5 0 0 0-7-7l-1.2 1.2M14 11a5 5 0 0 0-7.5-.5l-2 2a5 5 0 0 0 7 7l1.2-1.2"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Output fixed UI elements.
 *
 * @return void
 */
function niche_blog_output_pro_elements() {
	if ( niche_blog_option( 'header_search', true ) ) {
		?>
		<div id="nb-search-panel" class="nb-search-panel" aria-hidden="true">
			<div class="<?php echo esc_attr( niche_blog_get_container_class() ); ?>">
				<?php get_search_form(); ?>
				<button type="button" class="nb-search-close nb-icon-button" aria-label="<?php esc_attr_e( 'Close search', 'niche-blog' ); ?>"><?php echo niche_blog_pro_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</div>
		</div>
		<?php
	}

	echo '<div class="nb-menu-backdrop" aria-hidden="true"></div>';
}
add_action( 'wp_body_open', 'niche_blog_output_pro_elements' );

/**
 * Output header action buttons.
 *
 * @return void
 */
function niche_blog_header_actions() {
	if ( niche_blog_option( 'header_search', true ) ) {
		?>
		<button type="button" class="nb-icon-button nb-search-toggle" aria-controls="nb-search-panel" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open search', 'niche-blog' ); ?>">
			<?php echo niche_blog_pro_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
		<?php
	}

	if ( niche_blog_option( 'dark_mode_toggle', true ) ) {
		?>
		<button type="button" class="nb-icon-button nb-theme-toggle" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'niche-blog' ); ?>">
			<span class="nb-theme-icon nb-theme-icon-sun"><?php echo niche_blog_pro_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="nb-theme-icon nb-theme-icon-moon"><?php echo niche_blog_pro_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</button>
		<?php
	}
}
add_action( 'niche_blog_header_actions', 'niche_blog_header_actions' );

/**
 * Calculate reading time for a post.
 *
 * @param int|null $post_id Post ID.
 * @return string
 */
function niche_blog_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( strip_tags( strip_shortcodes( $content ) ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );

	/* translators: %d: number of minutes. */
	return sprintf( esc_html__( '%d min read', 'niche-blog' ), $minutes );
}

/**
 * Output the reading time badge.
 *
 * @return void
 */
function niche_blog_reading_time_markup() {
	if ( ! niche_blog_option( 'show_reading_time', true ) ) {
		return;
	}

	echo '<span class="nb-reading-time nb-meta-item">' . niche_blog_pro_icon( 'clock' ) . '<span class="nb-meta-text">' . esc_html( niche_blog_reading_time() ) . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Output the last-updated date.
 *
 * @return void
 */
function niche_blog_updated_date_markup() {
	if ( ! niche_blog_option( 'show_updated_date', true ) ) {
		return;
	}

	if ( get_the_time( 'U' ) === get_the_modified_time( 'U' ) ) {
		return;
	}

	echo '<span class="nb-updated-date nb-meta-item">' . niche_blog_pro_icon( 'refresh' ) . '<span class="nb-meta-text">' . esc_html( sprintf( /* translators: %s: last modified date. */ __( 'Updated %s', 'niche-blog' ), get_the_modified_date() ) ) . '</span></span>';
}

/**
 * Output share buttons.
 *
 * @return void
 */
function niche_blog_share_buttons() {
	if ( ! niche_blog_option( 'show_share_buttons', true ) || ! is_singular() ) {
		return;
	}

	$permalink = get_permalink();
	$title     = get_the_title();
	$encoded   = rawurlencode( $permalink );

	$networks = array(
		'facebook' => array(
			'label' => esc_html__( 'Share on Facebook', 'niche-blog' ),
			'text'  => esc_html__( 'Facebook', 'niche-blog' ),
			'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . $encoded,
		),
		'twitter'  => array(
			'label' => esc_html__( 'Share on X', 'niche-blog' ),
			'text'  => esc_html__( 'X', 'niche-blog' ),
			'url'   => 'https://twitter.com/intent/tweet?url=' . $encoded . '&text=' . rawurlencode( $title ),
		),
		'linkedin' => array(
			'label' => esc_html__( 'Share on LinkedIn', 'niche-blog' ),
			'text'  => esc_html__( 'LinkedIn', 'niche-blog' ),
			'url'   => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $encoded,
		),
		'whatsapp' => array(
			'label' => esc_html__( 'Share on WhatsApp', 'niche-blog' ),
			'text'  => esc_html__( 'WhatsApp', 'niche-blog' ),
			'url'   => 'https://api.whatsapp.com/send?text=' . rawurlencode( $title . ' ' . $permalink ),
		),
	);

	echo '<div class="nb-share" aria-label="' . esc_attr__( 'Share this article', 'niche-blog' ) . '"><span class="nb-share-label">' . esc_html__( 'Share:', 'niche-blog' ) . '</span>';

	foreach ( $networks as $network ) {
		echo '<a class="nb-share-link" href="' . esc_url( $network['url'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $network['label'] ) . '">' . esc_html( $network['text'] ) . '</a>';
	}

	echo '<button type="button" class="nb-share-copy" data-share-copy="' . esc_url( $permalink ) . '" aria-label="' . esc_attr__( 'Copy link', 'niche-blog' ) . '">' . niche_blog_pro_icon( 'link' ) . '<span>' . esc_html__( 'Copy link', 'niche-blog' ) . '</span></button>';
	echo '</div>';
}

/**
 * Output the author box.
 *
 * @return void
 */
function niche_blog_author_box() {
	if ( ! niche_blog_option( 'show_author_box', true ) || ! is_singular( 'post' ) ) {
		return;
	}

	$author_id = (int) get_the_author_meta( 'ID' );
	$links     = array(
		'niche_blog_facebook'  => esc_html__( 'Facebook', 'niche-blog' ),
		'niche_blog_twitter'   => esc_html__( 'X', 'niche-blog' ),
		'niche_blog_instagram' => esc_html__( 'Instagram', 'niche-blog' ),
		'niche_blog_linkedin'  => esc_html__( 'LinkedIn', 'niche-blog' ),
	);

	$social = array();

	foreach ( $links as $key => $label ) {
		$url = get_the_author_meta( $key, $author_id );

		if ( $url ) {
			$social[] = '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $label ) . '</a>';
		}
	}

	?>
	<section class="nb-author-box" aria-labelledby="nb-author-<?php echo esc_attr( $author_id ); ?>">
		<div class="nb-author-avatar"><?php echo get_avatar( $author_id, 96 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<div class="nb-author-body">
			<h2 id="nb-author-<?php echo esc_attr( $author_id ); ?>"><?php echo esc_html( get_the_author() ); ?></h2>
			<p><?php echo esc_html( get_the_author_meta( 'description', $author_id ) ); ?></p>
			<?php if ( $social ) : ?>
				<div class="nb-author-links"><?php echo implode( '', $social ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * Output related posts.
 *
 * @return void
 */
function niche_blog_related_posts() {
	if ( ! niche_blog_option( 'show_related_posts', true ) || ! is_singular( 'post' ) ) {
		return;
	}

	$post_id    = get_the_ID();
	$categories = wp_get_post_categories( $post_id, array( 'fields' => 'ids' ) );
	$tags       = wp_get_post_tags( $post_id, array( 'fields' => 'ids' ) );
	$args       = array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( $categories || $tags ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			'relation' => 'OR',
		);

		if ( $categories ) {
			$args['tax_query'][] = array(
				'taxonomy' => 'category',
				'field'    => 'term_id',
				'terms'    => $categories,
			);
		}

		if ( $tags ) {
			$args['tax_query'][] = array(
				'taxonomy' => 'post_tag',
				'field'    => 'term_id',
				'terms'    => $tags,
			);
		}
	}

	$related = new WP_Query( $args );

	if ( ! $related->have_posts() ) {
		$related = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 3,
				'post__not_in'        => array( $post_id ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
	}

	if ( ! $related->have_posts() ) {
		return;
	}

	echo '<section class="nb-related" aria-labelledby="nb-related-title"><h2 id="nb-related-title">' . esc_html__( 'Related articles', 'niche-blog' ) . '</h2><div class="nb-related-grid">';

	while ( $related->have_posts() ) {
		$related->the_post();
		?>
		<article class="nb-related-card">
			<a class="nb-related-image" href="<?php echo esc_url( get_permalink() ); ?>" aria-hidden="true" tabindex="-1">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'medium_large' ); ?>
				<?php else : ?>
					<span class="nb-related-placeholder"><?php echo esc_html( get_the_title() ); ?></span>
				<?php endif; ?>
			</a>
			<div class="nb-related-body">
				<span class="nb-related-date"><?php echo esc_html( get_the_date() ); ?></span>
				<h3><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
			</div>
		</article>
		<?php
	}

	echo '</div></section>';
	wp_reset_postdata();
}

/**
 * Render all single-post extras.
 *
 * @return void
 */
function niche_blog_single_after_content() {
	niche_blog_share_buttons();
	niche_blog_author_box();
	niche_blog_related_posts();
}
add_action( 'niche_blog_single_after_content', 'niche_blog_single_after_content' );

/**
 * Return the protected footer credit.
 *
 * The credit is fixed in the standard theme. Child themes, extensions and PRO
 * builds can replace it through the niche_blog_footer_credit filter.
 *
 * @return string
 */
function niche_blog_get_footer_credit() {
	$credit = sprintf(
		/* translators: %s: link to the theme author website. */
		esc_html__( 'Niche Blog WordPress Theme by %s', 'niche-blog' ),
		'<a href="' . esc_url( 'https://fahimm.com/' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Fahim Murshid', 'niche-blog' ) . '</a>'
	);

	return apply_filters( 'niche_blog_footer_credit', $credit );
}

/**
 * Render the protected footer credit.
 *
 * @return void
 */
function niche_blog_footer_credit() {
	$credit  = niche_blog_get_footer_credit();
	$tooltip = esc_html__( 'Developed by Fahim Murshid', 'niche-blog' );
	?>
	<span class="footer-credit-text"><?php echo wp_kses_post( $credit ); ?></span>
	<span class="footer-code">
		<a href="<?php echo esc_url( 'https://fmmurshidalam.com/' ); ?>" target="_blank" rel="noopener noreferrer" class="footer-code-link" aria-label="<?php echo esc_attr( $tooltip ); ?>">
			<?php echo niche_blog_get_svg( array( 'icon' => 'code' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="footer-code-tooltip" role="tooltip"><?php echo esc_html( $tooltip ); ?></span>
		</a>
	</span>
	<?php
}

/**
 * Output 404 suggestions.
 *
 * @return void
 */
function niche_blog_404_suggestions( $count = 6 ) {
	$posts = get_posts(
		array(
			'numberposts'         => max( 2, min( 12, absint( $count ) ) ),
			'post_type'           => 'post',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( ! $posts ) {
		return;
	}

	echo '<div class="nb-404-suggestions"><h2>' . esc_html__( 'Recent articles', 'niche-blog' ) . '</h2><ul>';

	foreach ( $posts as $index => $post ) {
		printf(
			'<li><a href="%1$s"><span class="nb-404-num" aria-hidden="true">%2$s</span><span class="nb-404-text"><strong>%3$s</strong><em>%4$s</em></span></a></li>',
			esc_url( get_permalink( $post ) ),
			esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ),
			esc_html( get_the_title( $post ) ),
			esc_html( get_the_date( '', $post ) )
		);
	}

	echo '</ul></div>';
}

/**
 * Register extra block styles.
 *
 * @return void
 */
function niche_blog_register_pro_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	$styles = array(
		'core/image' => array(
			array(
				'name'         => 'nb-rounded',
				'label'        => __( 'Rounded', 'niche-blog' ),
				'inline_style' => '.wp-block-image.is-style-nb-rounded img{border-radius:var(--nb-radius,14px);}',
			),
		),
		'core/group' => array(
			array(
				'name'         => 'nb-card',
				'label'        => __( 'Card', 'niche-blog' ),
				'inline_style' => '.wp-block-group.is-style-nb-card{background:#fff;border:1px solid #e7eaf0;border-radius:var(--nb-radius,14px);padding:28px;box-shadow:0 12px 35px rgba(16,24,40,.06);}',
			),
		),
		'core/quote' => array(
			array(
				'name'         => 'nb-highlight',
				'label'        => __( 'Highlight Quote', 'niche-blog' ),
				'inline_style' => '.wp-block-quote.is-style-nb-highlight{border-left:4px solid var(--nb-accent,#1d6ae0);background:rgba(29,106,224,.06);padding:24px;border-radius:var(--nb-radius,14px);}',
			),
		),
	);

	foreach ( $styles as $block => $block_styles ) {
		foreach ( $block_styles as $style ) {
			register_block_style( $block, $style );
		}
	}
}
add_action( 'init', 'niche_blog_register_pro_block_styles' );

/**
 * Register extra block patterns.
 *
 * @return void
 */
function niche_blog_register_pro_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	$patterns = array(
		'niche-blog/feature-grid' => array(
			'title'       => __( 'Feature Grid', 'niche-blog' ),
			'description' => __( 'A three-column feature grid.', 'niche-blog' ),
			'content'     => "<!-- wp:group {\"className\":\"nb-pattern-features\"} -->\n<div class=\"wp-block-group nb-pattern-features\"><!-- wp:heading {\"textAlign\":\"center\"} -->\n<h2 class=\"wp-block-heading has-text-align-center\">" . esc_html__( 'Why choose us', 'niche-blog' ) . "</h2>\n<!-- /wp:heading -->\n<!-- wp:columns -->\n<div class=\"wp-block-columns\"><!-- wp:column -->\n<div class=\"wp-block-column\"><!-- wp:paragraph -->\n<p><strong>" . esc_html__( 'Fast', 'niche-blog' ) . "</strong><br>" . esc_html__( 'Built for speed and clean reading.', 'niche-blog' ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:column -->\n<!-- wp:column -->\n<div class=\"wp-block-column\"><!-- wp:paragraph -->\n<p><strong>" . esc_html__( 'Flexible', 'niche-blog' ) . "</strong><br>" . esc_html__( 'Layouts that adapt to your content.', 'niche-blog' ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:column -->\n<!-- wp:column -->\n<div class=\"wp-block-column\"><!-- wp:paragraph -->\n<p><strong>" . esc_html__( 'Accessible', 'niche-blog' ) . "</strong><br>" . esc_html__( 'Keyboard and screen-reader friendly.', 'niche-blog' ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:column -->\n</div>\n<!-- /wp:columns --></div>\n<!-- /wp:group -->",
			'categories'  => array( 'features' ),
			'keywords'    => array( 'features', 'grid', 'services' ),
		),
		'niche-blog/testimonial' => array(
			'title'       => __( 'Testimonial', 'niche-blog' ),
			'description' => __( 'A highlighted reader testimonial.', 'niche-blog' ),
			'content'     => "<!-- wp:quote {\"className\":\"is-style-nb-highlight\"} -->\n<blockquote class=\"wp-block-quote is-style-nb-highlight\"><p>" . esc_html__( 'This theme made our blog look polished without slowing it down.', 'niche-blog' ) . "</p><cite>" . esc_html__( 'Happy reader', 'niche-blog' ) . "</cite></blockquote>\n<!-- /wp:quote -->",
			'categories'  => array( 'quote' ),
			'keywords'    => array( 'quote', 'testimonial', 'review' ),
		),
		'niche-blog/cta-section' => array(
			'title'       => __( 'Call To Action', 'niche-blog' ),
			'description' => __( 'A centered call-to-action section.', 'niche-blog' ),
			'content'     => "<!-- wp:group {\"align\":\"full\",\"backgroundColor\":\"blue\",\"className\":\"nb-pattern-cta\"} -->\n<div class=\"wp-block-group alignfull has-blue-background-color has-background nb-pattern-cta\"><!-- wp:heading {\"textAlign\":\"center\",\"level\":2} -->\n<h2 class=\"wp-block-heading has-text-align-center\">" . esc_html__( 'Ready to get started?', 'niche-blog' ) . "</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph {\"align\":\"center\"} -->\n<p class=\"has-text-align-center\">" . esc_html__( 'Join thousands of readers who get our latest posts.', 'niche-blog' ) . "</p>\n<!-- /wp:paragraph -->\n<!-- wp:buttons {\"layout\":{\"type\":\"flex\",\"justifyContent\":\"center\"}} -->\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\">" . esc_html__( 'Subscribe now', 'niche-blog' ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons --></div>\n<!-- /wp:group -->",
			'categories'  => array( 'buttons' ),
			'keywords'    => array( 'cta', 'subscribe', 'button' ),
		),
	);

	foreach ( $patterns as $name => $args ) {
		register_block_pattern( $name, $args );
	}
}
add_action( 'init', 'niche_blog_register_pro_block_patterns' );


/**
 * Add the dark mode logo next to the main logo.
 *
 * Both images are printed; CSS shows the right one for the current color mode.
 *
 * @param string $html Custom logo markup.
 * @return string
 */
function niche_blog_dark_logo_markup( $html ) {
	$dark_id = absint( get_theme_mod( 'logo_dark', 0 ) );

	if ( ! $dark_id || ! $html || false === strpos( $html, 'custom-logo' ) ) {
		return $html;
	}

	$dark_img = wp_get_attachment_image(
		$dark_id,
		'full',
		false,
		array(
			'class'    => 'custom-logo custom-logo-dark',
			'alt'      => get_bloginfo( 'name', 'display' ),
			'itemprop' => 'logo',
		)
	);

	if ( ! $dark_img ) {
		return $html;
	}

	$html = preg_replace( '/class="custom-logo-link/', 'class="has-dark-logo custom-logo-link', $html, 1 );

	return preg_replace( '#</a>#', $dark_img . '</a>', $html, 1 );
}
add_filter( 'get_custom_logo', 'niche_blog_dark_logo_markup' );
