<?php
/**
 * Compact admin notice: get Niche Blog PRO and leave a review.
 *
 * Shown only on the Dashboard, Appearance > Themes and the theme's own page, only to
 * users who can edit theme options, and never while the PRO plugin is active. When it
 * is dismissed it stays hidden for 7 days, then appears again, until PRO is active.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * User meta key that stores when the notice was last dismissed.
 *
 * @return string
 */
function niche_blog_notice_meta_key() {
	return 'niche_blog_pro_notice_dismissed_v2';
}

/**
 * Whether the notice should be shown on the current screen for the current user.
 *
 * @return bool
 */
function niche_blog_pro_notice_should_show() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return false;
	}

	if ( function_exists( 'niche_blog_pro_plugin_active' ) && niche_blog_pro_plugin_active() ) {
		return false;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'toplevel_page_niche-blog' ), true ) ) {
		return false;
	}

	$dismissed = (int) get_user_meta( get_current_user_id(), niche_blog_notice_meta_key(), true );

	return ! $dismissed || ( time() - $dismissed ) >= WEEK_IN_SECONDS;
}

/**
 * Print the notice.
 *
 * @return void
 */
function niche_blog_pro_notice() {
	if ( ! niche_blog_pro_notice_should_show() ) {
		return;
	}

	$buy_url    = 'https://buy.polar.sh/polar_cl_kW3rumGxmfW3Z3WxrTaUSjACnz3VJPTTo7zTh2dOT5A';
	$review_url = 'https://wordpress.org/support/theme/niche-blog/reviews/#new-post';
	?>
	<style>
		.nb-pro-notice { position: relative; overflow: hidden; display: flex; align-items: center; gap: 18px 24px; flex-wrap: wrap; margin: 16px 20px 6px 2px; padding: 20px 52px 20px 22px; border: 0; border-radius: 18px; background: linear-gradient(115deg, #312e81, #4338ca, #1d4ed8, #0e7490, #4338ca, #312e81); background-size: 400% 400%; animation: nb-notice-flow 22s ease-in-out infinite; box-shadow: 0 14px 34px rgba(49, 46, 129, .35); color: #e0e7ff; }
		.nb-pro-notice::before,
		.nb-pro-notice::after { content: ""; position: absolute; border-radius: 50%; pointer-events: none; filter: blur(40px); opacity: .45; }
		.nb-pro-notice::before { width: 220px; height: 220px; top: -90px; left: 30%; background: #a78bfa; animation: nb-notice-float 18s ease-in-out infinite; }
		.nb-pro-notice::after { width: 200px; height: 200px; bottom: -100px; right: 12%; background: #22d3ee; animation: nb-notice-float 24s ease-in-out infinite reverse; }
		.nb-pro-notice > * { position: relative; z-index: 1; }
		@keyframes nb-notice-flow { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
		@keyframes nb-notice-float { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(60px, 18px); } }
		@media (prefers-reduced-motion: reduce) { .nb-pro-notice, .nb-pro-notice::before, .nb-pro-notice::after { animation: none; } }
		.nb-pro-notice-icon { flex: 0 0 48px; display: grid; place-items: center; width: 48px; height: 48px; border-radius: 14px; background: rgba(255, 255, 255, .16); border: 1px solid rgba(255, 255, 255, .28); color: #fde68a; font-size: 24px; }
		.nb-pro-notice-body { flex: 1 1 340px; min-width: 0; }
		.nb-pro-notice .nb-pro-notice-title { margin: 0 0 3px; padding: 0; color: #fff; font-size: 17px; font-weight: 700; line-height: 1.35; }
		.nb-pro-notice .nb-pro-notice-text { margin: 0; padding: 0; color: #e0e7ff; font-size: 13px; line-height: 1.5; }
		.nb-pro-notice .nb-pro-notice-chips { display: flex; flex-wrap: wrap; gap: 6px; margin: 12px 0 0; padding: 0; list-style: none; }
		.nb-pro-notice .nb-pro-notice-chips li { margin: 0; padding: 3px 11px; border: 1px solid rgba(255, 255, 255, .26); border-radius: 999px; background: rgba(255, 255, 255, .12); color: #fff; font-size: 12px; line-height: 1.5; }
		.nb-pro-notice-actions { display: flex; flex-direction: column; align-items: stretch; gap: 10px; text-align: center; }
		.nb-pro-notice .nb-pro-notice-cta { display: inline-flex; justify-content: center; align-items: center; gap: 6px; padding: 11px 22px; border-radius: 12px; background: #fff; color: #312e81; font-size: 14px; font-weight: 800; line-height: 1.2; text-decoration: none; box-shadow: 0 8px 20px rgba(15, 23, 42, .3); transition: transform .2s ease, box-shadow .2s ease; }
		.nb-pro-notice .nb-pro-notice-cta:hover { background: #fef3c7; color: #312e81; transform: translateY(-2px); }
		.nb-pro-notice .nb-pro-notice-review { color: #e0e7ff; font-size: 13px; text-decoration: underline; text-underline-offset: 3px; }
		.nb-pro-notice .nb-pro-notice-review:hover { color: #fff; }
		.nb-pro-notice .nb-pro-notice-cta:focus-visible,
		.nb-pro-notice .nb-pro-notice-review:focus-visible,
		.nb-pro-notice .notice-dismiss:focus-visible { outline: 3px solid #fde68a; outline-offset: 2px; box-shadow: none; }
		.nb-pro-notice .notice-dismiss { top: 50%; right: 10px; transform: translateY(-50%); }
		.nb-pro-notice .notice-dismiss::before { color: #e0e7ff; }
		.nb-pro-notice .notice-dismiss:hover::before { color: #fff; }
		@media (max-width: 782px) { .nb-pro-notice { padding-right: 44px; } .nb-pro-notice-actions { width: 100%; } }
	</style>
	<div class="notice is-dismissible nb-pro-notice" data-nonce="<?php echo esc_attr( wp_create_nonce( 'niche_blog_dismiss_notice' ) ); ?>" role="region" aria-label="<?php esc_attr_e( 'Niche Blog PRO', 'niche-blog' ); ?>">
		<span class="nb-pro-notice-icon" aria-hidden="true">&#9733;</span>
		<div class="nb-pro-notice-body">
			<p class="nb-pro-notice-title"><?php esc_html_e( 'Make any website look pro, for less than a cup of coffee', 'niche-blog' ); ?> <span aria-hidden="true">&#9749;</span></p>
			<p class="nb-pro-notice-text"><?php esc_html_e( 'Blog, shop, business or portfolio: 60+ PRO features to make your site faster, sharper and easier to love.', 'niche-blog' ); ?></p>
			<ul class="nb-pro-notice-chips">
				<li><?php esc_html_e( 'Table of contents', 'niche-blog' ); ?></li>
				<li><?php esc_html_e( 'Reading progress bar', 'niche-blog' ); ?></li>
				<li><?php esc_html_e( 'Breadcrumbs', 'niche-blog' ); ?></li>
				<li><?php esc_html_e( 'Code copy button', 'niche-blog' ); ?></li>
				<li><?php esc_html_e( 'WebP and AVIF images', 'niche-blog' ); ?></li>
				<li><?php esc_html_e( 'Custom social icons', 'niche-blog' ); ?></li>
				<li><?php esc_html_e( 'Glass header', 'niche-blog' ); ?></li>
				<li><?php esc_html_e( 'Slide-out cart', 'niche-blog' ); ?></li>
				<li><?php esc_html_e( 'Works with WooCommerce', 'niche-blog' ); ?></li>
			</ul>
		</div>
		<div class="nb-pro-notice-actions">
			<a class="nb-pro-notice-cta nb-pro-notice-link" href="<?php echo esc_url( $buy_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Buy PRO now', 'niche-blog' ); ?> <span aria-hidden="true">&rarr;</span></a>
			<a class="nb-pro-notice-review nb-pro-notice-link" href="<?php echo esc_url( $review_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Love this theme? Leave a 5-star review', 'niche-blog' ); ?> &#9733;</a>
		</div>
	</div>
	<script>
	( function () {
		var notice = document.querySelector( '.nb-pro-notice' );

		if ( ! notice ) {
			return;
		}

		function dismiss() {
			var body = new URLSearchParams( { action: 'niche_blog_dismiss_notice', nonce: notice.getAttribute( 'data-nonce' ) } );

			fetch( <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, { method: 'POST', credentials: 'same-origin', keepalive: true, body: body } );
		}

		notice.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( '.notice-dismiss, .nb-pro-notice-link' ) ) {
				dismiss();
			}
		} );
	}() );
	</script>
	<?php
}
add_action( 'admin_notices', 'niche_blog_pro_notice' );

/**
 * Remember that the notice was dismissed (it comes back after a week).
 *
 * @return void
 */
function niche_blog_dismiss_notice() {
	check_ajax_referer( 'niche_blog_dismiss_notice', 'nonce' );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( null, 403 );
	}

	update_user_meta( get_current_user_id(), niche_blog_notice_meta_key(), time() );
	wp_send_json_success();
}
add_action( 'wp_ajax_niche_blog_dismiss_notice', 'niche_blog_dismiss_notice' );

/**
 * Whether the notice is currently allowed for this user (not dismissed within the last week).
 *
 * @return bool
 */
function niche_blog_pro_notice_enabled() {
	$dismissed = (int) get_user_meta( get_current_user_id(), niche_blog_notice_meta_key(), true );

	return ! $dismissed || ( time() - $dismissed ) >= WEEK_IN_SECONDS;
}

/**
 * Add a "Niche Blog PRO notice" checkbox to the Dashboard's Screen Options panel,
 * so a dismissed notice can be switched back on at any time.
 *
 * @param string    $settings Existing screen options markup.
 * @param WP_Screen $screen   Current screen.
 * @return string
 */
function niche_blog_pro_notice_screen_option( $settings, $screen ) {
	if ( ! $screen || 'dashboard' !== $screen->id || ! current_user_can( 'edit_theme_options' ) ) {
		return $settings;
	}

	if ( function_exists( 'niche_blog_pro_plugin_active' ) && niche_blog_pro_plugin_active() ) {
		return $settings;
	}

	$checkbox = sprintf(
		'<fieldset class="nb-notice-screen-option"><legend class="screen-layout">%1$s</legend><label for="nb-pro-notice-toggle"><input type="checkbox" id="nb-pro-notice-toggle" data-nonce="%2$s" %3$s /> %4$s</label></fieldset>',
		esc_html__( 'Niche Blog', 'niche-blog' ),
		esc_attr( wp_create_nonce( 'niche_blog_toggle_notice' ) ),
		checked( niche_blog_pro_notice_enabled(), true, false ),
		esc_html__( 'PRO notice', 'niche-blog' )
	);

	return $settings . $checkbox;
}
add_filter( 'screen_settings', 'niche_blog_pro_notice_screen_option', 10, 2 );

/**
 * Print the script that saves the Screen Options checkbox.
 *
 * @return void
 */
function niche_blog_pro_notice_screen_option_script() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || 'dashboard' !== $screen->id || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	?>
	<script>
	( function () {
		var box = document.getElementById( 'nb-pro-notice-toggle' );

		if ( ! box ) {
			return;
		}

		box.addEventListener( 'change', function () {
			var show = box.checked;
			var body = new URLSearchParams( { action: 'niche_blog_toggle_notice', nonce: box.getAttribute( 'data-nonce' ), show: show ? '1' : '0' } );

			fetch( <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, { method: 'POST', credentials: 'same-origin', body: body } ).then( function () {
				var notice = document.querySelector( '.nb-pro-notice' );

				if ( show ) {
					window.location.reload();
				} else if ( notice ) {
					notice.style.display = 'none';
				}
			} );
		} );
	}() );
	</script>
	<?php
}
add_action( 'admin_footer', 'niche_blog_pro_notice_screen_option_script' );

/**
 * Save the Screen Options choice: on clears the dismissal, off hides the notice for a week.
 *
 * @return void
 */
function niche_blog_toggle_notice() {
	check_ajax_referer( 'niche_blog_toggle_notice', 'nonce' );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( null, 403 );
	}

	if ( isset( $_POST['show'] ) && '1' === $_POST['show'] ) {
		delete_user_meta( get_current_user_id(), niche_blog_notice_meta_key() );
	} else {
		update_user_meta( get_current_user_id(), niche_blog_notice_meta_key(), time() );
	}

	wp_send_json_success();
}
add_action( 'wp_ajax_niche_blog_toggle_notice', 'niche_blog_toggle_notice' );
