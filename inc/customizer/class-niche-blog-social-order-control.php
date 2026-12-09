<?php
/**
 * Social icon order control (drag and drop, with up and down buttons).
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Niche_Blog_Social_Order_Control' ) ) :

	/**
	 * Sortable list that stores the order of the header social icons.
	 */
	class Niche_Blog_Social_Order_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'nb_social_order';

		/**
		 * Render control markup.
		 *
		 * @return void
		 */
		public function render_content() {
			$labels           = array_merge( array_fill_keys( niche_blog_social_all_slugs(), '' ), niche_blog_social_networks() );
			$labels['custom'] = __( 'Custom icons', 'niche-blog' );
			$order            = niche_blog_sanitize_social_order( $this->value() );

			if ( ! empty( $this->label ) ) {
				echo '<span class="customize-control-title">' . esc_html( $this->label ) . '</span>';
			}

			if ( ! empty( $this->description ) ) {
				echo '<span class="description customize-control-description">' . esc_html( $this->description ) . '</span>';
			}
			?>
			<div class="nb-social-order">
				<input type="hidden" class="nb-social-order-value" data-customize-setting-link="<?php echo esc_attr( $this->id ); ?>" value="<?php echo esc_attr( implode( ',', $order ) ); ?>">
				<ul class="nb-social-order-list">
					<?php foreach ( $order as $slug ) : ?>
						<li class="nb-social-order-item" data-slug="<?php echo esc_attr( $slug ); ?>">
							<span class="nb-social-order-handle dashicons dashicons-menu" aria-hidden="true"></span>
							<span class="nb-social-order-label"><?php echo esc_html( '' !== $labels[ $slug ] ? $labels[ $slug ] : ucfirst( $slug ) ); ?></span>
							<span class="nb-social-order-buttons">
								<button type="button" class="nb-social-order-up" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: network name. */ __( 'Move %s up', 'niche-blog' ), $labels[ $slug ] ) ); ?>"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>
								<button type="button" class="nb-social-order-down" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: network name. */ __( 'Move %s down', 'niche-blog' ), $labels[ $slug ] ) ); ?>"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php
		}
	}

endif;
