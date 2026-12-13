<?php
/**
 * Suggested plugins: an admin notice, a card on the Niche Blog page and an
 * Appearance > Plugin Installer page.
 *
 * Every plugin comes from WordPress.org and is installed with WordPress's own installer,
 * so nothing is added unless the person clicks Install. The notice stays until it is closed.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugins that are suggested.
 *
 * @return array[] Each item: slug, name, description, icon, color and optional 'woo' => true.
 */
function niche_blog_suggested_plugins() {
	return array(
		array(
			'slug'        => 'editor-ui-tools',
			'name'        => __( 'Editor UI Tools', 'niche-blog' ),
			'description' => __( 'Pin the Block Inserter and Document Overview, move them left or right, and expand or collapse nested blocks.', 'niche-blog' ),
			'icon'        => 'dashicons-layout',
			'color'       => '#2563eb',
		),
		array(
			'slug'        => 'rhino-portfolio',
			'name'        => __( 'Rhino Portfolio', 'niche-blog' ),
			'description' => __( 'A lightweight portfolio plugin with case studies, dynamic blocks and AJAX filters.', 'niche-blog' ),
			'icon'        => 'dashicons-portfolio',
			'color'       => '#7c3aed',
		),
		array(
			'slug'        => 'opencode-ai-provider',
			'name'        => __( 'OpenCode AI Provider', 'niche-blog' ),
			'description' => __( 'Connects WordPress to OpenCode Zen language models through the PHP AI Client SDK.', 'niche-blog' ),
			'icon'        => 'dashicons-superhero-alt',
			'color'       => '#0891b2',
		),
		array(
			'slug'        => 'cleanverify-for-woocommerce',
			'name'        => __( 'CleanVerify for WooCommerce', 'niche-blog' ),
			'description' => __( 'Find and remove inactive customer accounts that have no orders.', 'niche-blog' ),
			'icon'        => 'dashicons-shield-alt',
			'color'       => '#059669',
			'woo'         => true,
		),
		array(
			'slug'        => 'change-woocommerce-product-author',
			'name'        => __( 'Change WooCommerce Product Author', 'niche-blog' ),
			'description' => __( 'Reassign product authors and bulk-transfer products between authors.', 'niche-blog' ),
			'icon'        => 'dashicons-businessperson',
			'color'       => '#d97706',
			'woo'         => true,
		),
	);
}

/**
 * Plugin file (folder/file.php) of an installed plugin by slug, or '' when it is not installed.
 *
 * @param string $slug Plugin slug.
 * @return string
 */
function niche_blog_suggested_plugin_file( $slug ) {
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	foreach ( array_keys( get_plugins() ) as $file ) {
		if ( 0 === strpos( $file, $slug . '/' ) ) {
			return $file;
		}
	}

	return '';
}

/**
 * Suggestions to show.
 *
 * @param bool $all True for the installer page (WooCommerce items are always listed),
 *                  false for the notice and card (WooCommerce items only with WooCommerce).
 * @return array[] Items with a 'state' key: active, installed or missing, and a 'file' key.
 */
function niche_blog_plugin_suggestion_items( $all = false ) {
	$items = array();

	foreach ( niche_blog_suggested_plugins() as $plugin ) {
		if ( ! $all && ! empty( $plugin['woo'] ) && ! class_exists( 'WooCommerce' ) ) {
			continue;
		}

		$file             = niche_blog_suggested_plugin_file( $plugin['slug'] );
		$plugin['file']   = $file;
		$plugin['state']  = '' === $file ? 'missing' : ( is_plugin_active( $file ) ? 'active' : 'installed' );
		$items[]          = $plugin;
	}

	return $items;
}

/**
 * Small inline SVG icons for the buttons (no icon font needed).
 *
 * @param string $name download|plug.
 * @return string
 */
