<?php
/**
 * Visual color profile control for the Customizer.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Niche_Blog_Color_Profile_Control' ) ) :

	/**
	 * Render color profiles as selectable palette cards.
	 */
	class Niche_Blog_Color_Profile_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'nb_profile';

		/**
		 * Render the control markup.
		 *
		 * @return void
		 */
		public function render_content() {
			$profiles = niche_blog_color_profiles();
			$custom   = niche_blog_color_profile_palette( 'custom' );

			$profiles['custom'] = array(
				'label' => __( 'Custom', 'niche-blog' ),
				'light' => $custom['light'],
			);

			if ( ! empty( $this->label ) ) {
				echo '<span class="customize-control-title">' . esc_html( $this->label ) . '</span>';
			}

			if ( ! empty( $this->description ) ) {
				echo '<span class="description customize-control-description">' . esc_html( $this->description ) . '</span>';
			}

			echo '<div class="nb-profile-grid" role="radiogroup" aria-label="' . esc_attr( $this->label ) . '">';

			foreach ( $this->choices as $value => $label ) {
				$input_id = 'nb-profile-' . esc_attr( $this->id ) . '-' . esc_attr( $value );
				$palette  = isset( $profiles[ $value ]['light'] ) ? $profiles[ $value ]['light'] : array();
				$swatches = '';

				foreach ( array( 'bg', 'bg_soft', 'accent', 'text' ) as $key ) {
					if ( ! empty( $palette[ $key ] ) ) {
						$swatches .= '<span style="background-color:' . esc_attr( $palette[ $key ] ) . '"></span>';
					}
				}

				echo '<span class="nb-profile-option">';
				printf(
					'<input type="radio" id="%1$s" name="%2$s" value="%3$s" data-customize-setting-link="%2$s" %4$s>',
					$input_id,
					esc_attr( $this->id ),
					esc_attr( $value ),
					checked( $this->value(), $value, false )
				);
				echo '<label class="nb-profile-card" for="' . $input_id . '">';
				echo '<span class="nb-profile-swatches">' . $swatches . '</span>';
				echo '<span class="nb-profile-name">' . esc_html( $label ) . '</span>';
				echo '</label>';
				echo '</span>';
			}

			echo '</div>';

			if ( ! defined( 'NICHE_BLOG_PRO_VERSION' ) ) {
				echo '<div class="nb-pro-note nb-pro-note-inline"><span class="nb-pro-note-lock dashicons dashicons-lock" aria-hidden="true"></span>';
				echo '<span class="customize-control-title">' . esc_html__( '10 more color profiles', 'niche-blog' ) . ' <span class="nb-pro-note-badge">PRO</span></span>';
				echo '<span class="description customize-control-description">' . esc_html__( 'Sunset Coral, Fresh Mint, Slate Gray, Coffee Brown, Berry Magenta, Sky Cyan, Graphite Mono, Lime Zest, Gold Luxe and Midnight Indigo, each with a light and dark skin.', 'niche-blog' ) . '</span>';
				echo '<a class="button button-primary nb-pro-note-link" href="' . esc_url( 'https://fahimm.com/niche-blog/' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Get Niche Blog PRO', 'niche-blog' ) . '</a></div>';
			}
		}
	}

endif;
