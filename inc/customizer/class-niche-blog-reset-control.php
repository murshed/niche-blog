<?php
/**
 * Reset control for the Customizer theme options panel.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Niche_Blog_Reset_Control' ) ) :

	/**
	 * Render a button that restores all theme options to their defaults.
	 */
	class Niche_Blog_Reset_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'nb_reset';

		/**
		 * Render the control markup.
		 *
		 * @return void
		 */
		public function render_content() {
			?>
			<div class="nb-reset-control">
				<?php if ( ! empty( $this->label ) ) : ?>
					<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php endif; ?>

				<button type="button" class="nb-reset-button">
					<span class="dashicons dashicons-undo" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Reset Settings', 'niche-blog' ); ?></span>
				</button>
				<span class="nb-reset-status" role="status" aria-live="polite"></span>
			</div>
			<?php
		}
	}

endif;
