<?php
/**
 * Slider control with a live pixel readout and a reset link.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Niche_Blog_Slider_Control' ) ) :

	/**
	 * Range slider for sizes in pixels. A value of 0 means "automatic".
	 */
	class Niche_Blog_Slider_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'nb_slider';

		/**
		 * Render the control markup.
		 *
		 * @return void
		 */
		public function render_content() {
			$min     = isset( $this->input_attrs['min'] ) ? (int) $this->input_attrs['min'] : 0;
			$max     = isset( $this->input_attrs['max'] ) ? (int) $this->input_attrs['max'] : 100;
			$step    = isset( $this->input_attrs['step'] ) ? (int) $this->input_attrs['step'] : 1;
			$value   = (int) $this->value();
			$default = (int) $this->setting->default;
			?>
			<div class="nb-slider-control">
				<?php if ( ! empty( $this->label ) ) : ?>
					<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php endif; ?>

				<div class="nb-slider-row">
					<input
						type="range"
						class="nb-slider-input"
						min="<?php echo esc_attr( (string) $min ); ?>"
						max="<?php echo esc_attr( (string) $max ); ?>"
						step="<?php echo esc_attr( (string) $step ); ?>"
						value="<?php echo esc_attr( (string) $value ); ?>"
						data-auto-label="<?php esc_attr_e( 'Auto', 'niche-blog' ); ?>"
						<?php $this->link(); ?>
					/>
					<output class="nb-slider-value"><?php echo $value ? esc_html( $value . ' px' ) : esc_html__( 'Auto', 'niche-blog' ); ?></output>
					<button type="button" class="button-link nb-slider-reset" data-default="<?php echo esc_attr( (string) $default ); ?>"><?php esc_html_e( 'Reset', 'niche-blog' ); ?></button>
				</div>

				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php endif; ?>
			</div>
			<?php
		}
	}

endif;
