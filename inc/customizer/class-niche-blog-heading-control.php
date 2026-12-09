<?php
/**
 * Heading control: a titled divider used to group options in a Customizer section.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Niche_Blog_Heading_Control' ) ) :

	/**
	 * Display-only heading with an optional short description.
	 */
	class Niche_Blog_Heading_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'nb_heading';

		/**
		 * Dashicon class shown before the title.
		 *
		 * @var string
		 */
		public $icon = '';

		/**
		 * Render the heading.
		 *
		 * @return void
		 */
		public function render_content() {
			?>
			<div class="nb-heading-control">
				<span class="nb-heading-title">
					<?php if ( $this->icon ) : ?>
						<span class="dashicons <?php echo esc_attr( $this->icon ); ?>" aria-hidden="true"></span>
					<?php endif; ?>
					<?php echo esc_html( $this->label ); ?>
				</span>
				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="nb-heading-desc"><?php echo esc_html( $this->description ); ?></span>
				<?php endif; ?>
			</div>
			<?php
		}
	}

endif;