function niche_blog_ps_icon( $name ) {
	$paths = array(
		'download' => '<path d="M12 3v11.2m0 0 4.2-4.2M12 14.2 7.8 10M5 18.5h14" />',
		'plug'     => '<path d="M9 3v5m6-5v5M6.5 8h11v3.5a5.5 5.5 0 0 1-11 0V8Zm5.5 9v4" />',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return '<svg class="nb-ps-svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Print the shared styles and the install script, once per page.
 *
 * @return void
 */
function niche_blog_plugin_cards_assets() {
	static $done = false;

	if ( $done ) {
		return;
	}

	$done = true;

	wp_enqueue_script( 'updates' );
	add_thickbox();
	?>
	<style>
		.nb-ps-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; margin: 0; padding: 0; list-style: none; }
		.nb-ps-card { --nb-ps: #2563eb; position: relative; overflow: hidden; display: flex; flex-direction: column; gap: 20px; margin: 0; padding: 26px 24px 22px; border: 1px solid #e2e8f0; border-radius: 20px; background: #fff; box-shadow: 0 2px 4px rgba(15, 23, 42, .04); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
		.nb-ps-card::before { content: ""; position: absolute; inset: 0 0 auto 0; height: 5px; background: linear-gradient(90deg, var(--nb-ps), color-mix(in srgb, var(--nb-ps) 40%, #fff)); }
		.nb-ps-card::after { content: ""; position: absolute; top: -70px; right: -70px; width: 190px; height: 190px; border-radius: 50%; background: radial-gradient(circle, color-mix(in srgb, var(--nb-ps) 16%, transparent), transparent 70%); pointer-events: none; }
		.nb-ps-card:hover { transform: translateY(-4px); border-color: color-mix(in srgb, var(--nb-ps) 40%, #e2e8f0); box-shadow: 0 20px 40px rgba(15, 23, 42, .12); }
		.nb-ps-card > * { position: relative; z-index: 1; }
		.nb-ps-icon { display: grid; place-items: center; width: 64px; height: 64px; border-radius: 18px; background: linear-gradient(145deg, var(--nb-ps), color-mix(in srgb, var(--nb-ps) 60%, #0f172a)); color: #fff; box-shadow: 0 10px 22px color-mix(in srgb, var(--nb-ps) 40%, transparent); }
		.nb-ps-icon .dashicons { width: 32px; height: 32px; font-size: 32px; }
		.nb-ps-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
		.nb-ps-tag { display: inline-block; padding: 3px 10px; border-radius: 999px; background: color-mix(in srgb, var(--nb-ps) 12%, #fff); color: var(--nb-ps); font-size: 11px; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; }
		.nb-ps-name { margin: 0 0 8px; padding: 0; color: #0f172a; font-size: 18px; font-weight: 800; line-height: 1.3; }
		.nb-ps-desc { margin: 0; padding: 0; color: #475569; font-size: 14px; line-height: 1.6; }
		.nb-ps-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px 16px; margin-top: auto; padding-top: 4px; }
		.nb-ps-actions .button-primary { display: inline-flex; align-items: center; gap: 6px; min-height: 42px; padding: 0 22px; border: 0; border-radius: 12px; background: var(--nb-ps); box-shadow: 0 8px 18px color-mix(in srgb, var(--nb-ps) 35%, transparent); font-size: 14px; font-weight: 700; transition: transform .2s ease, filter .2s ease; }
		.nb-ps-actions .button-primary:hover, .nb-ps-actions .button-primary:focus { background: var(--nb-ps); filter: brightness(.92); transform: translateY(-1px); }
		.nb-ps-actions .button-primary[disabled] { background: var(--nb-ps) !important; opacity: .6; color: #fff !important; }
		.nb-ps-actions .button-primary .nb-ps-svg { flex: 0 0 18px; width: 18px; height: 18px; display: block; }
		.nb-ps-actions .nb-ps-details { color: #334155; font-size: 13px; font-weight: 600; text-decoration: none; }
		.nb-ps-actions .nb-ps-details:hover { color: var(--nb-ps); text-decoration: underline; }
		.nb-ps-status { color: #475569; font-size: 12.5px; }
		.nb-ps-badge { display: inline-flex; align-items: center; gap: 6px; min-height: 42px; padding: 0 18px; border-radius: 12px; background: #dcfce7; color: #166534; font-size: 14px; font-weight: 700; }
		.nb-ps-badge .dashicons { width: 18px; height: 18px; font-size: 18px; }
		.nb-ps-card.is-busy { opacity: .8; }
		.nb-ps-hero { position: relative; overflow: hidden; display: flex; align-items: center; flex-wrap: wrap; gap: 20px 28px; margin: 0 0 24px; padding: 32px 34px; border-radius: 24px; background: linear-gradient(120deg, #1e1b4b, #312e81 35%, #1d4ed8 70%, #0e7490); background-size: 200% 200%; animation: nb-ps-flow 20s ease-in-out infinite; color: #e0e7ff; box-shadow: 0 18px 40px rgba(30, 27, 75, .3); }
		.nb-ps-hero::before, .nb-ps-hero::after { content: ""; position: absolute; border-radius: 50%; filter: blur(46px); opacity: .5; pointer-events: none; }
		.nb-ps-hero::before { width: 260px; height: 260px; top: -110px; right: 18%; background: #a78bfa; }
		.nb-ps-hero::after { width: 240px; height: 240px; bottom: -120px; left: 8%; background: #22d3ee; }
		.nb-ps-hero > * { position: relative; z-index: 1; }
		@keyframes nb-ps-flow { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
		@media (prefers-reduced-motion: reduce) { .nb-ps-hero { animation: none; } .nb-ps-card, .nb-ps-actions .button-primary { transition: none; } }
		.nb-ps-hero-icon { flex: 0 0 72px; display: grid; place-items: center; width: 72px; height: 72px; border-radius: 22px; background: rgba(255, 255, 255, .16); border: 1px solid rgba(255, 255, 255, .32); color: #fff; }
		.nb-ps-hero-icon .dashicons { width: 36px; height: 36px; font-size: 36px; }
		.nb-ps-hero-text { flex: 1 1 320px; min-width: 0; }
		.nb-ps-hero h2 { margin: 0 0 6px; padding: 0; color: #fff; font-size: 24px; font-weight: 800; line-height: 1.25; }
		.nb-ps-hero p { margin: 0; padding: 0; color: #dbeafe; font-size: 14.5px; line-height: 1.6; }
		.nb-ps-hero-meta { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
		.nb-ps-hero-meta span { padding: 4px 12px; border: 1px solid rgba(255, 255, 255, .3); border-radius: 999px; background: rgba(255, 255, 255, .12); color: #fff; font-size: 12.5px; font-weight: 600; }
		.nb-ps-hero-cta { display: inline-flex; align-items: center; gap: 8px; padding: 14px 26px; border-radius: 14px; background: #fff; color: #312e81; font-size: 15px; font-weight: 800; text-decoration: none; box-shadow: 0 12px 26px rgba(15, 23, 42, .3); transition: transform .2s ease, background .2s ease; }
		.nb-ps-hero-cta:hover, .nb-ps-hero-cta:focus { background: #fef3c7; color: #312e81; transform: translateY(-2px); }
		.nb-plugin-suggest.notice { margin: 16px 20px 8px 2px; padding: 18px; border: 0; border-radius: 26px; background: #f1f5f9; box-shadow: 0 10px 28px rgba(15, 23, 42, .1); }
		.nb-plugin-suggest .nb-ps-hero { margin-right: 0; padding: 24px 26px; }
		.nb-plugin-suggest .notice-dismiss { top: 26px; right: 26px; }
		.nb-plugin-suggest .notice-dismiss::before { color: #fff; }
		.nb-ps-section.nb-admin-section-card { padding: 22px; }
		.nb-ps-wrap { max-width: 1200px; }
		.nb-ps-wrap h1 { margin-bottom: 16px; }
		.nb-ps-cta-strip { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin: 0 0 20px; }
		.nb-ps-cta { --c: #2563eb; position: relative; overflow: hidden; display: flex; align-items: center; gap: 14px; padding: 18px 20px; border: 1px solid color-mix(in srgb, var(--c) 22%, #e2e8f0); border-radius: 18px; background: linear-gradient(135deg, color-mix(in srgb, var(--c) 10%, #fff), #fff); color: #0f172a; text-decoration: none; transition: transform .2s ease, box-shadow .2s ease; }
		.nb-ps-cta:hover, .nb-ps-cta:focus { transform: translateY(-3px); box-shadow: 0 14px 28px color-mix(in srgb, var(--c) 22%, transparent); color: #0f172a; }
		.nb-ps-cta-icon { flex: 0 0 46px; display: grid; place-items: center; width: 46px; height: 46px; border-radius: 14px; background: var(--c); color: #fff; }
		.nb-ps-cta-icon .dashicons { width: 24px; height: 24px; font-size: 24px; }
		.nb-ps-cta strong { display: block; font-size: 15px; line-height: 1.3; }
		.nb-ps-cta em { display: block; margin-top: 2px; color: #475569; font-size: 12.5px; font-style: normal; line-height: 1.4; }
		.nb-ps-cta-go { margin-left: auto; color: var(--c); font-size: 20px; font-weight: 700; }
		@media (max-width: 782px) { .nb-ps-hero { padding: 24px 20px; } .nb-ps-grid { grid-template-columns: 1fr; } }
	</style>
	<script>
	( function () {
		var strings = {
			installing: <?php echo wp_json_encode( __( 'Installing...', 'niche-blog' ) ); ?>,
			activate: <?php echo wp_json_encode( __( 'Activate', 'niche-blog' ) ); ?>,
			installed: <?php echo wp_json_encode( __( 'Installed', 'niche-blog' ) ); ?>,
			failed: <?php echo wp_json_encode( __( 'Install failed. Try Plugins > Add New.', 'niche-blog' ) ); ?>,
			plug: <?php echo wp_json_encode( niche_blog_ps_icon( 'plug' ) ); ?>
		};

		document.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '.nb-ps-install' );

			if ( ! button || ! window.wp || ! wp.updates ) {
				return;
			}

			var card = button.closest( '.nb-ps-card' );
			var status = card.querySelector( '.nb-ps-status' );

			button.disabled = true;
			card.classList.add( 'is-busy' );
			status.textContent = strings.installing;

			wp.updates.installPlugin( {
				slug: card.getAttribute( 'data-slug' ),
				success: function ( response ) {
					card.classList.remove( 'is-busy' );
					status.textContent = strings.installed;

					if ( response && response.activateUrl ) {
						var link = document.createElement( 'a' );
						link.className = 'button button-primary';
						link.href = response.activateUrl;
						link.innerHTML = strings.plug;
						link.appendChild( document.createTextNode( strings.activate ) );
						button.replaceWith( link );
					} else {
						button.remove();
					}
				},
				error: function () {
					card.classList.remove( 'is-busy' );
					button.disabled = false;
					status.textContent = strings.failed;
				}
			} );
		} );
	}() );
	</script>
	<?php
}

/**
 * Print the plugin cards.
 *
 * @param array[] $items Items from niche_blog_plugin_suggestion_items().
 * @return void
 */
function niche_blog_plugin_cards( $items ) {
	niche_blog_plugin_cards_assets();
	?>
	<ul class="nb-ps-grid">
		<?php foreach ( $items as $item ) : ?>
			<li class="nb-ps-card" data-slug="<?php echo esc_attr( $item['slug'] ); ?>" style="--nb-ps: <?php echo esc_attr( $item['color'] ); ?>">
				<div class="nb-ps-head">
					<span class="nb-ps-icon" aria-hidden="true"><span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>"></span></span>
					<span class="nb-ps-tag"><?php echo ! empty( $item['woo'] ) ? esc_html__( 'WooCommerce', 'niche-blog' ) : esc_html__( 'Free plugin', 'niche-blog' ); ?></span>
				</div>
				<div>
					<p class="nb-ps-name"><?php echo esc_html( $item['name'] ); ?></p>
					<p class="nb-ps-desc"><?php echo esc_html( $item['description'] ); ?></p>
				</div>
				<div class="nb-ps-actions">
					<?php if ( 'active' === $item['state'] ) : ?>
						<span class="nb-ps-badge"><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span><?php esc_html_e( 'Active', 'niche-blog' ); ?></span>
					<?php elseif ( 'installed' === $item['state'] ) : ?>
						<?php if ( current_user_can( 'activate_plugins' ) ) : ?>
							<a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $item['file'] ) ), 'activate-plugin_' . $item['file'] ) ); ?>"><?php echo niche_blog_ps_icon( 'plug' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Activate', 'niche-blog' ); ?></a>
						<?php endif; ?>
					<?php else : ?>
						<button type="button" class="button button-primary nb-ps-install"><?php echo niche_blog_ps_icon( 'download' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Install now', 'niche-blog' ); ?></button>
					<?php endif; ?>
					<a class="nb-ps-details thickbox open-plugin-details-modal" href="<?php echo esc_url( self_admin_url( 'plugin-install.php?tab=plugin-information&plugin=' . $item['slug'] . '&TB_iframe=true&width=772&height=600' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: plugin name. */ __( 'More information about %s', 'niche-blog' ), $item['name'] ) ); ?>" data-title="<?php echo esc_attr( $item['name'] ); ?>"><?php esc_html_e( 'Details', 'niche-blog' ); ?> &rarr;</a>
					<span class="nb-ps-status" aria-live="polite"></span>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/**
 * Whether the notice is still wanted (until it is closed).
 *
 * @return bool
 */
function niche_blog_plugin_suggestions_wanted() {
	return 'dismissed' !== get_option( 'niche_blog_plugin_suggestions' ) && current_user_can( 'install_plugins' );
}

/**
 * Print the heading bar used by the notice, the card and the installer page.
 *
 * @return void
 */
function niche_blog_plugin_banner( $show_cta = false ) {
	$all    = niche_blog_plugin_suggestion_items( true );
	$active = count( wp_list_filter( $all, array( 'state' => 'active' ) ) );
	?>
	<div class="nb-ps-hero">
		<span class="nb-ps-hero-icon" aria-hidden="true"><span class="dashicons dashicons-admin-plugins"></span></span>
		<div class="nb-ps-hero-text">
			<h2><?php esc_html_e( 'Get more from your new theme', 'niche-blog' ); ?></h2>
			<p><?php esc_html_e( 'Hand-picked free plugins from WordPress.org that go well with Niche Blog. Install only what you need, one click each.', 'niche-blog' ); ?></p>
			<div class="nb-ps-hero-meta">
				<span><?php esc_html_e( '100% free', 'niche-blog' ); ?></span>
				<span><?php esc_html_e( 'From WordPress.org', 'niche-blog' ); ?></span>
				<span><?php echo esc_html( sprintf( /* translators: 1: active plugins, 2: total plugins. */ __( '%1$d of %2$d active', 'niche-blog' ), $active, count( $all ) ) ); ?></span>
			</div>
		</div>
		<?php if ( $show_cta ) : ?>
			<a class="nb-ps-hero-cta" href="<?php echo esc_url( admin_url( 'themes.php?page=niche-blog-plugins' ) ); ?>"><?php esc_html_e( 'Open Plugin Installer', 'niche-blog' ); ?> <span aria-hidden="true">&rarr;</span></a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * The admin notice. It stays on the main screens until it is closed.
 *
 * @return void
 */
function niche_blog_plugin_suggestions_notice() {
	if ( ! niche_blog_plugin_suggestions_wanted() ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'plugins', 'toplevel_page_niche-blog' ), true ) ) {
		return;
	}

	$items = niche_blog_plugin_suggestion_items();

	if ( ! $items ) {
		return;
	}
	?>
	<div class="notice is-dismissible nb-plugin-suggest" data-nonce="<?php echo esc_attr( wp_create_nonce( 'niche_blog_dismiss_plugin_suggestions' ) ); ?>" role="region" aria-label="<?php esc_attr_e( 'Suggested plugins', 'niche-blog' ); ?>">
		<?php
		niche_blog_plugin_banner( true );
		niche_blog_plugin_cards( $items );
		?>
	</div>
	<script>
	( function () {
		var box = document.querySelector( '.nb-plugin-suggest' );

		if ( ! box ) {
			return;
		}

		box.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( '.notice-dismiss' ) ) {
				fetch( <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, {
					method: 'POST',
					credentials: 'same-origin',
					keepalive: true,
					body: new URLSearchParams( { action: 'niche_blog_dismiss_plugin_suggestions', nonce: box.getAttribute( 'data-nonce' ) } )
				} );
			}
		} );
	}() );
	</script>
	<?php
}
add_action( 'admin_notices', 'niche_blog_plugin_suggestions_notice', 5 );

/**
 * Card shown on the Niche Blog page.
 *
 * @return void
 */
function niche_blog_plugin_suggestions_card() {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}

	$items = niche_blog_plugin_suggestion_items();

	if ( ! $items ) {
		return;
	}
	?>
	<section class="nb-admin-section-card nb-ps-section">
		<?php niche_blog_plugin_banner( true ); ?>
		<?php niche_blog_plugin_cards( $items ); ?>
	</section>
	<?php
}

/**
 * Add Appearance > Plugin Installer.
 *
 * @return void
 */
function niche_blog_plugin_installer_menu() {
	add_theme_page(
		__( 'Plugin Installer', 'niche-blog' ),
		__( 'Plugin Installer', 'niche-blog' ),
		'install_plugins',
		'niche-blog-plugins',
		'niche_blog_plugin_installer_page'
	);
}
add_action( 'admin_menu', 'niche_blog_plugin_installer_menu' );

/**
 * Appearance > Plugin Installer page.
 *
 * @return void
 */
function niche_blog_plugin_installer_page() {
	if ( ! current_user_can( 'install_plugins' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'niche-blog' ) );
	}
	?>
	<div class="wrap nb-ps-wrap">
		<h1><?php esc_html_e( 'Plugin Installer', 'niche-blog' ); ?></h1>
		<?php niche_blog_plugin_banner(); ?>
		<?php niche_blog_plugin_cards( niche_blog_plugin_suggestion_items( true ) ); ?>
	</div>
	<?php
}

/**
 * Stop showing the notice once it is closed.
 *
 * @return void
 */
function niche_blog_dismiss_plugin_suggestions() {
	check_ajax_referer( 'niche_blog_dismiss_plugin_suggestions', 'nonce' );

	if ( ! current_user_can( 'install_plugins' ) ) {
		wp_send_json_error( null, 403 );
	}

	update_option( 'niche_blog_plugin_suggestions', 'dismissed', false );
	wp_send_json_success();
}
add_action( 'wp_ajax_niche_blog_dismiss_plugin_suggestions', 'niche_blog_dismiss_plugin_suggestions' );

/**
 * Show the notice again when the theme is activated.
 *
 * @return void
 */
function niche_blog_plugin_suggestions_reset() {
	delete_option( 'niche_blog_plugin_suggestions' );
}
add_action( 'after_switch_theme', 'niche_blog_plugin_suggestions_reset' );

/**
 * Row of call-to-action tiles at the top of the Niche Blog dashboard.
 *
 * @return void
 */
function niche_blog_dashboard_cta_strip() {
	niche_blog_plugin_cards_assets();

	$tiles = array(
		array(
			'url'   => admin_url( 'themes.php?page=niche-blog-plugins' ),
			'icon'  => 'dashicons-admin-plugins',
			'color' => '#7c3aed',
			'title' => __( 'Install helpful plugins', 'niche-blog' ),
			'text'  => __( 'Free picks, one click each', 'niche-blog' ),
		),
		array(
			'url'   => 'https://wordpress.org/support/theme/niche-blog/reviews/#new-post',
			'icon'  => 'dashicons-star-filled',
			'color' => '#d97706',
			'title' => __( 'Love the theme?', 'niche-blog' ),
			'text'  => __( 'Leave a 5-star review', 'niche-blog' ),
		),
	);
	?>
	<div class="nb-ps-cta-strip">
		<?php foreach ( $tiles as $tile ) : ?>
			<a class="nb-ps-cta" style="--c: <?php echo esc_attr( $tile['color'] ); ?>" href="<?php echo esc_url( $tile['url'] ); ?>"<?php echo 0 === strpos( $tile['url'], 'https://' ) ? ' target="_blank" rel="noopener"' : ''; ?>>
				<span class="nb-ps-cta-icon" aria-hidden="true"><span class="dashicons <?php echo esc_attr( $tile['icon'] ); ?>"></span></span>
				<span><strong><?php echo esc_html( $tile['title'] ); ?></strong><em><?php echo esc_html( $tile['text'] ); ?></em></span>
				<span class="nb-ps-cta-go" aria-hidden="true">&rarr;</span>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Add a "Plugin installer message" checkbox to Screen Options (Dashboard and Plugins),
 * so the suggestion notice can be switched off and on again at any time.
 *
 * @param string    $settings Existing screen options markup.
 * @param WP_Screen $screen   Current screen.
 * @return string
 */
function niche_blog_plugin_suggestions_screen_option( $settings, $screen ) {
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins' ), true ) || ! current_user_can( 'install_plugins' ) ) {
		return $settings;
	}

	$checkbox = sprintf(
		'<fieldset class="nb-ps-screen-option"><legend class="screen-layout">%1$s</legend><label for="nb-ps-toggle"><input type="checkbox" id="nb-ps-toggle" data-nonce="%2$s" %3$s /> %4$s</label></fieldset>',
		esc_html__( 'Niche Blog plugin installer', 'niche-blog' ),
		esc_attr( wp_create_nonce( 'niche_blog_toggle_plugin_suggestions' ) ),
		checked( 'dismissed' !== get_option( 'niche_blog_plugin_suggestions' ), true, false ),
		esc_html__( 'Plugin installer message', 'niche-blog' )
	);

	return $settings . $checkbox;
}
add_filter( 'screen_settings', 'niche_blog_plugin_suggestions_screen_option', 11, 2 );

/**
 * Script that saves the Screen Options checkbox.
 *
 * @return void
 */
function niche_blog_plugin_suggestions_screen_option_script() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins' ), true ) || ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	?>
	<script>
	( function () {
		var box = document.getElementById( 'nb-ps-toggle' );

		if ( ! box ) {
			return;
		}

		box.addEventListener( 'change', function () {
			var show = box.checked;
			var body = new URLSearchParams( { action: 'niche_blog_toggle_plugin_suggestions', nonce: box.getAttribute( 'data-nonce' ), show: show ? '1' : '0' } );

			fetch( <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, { method: 'POST', credentials: 'same-origin', body: body } ).then( function () {
				var notice = document.querySelector( '.nb-plugin-suggest' );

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
add_action( 'admin_footer', 'niche_blog_plugin_suggestions_screen_option_script' );

/**
 * Save the Screen Options choice.
 *
 * @return void
 */
function niche_blog_toggle_plugin_suggestions() {
	check_ajax_referer( 'niche_blog_toggle_plugin_suggestions', 'nonce' );

	if ( ! current_user_can( 'install_plugins' ) ) {
		wp_send_json_error( null, 403 );
	}

	if ( isset( $_POST['show'] ) && '1' === $_POST['show'] ) {
		delete_option( 'niche_blog_plugin_suggestions' );
	} else {
		update_option( 'niche_blog_plugin_suggestions', 'dismissed', false );
	}

	wp_send_json_success();
}
add_action( 'wp_ajax_niche_blog_toggle_plugin_suggestions', 'niche_blog_toggle_plugin_suggestions' );
