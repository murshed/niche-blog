<?php
/**
 * Custom widgets.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom widgets.
 *
 * @return void
 */
function niche_blog_register_widgets() {
	register_widget( 'Niche_Blog_About_Widget' );
}
add_action( 'widgets_init', 'niche_blog_register_widgets' );

/**
 * About Me widget.
 */
class Niche_Blog_About_Widget extends WP_Widget {

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct(
			'niche_blog_about',
			__( 'Niche Blog: About Me', 'niche-blog' ),
			array(
				'description' => __( 'Display an avatar, short bio and social links.', 'niche-blog' ),
				'classname'   => 'widget_niche_blog_about',
			)
		);
	}

	/**
	 * Output the widget.
	 *
	 * @param array $args     Widget arguments.
	 * @param array $instance Widget instance.
	 * @return void
	 */
	public function widget( $args, $instance ) {
		$title  = isset( $instance['title'] ) ? $instance['title'] : '';
		$bio    = isset( $instance['bio'] ) ? $instance['bio'] : '';
		$avatar = isset( $instance['avatar'] ) ? $instance['avatar'] : '';

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( $title ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title, $instance, $this->id_base ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		$image = '';
		if ( $avatar ) {
			$image = '<img class="nb-about-avatar" src="' . esc_url( $avatar ) . '" alt="" />';
		} else {
			$image = get_avatar( get_option( 'admin_email' ), 96, '', '', array( 'class' => 'nb-about-avatar' ) );
		}

		echo '<div class="nb-about-widget">' . $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( $bio ) {
			echo '<p>' . wp_kses_post( $bio ) . '</p>';
		}

		$social = array(
			'facebook'  => __( 'Facebook', 'niche-blog' ),
			'twitter'   => __( 'X', 'niche-blog' ),
			'instagram' => __( 'Instagram', 'niche-blog' ),
			'linkedin'  => __( 'LinkedIn', 'niche-blog' ),
		);

		$links = array();
		foreach ( $social as $key => $label ) {
			if ( ! empty( $instance[ $key ] ) ) {
				$links[] = '<a href="' . esc_url( $instance[ $key ] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $label ) . '">' . esc_html( $label ) . '</a>';
			}
		}

		if ( $links ) {
			echo '<div class="nb-about-links">' . implode( '', $links ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		echo '</div>';
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Widget form.
	 *
	 * @param array $instance Widget instance.
	 * @return string
	 */
	public function form( $instance ) {
		$defaults = array(
			'title'     => __( 'About Me', 'niche-blog' ),
			'bio'       => '',
			'avatar'    => '',
			'facebook'  => '',
			'twitter'   => '',
			'instagram' => '',
			'linkedin'  => '',
		);
		$instance = wp_parse_args( (array) $instance, $defaults );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'niche-blog' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $instance['title'] ); ?>" />
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'bio' ) ); ?>"><?php esc_html_e( 'Short bio:', 'niche-blog' ); ?></label>
			<textarea class="widefat" rows="4" id="<?php echo esc_attr( $this->get_field_id( 'bio' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'bio' ) ); ?>"><?php echo esc_textarea( $instance['bio'] ); ?></textarea>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'avatar' ) ); ?>"><?php esc_html_e( 'Avatar URL (optional):', 'niche-blog' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'avatar' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'avatar' ) ); ?>" value="<?php echo esc_attr( $instance['avatar'] ); ?>" />
		</p>
		<?php foreach ( array( 'facebook', 'twitter', 'instagram', 'linkedin' ) as $network ) : ?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( $network ) ); ?>"><?php echo esc_html( ucfirst( $network ) ); ?> URL:</label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( $network ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( $network ) ); ?>" value="<?php echo esc_attr( $instance[ $network ] ); ?>" />
			</p>
		<?php endforeach; ?>
		<?php
		return '';
	}

	/**
	 * Update widget.
	 *
	 * @param array $new_instance New instance.
	 * @param array $old_instance Old instance.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title']  = sanitize_text_field( $new_instance['title'] );
		$instance['bio']    = wp_kses_post( $new_instance['bio'] );
		$instance['avatar'] = esc_url_raw( $new_instance['avatar'] );

		foreach ( array( 'facebook', 'twitter', 'instagram', 'linkedin' ) as $network ) {
			$instance[ $network ] = esc_url_raw( $new_instance[ $network ] );
		}

		return $instance;
	}
}
