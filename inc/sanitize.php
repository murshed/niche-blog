<?php

/**
 * Checkbox sanitization callback example.
 *
 * Sanitization callback for 'checkbox' type controls. This callback sanitizes `$checked`
 * as a boolean value, either TRUE or FALSE.
 *
 * @param bool $checked Whether the checkbox is checked.
 * @return bool Whether the checkbox is checked.
 */
function niche_blog_sanitize_checkbox( $checked ) {
	// Boolean check.
	return ( ( isset( $checked ) && true == $checked ) ? true : false );
}

if ( ! function_exists( 'niche_blog_sanitize_select' ) ) {
	/**
	* Sanitize selection
	*
	* @since niche_blog 1.0.0
	*/
	function niche_blog_sanitize_select( $input, $setting ) {
		// Ensure input is a slug.
		$input = sanitize_text_field( $input );
		// Get list of choices from the control associated with the setting.
		$choices = $setting->manager->get_control( $setting->id )->choices;
		// If the input is a valid key, return it; otherwise, return the default.
		return ( array_key_exists( $input, $choices ) ? $input : $setting->default );
	}
}

if ( ! function_exists( 'niche_blog_sanitize_number_range' ) ) {
	/**
	* Sanitize selection
	*
	* @since niche_blog 1.0.0
	*/
	function niche_blog_sanitize_number_range( $input, $setting ) {

		// Ensure input is an absolute integer.
		$input = absint( $input );

		// Get the input attributes associated with the setting.
		$atts = $setting->manager->get_control( $setting->id )->input_attrs;

		// Get min.
		$min = ( isset( $atts['min'] ) ? $atts['min'] : $input );

		// Get max.
		$max = ( isset( $atts['max'] ) ? $atts['max'] : $input );

		// Get Step.
		$step = ( isset( $atts['step'] ) ? $atts['step'] : 1 );

		// If the input is within the valid range, return it; otherwise, return the default.
		return ( $min <= $input && $input <= $max && is_int( $input / $step ) ? $input : $setting->default );

	}
}


if ( ! function_exists( 'niche_blog_sanitize_color' ) ) {
	/**
	 * Sanitize a hex color value.
	 *
	 * @param string $color Color value.
	 * @return string
	 */
	function niche_blog_sanitize_color( $color ) {
		$color = sanitize_hex_color( $color );
		return $color ? $color : '#1d6ae0';
	}
}

if ( ! function_exists( 'niche_blog_sanitize_text' ) ) {
	/**
	 * Sanitize a single-line text value.
	 *
	 * @param string $input Raw value.
	 * @return string
	 */
	function niche_blog_sanitize_text( $input ) {
		return sanitize_text_field( $input );
	}
}

if ( ! function_exists( 'niche_blog_sanitize_html' ) ) {
	/**
	 * Sanitize a value that may contain basic HTML.
	 *
	 * @param string $input Raw value.
	 * @return string
	 */
	function niche_blog_sanitize_html( $input ) {
		return wp_kses_post( $input );
	}
}


/**
 * Sanitize the social icon order (comma separated slugs or an array).
 *
 * Unknown slugs and duplicates are dropped and anything missing is appended,
 * so the result always lists every network plus "custom" exactly once.
 *
 * @param mixed $input Raw value.
 * @return array
 */
function niche_blog_sanitize_social_order( $input ) {
	$all = niche_blog_social_all_slugs();

	if ( is_string( $input ) ) {
		$input = explode( ',', $input );
	}

	$order = array();

	if ( is_array( $input ) ) {
		foreach ( $input as $slug ) {
			$slug = sanitize_key( $slug );

			if ( in_array( $slug, $all, true ) && ! in_array( $slug, $order, true ) ) {
				$order[] = $slug;
			}
		}
	}

	return array_values( array_merge( $order, array_diff( $all, $order ) ) );
}
