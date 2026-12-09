<?php
/**
 * Author profile fields.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Social profile fields shown on user edit screens.
 *
 * @param WP_User $user User object.
 * @return void
 */
function niche_blog_user_profile_fields( $user ) {
	$fields = array(
		'niche_blog_facebook'  => __( 'Facebook', 'niche-blog' ),
		'niche_blog_twitter'   => __( 'X', 'niche-blog' ),
		'niche_blog_instagram' => __( 'Instagram', 'niche-blog' ),
		'niche_blog_linkedin'  => __( 'LinkedIn', 'niche-blog' ),
	);
	?>
	<h2><?php esc_html_e( 'Niche Blog Author Links', 'niche-blog' ); ?></h2>

	<table class="form-table" role="presentation">
		<tbody>
			<?php wp_nonce_field( 'niche_blog_user_update', 'niche_blog_user_nonce' ); ?>
			<?php foreach ( $fields as $key => $label ) : ?>
				<tr>
					<th>
						<label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
					</th>
					<td>
						<input type="url" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( get_the_author_meta( $key, $user->ID ) ); ?>" class="regular-text" />
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}
add_action( 'show_user_profile', 'niche_blog_user_profile_fields' );
add_action( 'edit_user_profile', 'niche_blog_user_profile_fields' );

/**
 * Save the author profile fields.
 *
 * @param int $user_id User ID.
 * @return void
 */
function niche_blog_save_user_profile_fields( $user_id ) {
	if ( ! isset( $_POST['niche_blog_user_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['niche_blog_user_nonce'] ) ), 'niche_blog_user_update' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}

	$fields = array( 'niche_blog_facebook', 'niche_blog_twitter', 'niche_blog_instagram', 'niche_blog_linkedin' );

	foreach ( $fields as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_user_meta( $user_id, $key, esc_url_raw( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'personal_options_update', 'niche_blog_save_user_profile_fields' );
add_action( 'edit_user_profile_update', 'niche_blog_save_user_profile_fields' );
