<?php
/**
 * Niche Blog dashboard: settings, health checks and page renderer.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings shown on the dashboard, grouped by section.
 *
 * Each toggle maps to a theme_mod so the Customizer and the front end stay in
 * sync with this page.
 *
 * @return array
 */
function niche_blog_dashboard_settings() {
	$sections = array(
		'seo'         => array(
			'title'  => __( 'SEO & search visibility', 'niche-blog' ),
			'icon'   => 'dashicons-search',
			'intro'  => __( 'Structured data and social cards that help search engines understand and rank your content.', 'niche-blog' ),
			'toggles' => array(
				'seo_schema'   => array( __( 'Structured data (JSON-LD)', 'niche-blog' ), __( 'Outputs WebSite, Organization, Article, Author and Breadcrumb schema as one linked graph.', 'niche-blog' ), true ),
				'seo_meta'     => array( __( 'Meta description & social cards', 'niche-blog' ), __( 'Adds a meta description plus Open Graph and X (Twitter) card tags for every page.', 'niche-blog' ), true ),
			),
		),
		'images'      => array(
			'title'   => __( 'Images', 'niche-blog' ),
			'icon'    => 'dashicons-format-image',
			'intro'   => __( 'How images load and are viewed. Image shape and corners are in the Customizer under Niche Blog Options > Images.', 'niche-blog' ),
			'toggles' => array(
				'perf_lcp_priority'       => array( __( 'Prioritize the first image', 'niche-blog' ), __( 'Adds high fetch priority and skips lazy loading for the top image.', 'niche-blog' ), true ),
				'perf_lazy_load'          => array( __( 'Lazy load images', 'niche-blog' ), __( 'Loads below-the-fold images only when they are about to appear.', 'niche-blog' ), true ),
				'perf_lightbox'           => array( __( 'Image lightbox', 'niche-blog' ), __( 'Click an image in your content to view it larger (WordPress 6.4+).', 'niche-blog' ), false ),
			),
		),
		'speed'       => array(
			'title'  => __( 'Speed', 'niche-blog' ),
			'icon'   => 'dashicons-performance',
			'intro'  => __( 'Smaller pages, fewer requests and a faster Largest Contentful Paint.', 'niche-blog' ),
			'toggles' => array(
				'perf_defer_scripts'      => array( __( 'Defer theme scripts', 'niche-blog' ), __( 'Loads theme JavaScript without blocking rendering (WordPress 6.3+).', 'niche-blog' ), true ),
				'perf_remove_dashicons'   => array( __( 'Skip Dashicons for visitors', 'niche-blog' ), __( 'Saves an extra stylesheet request for logged-out visitors.', 'niche-blog' ), true ),
				'perf_disable_emojis'     => array( __( 'Disable emoji scripts', 'niche-blog' ), __( 'Removes the legacy emoji script and styles.', 'niche-blog' ), true ),
				'perf_disable_embeds'     => array( __( 'Disable wp-embed script', 'niche-blog' ), __( 'Stops other sites from embedding yours as an oEmbed card.', 'niche-blog' ), true ),
				'perf_bfcache'            => array( __( 'Back/forward cache', 'niche-blog' ), __( 'Lets browsers restore pages instantly on Back and Forward.', 'niche-blog' ), true ),
				'perf_instant_navigation' => array( __( 'Prefetch links on hover', 'niche-blog' ), __( 'Starts loading a page as the visitor hovers over its link.', 'niche-blog' ), false ),
				'perf_local_fonts'        => array( __( 'Load Google Fonts locally', 'niche-blog' ), __( 'Serves the theme fonts from your own site instead of Google.', 'niche-blog' ), true ),
				'perf_css_preload'        => array( __( 'CSS preload', 'niche-blog' ), __( 'Starts downloading the theme stylesheet earlier.', 'niche-blog' ), false ),
				'perf_scroll_to_id'       => array( __( 'Scroll to ID', 'niche-blog' ), __( 'Smooth in-page anchor scrolling that stops below the sticky header.', 'niche-blog' ), false ),
				'perf_optimized_group'    => array( __( 'Optimized Group block', 'niche-blog' ), __( 'Removes the extra inner wrapper of older Group blocks.', 'niche-blog' ), false ),
				'perf_microdata'          => array( __( 'Microdata schema', 'niche-blog' ), __( 'Adds schema.org microdata attributes to the page markup.', 'niche-blog' ), false ),
				'perf_disable_sitemap'    => array( __( 'Disable default sitemap', 'niche-blog' ), __( 'Turns off /wp-sitemap.xml. Use when an SEO plugin provides your sitemap.', 'niche-blog' ), false ),
			),
		),
		'experience'  => array(
			'title'  => __( 'Reader experience', 'niche-blog' ),
			'icon'   => 'dashicons-book-alt',
			'intro'  => __( 'Features that keep readers on the page longer.', 'niche-blog' ),
			'toggles' => array(
				'show_related_posts' => array( __( 'Related posts', 'niche-blog' ), __( 'Shows matching articles after each post.', 'niche-blog' ), true ),
				'show_share_buttons' => array( __( 'Share buttons', 'niche-blog' ), __( 'Facebook, X, LinkedIn, WhatsApp and copy link.', 'niche-blog' ), true ),
				'heading_anchors'    => array( __( 'Heading anchor links', 'niche-blog' ), __( 'Adds IDs and # links to headings so sections can be linked and cited.', 'niche-blog' ), true ),
				'show_back_to_top'   => array( __( 'Back-to-top button', 'niche-blog' ), __( 'Floating button that returns readers to the top.', 'niche-blog' ), true ),
				'dark_mode_toggle'   => array( __( 'Dark mode toggle', 'niche-blog' ), __( 'Lets visitors switch between light and dark.', 'niche-blog' ), true ),
			),
		),
	);

	// Options that belong to Niche Blog PRO are not shown without the PRO plugin.
	if ( ! defined( 'NICHE_BLOG_PRO_VERSION' ) && function_exists( 'niche_blog_pro_lock_groups' ) ) {
		$locked = array();

		foreach ( niche_blog_pro_lock_groups() as $group ) {
			$locked = array_merge( $locked, array_keys( $group['settings'] ) );
		}

		foreach ( $sections as $section_key => $section ) {
			$sections[ $section_key ]['toggles'] = array_diff_key( $section['toggles'], array_flip( $locked ) );
		}
	}

	return $sections;
}

/**
 * Store the submitted dashboard values.
 *
 * @return string Count of switches that are on, such as "9/16".
 */
function niche_blog_dashboard_apply_post() {
	$on  = 0;
	$all = 0;

	foreach ( niche_blog_dashboard_settings() as $section ) {
		foreach ( $section['toggles'] as $key => $toggle ) {
			$value = isset( $_POST[ $key ] ) && '1' === $_POST[ $key ]; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified by the caller.
			set_theme_mod( $key, $value );
			++$all;
			if ( $value ) {
				++$on;
			}
		}
	}

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified by the caller.
	$twitter = isset( $_POST['seo_twitter_handle'] ) ? sanitize_text_field( wp_unslash( $_POST['seo_twitter_handle'] ) ) : '';
	set_theme_mod( 'seo_twitter_handle', preg_replace( '/[^A-Za-z0-9_]/', '', ltrim( $twitter, '@' ) ) );

	$image = isset( $_POST['seo_default_image'] ) ? esc_url_raw( wp_unslash( $_POST['seo_default_image'] ) ) : '';
	set_theme_mod( 'seo_default_image', $image );

	$type = isset( $_POST['seo_publisher_type'] ) ? sanitize_key( wp_unslash( $_POST['seo_publisher_type'] ) ) : 'organization';
	set_theme_mod( 'seo_publisher_type', in_array( $type, array( 'organization', 'person' ), true ) ? $type : 'organization' );
	// phpcs:enable WordPress.Security.NonceVerification.Missing

	return $on . '/' . $all;
}

/**
 * Save the dashboard form (full page post, used without JavaScript).
 *
 * @return void
 */
function niche_blog_save_dashboard_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'niche-blog' ), 403 );
	}

	check_admin_referer( 'niche_blog_dashboard_save', 'niche_blog_dashboard_nonce' );

	niche_blog_dashboard_apply_post();

	wp_safe_redirect( add_query_arg( array( 'page' => 'niche-blog', 'nb-updated' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_niche_blog_save_dashboard', 'niche_blog_save_dashboard_settings' );

/**
 * Save the dashboard form in the background.
 *
 * @return void
 */
function niche_blog_save_dashboard_ajax() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( null, 403 );
	}

	check_ajax_referer( 'niche_blog_dashboard_save', 'niche_blog_dashboard_nonce' );

	wp_send_json_success( array( 'count' => niche_blog_dashboard_apply_post() ) );
}
add_action( 'wp_ajax_niche_blog_save_dashboard', 'niche_blog_save_dashboard_ajax' );

/**
 * Detect the active SEO plugin name.
 *
 * @return string
 */
function niche_blog_detected_seo_plugin() {
	$map = array(
		'WPSEO_VERSION'             => 'Yoast SEO',
		'RANK_MATH_VERSION'         => 'Rank Math',
		'AIOSEO_VERSION'            => 'All in One SEO',
		'SEOPRESS_VERSION'          => 'SEOPress',
		'THE_SEO_FRAMEWORK_VERSION' => 'The SEO Framework',
		'SLIM_SEO_VER'              => 'Slim SEO',
	);

	foreach ( $map as $constant => $name ) {
		if ( defined( $constant ) ) {
			return $name;
		}
	}

	return '';
}

/**
 * Build the site health checklist.
 *
 * @return array<int, array{status:string,label:string,detail:string,url:string}>
 */
function niche_blog_dashboard_checks() {
	$checks     = array();
	$seo_plugin = niche_blog_detected_seo_plugin();
	$sitemaps   = function_exists( 'wp_sitemaps_get_server' ) && wp_sitemaps_get_server()->sitemaps_enabled();

	$add = function ( $ok, $label, $good, $bad, $url = '', $level = 'warn' ) use ( &$checks ) {
		$checks[] = array(
			'status' => $ok ? 'good' : $level,
			'label'  => $label,
			'detail' => $ok ? $good : $bad,
			'url'    => $url,
		);
	};

	if ( $seo_plugin ) {
		$add( true, __( 'SEO plugin detected', 'niche-blog' ), sprintf( /* translators: %s: plugin name. */ __( '%s handles meta tags and schema, so Niche Blog pauses its own to avoid duplicates.', 'niche-blog' ), $seo_plugin ), '' );
	}

	$add( (bool) get_option( 'blog_public' ), __( 'Search engine visibility', 'niche-blog' ), __( 'Search engines are allowed to index this site.', 'niche-blog' ), __( 'Your site is hidden from search engines. Untick "Discourage search engines" in Settings > Reading.', 'niche-blog' ), admin_url( 'options-reading.php' ), 'bad' );
	$add( '' !== trim( (string) get_bloginfo( 'description' ) ), __( 'Site tagline', 'niche-blog' ), __( 'A tagline is set and is used as the default meta description.', 'niche-blog' ), __( 'Add a tagline. It becomes the fallback meta description.', 'niche-blog' ), admin_url( 'options-general.php' ) );
	$add( (bool) get_option( 'permalink_structure' ), __( 'Pretty permalinks', 'niche-blog' ), __( 'Readable URLs are enabled.', 'niche-blog' ), __( 'Switch from "Plain" to "Post name" in Settings > Permalinks.', 'niche-blog' ), admin_url( 'options-permalink.php' ) );
	$add( $sitemaps, __( 'XML sitemap', 'niche-blog' ), __( 'WordPress sitemap is available at /wp-sitemap.xml.', 'niche-blog' ), __( 'The core sitemap is disabled. Search engines and llms.txt rely on it.', 'niche-blog' ), home_url( '/wp-sitemap.xml' ) );
	$add( has_custom_logo() || has_site_icon(), __( 'Logo or site icon', 'niche-blog' ), __( 'A logo or icon is available for schema and social cards.', 'niche-blog' ), __( 'Set a logo or site icon so Organization schema and share previews have an image.', 'niche-blog' ), admin_url( 'customize.php?autofocus[section]=title_tagline' ) );
	$add( is_ssl() || 0 === strpos( home_url(), 'https://' ), __( 'HTTPS', 'niche-blog' ), __( 'The site uses HTTPS.', 'niche-blog' ), __( 'The site is not on HTTPS. Search engines favor secure sites.', 'niche-blog' ), admin_url( 'options-general.php' ), 'info' );
	$add( (bool) get_theme_mod( 'seo_schema', true ) || (bool) $seo_plugin, __( 'Structured data', 'niche-blog' ), __( 'JSON-LD schema is being output.', 'niche-blog' ), __( 'Structured data is switched off.', 'niche-blog' ), '', 'info' );

	$missing = get_posts(
		array(
			'numberposts'    => 100,
			'fields'         => 'ids',
			'post_status'    => 'publish',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_thumbnail_id',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	);
	$add(
		empty( $missing ),
		__( 'Featured images', 'niche-blog' ),
		__( 'Your latest posts all have a featured image.', 'niche-blog' ),
		sprintf( /* translators: %d: number of posts. */ _n( '%d recent post has no featured image. Social cards and schema fall back to your default image.', '%d recent posts have no featured image. Social cards and schema fall back to your default image.', count( $missing ), 'niche-blog' ), count( $missing ) ),
		admin_url( 'edit.php' ),
		'info'
	);

	$add( version_compare( PHP_VERSION, '8.1', '>=' ), __( 'PHP version', 'niche-blog' ), sprintf( /* translators: %s: PHP version. */ __( 'PHP %s is running.', 'niche-blog' ), PHP_VERSION ), sprintf( /* translators: %s: PHP version. */ __( 'PHP %s works, but 8.1 or newer is faster and better supported.', 'niche-blog' ), PHP_VERSION ), '', 'info' );
	$add( wp_using_ext_object_cache(), __( 'Object cache', 'niche-blog' ), __( 'A persistent object cache is active.', 'niche-blog' ), __( 'No persistent object cache. A caching plugin or host cache helps busy sites.', 'niche-blog' ), '', 'info' );

	return $checks;
}

/**
 * Render a toggle switch.
 *
 * @param string $key     Theme mod key.
 * @param array  $toggle  Label, description, default.
 * @return void
 */
function niche_blog_dashboard_toggle( $key, $toggle ) {
	$checked = (bool) get_theme_mod( $key, $toggle[2] );
	?>
	<label class="nb-admin-toggle" for="nb-<?php echo esc_attr( $key ); ?>">
		<span class="nb-admin-thumb" aria-hidden="true"><svg viewBox="0 0 320 180" focusable="false"><use href="<?php echo esc_url( get_theme_file_uri( 'assets/images/dashboard-previews.svg' ) . '#' . $key ); ?>"></use></svg></span>
		<input type="checkbox" id="nb-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="1" <?php checked( $checked ); ?> />
		<span class="nb-admin-toggle-track" aria-hidden="true"></span>
		<span class="nb-admin-toggle-text">
			<strong><?php echo esc_html( $toggle[0] ); ?></strong>
			<span><?php echo esc_html( $toggle[1] ); ?></span>
		</span>
	</label>
	<?php
}

/**
 * Current dashboard tab: dashboard, pro or about.
 *
 * @return string
 */
function niche_blog_dashboard_tab() {
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	return in_array( $tab, array( 'pro', 'about' ), true ) ? $tab : 'dashboard';
}

/**
 * Whether the dashboard uses the full-width layout (saved per user).
 *
 * @return bool
 */
function niche_blog_dashboard_is_wide() {
	return (bool) get_user_meta( get_current_user_id(), 'nb_admin_wide', true );
}

/**
 * Save the layout choice from the header link.
 *
 * @return void
 */
function niche_blog_dashboard_maybe_set_layout() {
	if ( ! isset( $_GET['nb-layout'] ) || ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'nb_layout' ) ) {
		return;
	}

	if ( 'wide' === sanitize_key( wp_unslash( $_GET['nb-layout'] ) ) ) {
		update_user_meta( get_current_user_id(), 'nb_admin_wide', 1 );
	} else {
		delete_user_meta( get_current_user_id(), 'nb_admin_wide' );
	}
}

/**
 * Render the "get PRO" promotion card.
 *
 * Shown only inside the theme's own dashboard page (never as a site-wide admin notice).
 *
 * @param string $url        Purchase URL.
 * @param int    $count      Number of PRO features.
 * @param bool   $show_link  Whether to show the "See all PRO features" link.
 * @return void
 */
function niche_blog_dashboard_pro_promo( $url, $count, $show_link = true ) {
	$benefits = array(
		array( 'dashicons-search', __( 'Get found', 'niche-blog' ), __( 'Breadcrumbs, plus llms.txt and Markdown so AI assistants can read your posts.', 'niche-blog' ) ),
		array( 'dashicons-performance', __( 'Load faster', 'niche-blog' ), __( 'Every upload is converted to WebP or AVIF automatically.', 'niche-blog' ) ),
		array( 'dashicons-book-alt', __( 'Keep readers longer', 'niche-blog' ), __( 'Table of contents and a reading progress bar on every post.', 'niche-blog' ) ),
		array( 'dashicons-editor-code', __( 'Help your readers', 'niche-blog' ), __( 'One-click copy button on every code snippet.', 'niche-blog' ) ),
		array( 'dashicons-art', __( 'Look more polished', 'niche-blog' ), __( 'Card hover lift, image zoom, author box and related posts styling.', 'niche-blog' ) ),
		array( 'dashicons-heart', __( 'Support the theme', 'niche-blog' ), __( 'Your purchase pays for updates and support from an independent developer.', 'niche-blog' ) ),
	);
	?>
	<section class="nb-admin-promo" aria-labelledby="nb-admin-promo-title">
		<div class="nb-admin-promo-main">
			<span class="nb-admin-promo-badge"><span aria-hidden="true">&#9749;</span> <?php esc_html_e( 'Costs less than a cup of coffee', 'niche-blog' ); ?></span>
			<h2 id="nb-admin-promo-title"><?php esc_html_e( 'Upgrade to Niche Blog PRO for a coffee-sized price', 'niche-blog' ); ?></h2>
			<p><?php echo esc_html( sprintf( /* translators: %d: number of PRO features. */ _n( 'Unlock %d extra feature that serious bloggers usually pay much more for. One small purchase, and your blog reads better, loads faster and is easier for search engines and AI to find. Running a shop? The theme is WooCommerce ready, and PRO adds a slide-out cart, quick view, sticky add to cart and more.', 'Unlock %d extra features that serious bloggers usually pay much more for. One small purchase, and your blog reads better, loads faster and is easier for search engines and AI to find. Running a shop? The theme is WooCommerce ready, and PRO adds a slide-out cart, quick view, sticky add to cart and more.', $count, 'niche-blog' ), $count ) ); ?></p>
			<div class="nb-admin-promo-actions">
				<a class="nb-admin-promo-button" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">
					<span class="dashicons dashicons-star-filled" aria-hidden="true"></span>
					<?php esc_html_e( 'Get PRO now', 'niche-blog' ); ?>
				</a>
				<?php if ( $show_link ) : ?>
					<a class="nb-admin-promo-link" href="<?php echo esc_url( admin_url( 'admin.php?page=niche-blog&tab=pro' ) ); ?>"><?php esc_html_e( 'See all PRO features', 'niche-blog' ); ?> &rarr;</a>
				<?php endif; ?>
			</div>
		</div>
		<ul class="nb-admin-promo-list">
			<?php foreach ( $benefits as $benefit ) : ?>
				<li>
					<span class="dashicons <?php echo esc_attr( $benefit[0] ); ?>" aria-hidden="true"></span>
					<span><strong><?php echo esc_html( $benefit[1] ); ?></strong> <?php echo esc_html( $benefit[2] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php
}

/**
 * Render a locked PRO feature grid.
 *
 * @param array<string, array<string, mixed>> $features Definitions.
 * @param string                              $url      Buy URL.
 * @return void
 */
function niche_blog_dashboard_pro_tab( $features, $url ) {
	$pro_active = niche_blog_pro_plugin_active();
	$installed  = file_exists( WP_PLUGIN_DIR . '/niche-blog-pro/niche-blog-pro.php' );
	?>
	<?php if ( $installed ) : ?>
	<section class="nb-admin-pro-hero">
		<div>
			<span class="nb-admin-badge"><?php esc_html_e( 'Niche Blog PRO', 'niche-blog' ); ?></span>
			<h2><?php esc_html_e( 'Your PRO plugin is installed. Activate it to unlock everything below.', 'niche-blog' ); ?></h2>
		</div>
		<div class="nb-admin-pro-hero-actions">
			<a class="nb-admin-button nb-admin-button-primary" href="<?php echo esc_url( wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( 'niche-blog-pro/niche-blog-pro.php' ) ), 'activate-plugin_niche-blog-pro/niche-blog-pro.php' ) ); ?>"><?php esc_html_e( 'Activate PRO', 'niche-blog' ); ?></a>
		</div>
	</section>
	<?php else : ?>
		<?php niche_blog_dashboard_pro_promo( $url, count( $features ), false ); ?>
	<?php endif; ?>

	<section class="nb-admin-support" aria-labelledby="nb-admin-support-title">
		<span class="nb-admin-support-icon dashicons dashicons-heart" aria-hidden="true"></span>
		<div>
			<h3 id="nb-admin-support-title"><?php esc_html_e( 'PRO is a way to support the developer', 'niche-blog' ); ?></h3>
			<p><?php esc_html_e( 'The Niche Blog theme stays free. The PRO version is there to help the developer, a bit like a small donation, and you get extra features in return. Your support pays for regular updates, bug fixes and new features, so the theme keeps being developed and your live site stays fast, secure and up to date.', 'niche-blog' ); ?></p>
		</div>
	</section>

	<?php
	$group_labels = array(
		'cards'      => __( 'Cards & Layout', 'niche-blog' ),
		'images'     => __( 'Images', 'niche-blog' ),
		'reading'    => __( 'Reading & Posts', 'niche-blog' ),
		'interface'  => __( 'Interface & Header', 'niche-blog' ),
		'engagement' => __( 'Engagement & Growth', 'niche-blog' ),
		'speed'      => __( 'Speed & Caching', 'niche-blog' ),
		'a11y'       => __( 'Accessibility', 'niche-blog' ),
		'shop'       => __( 'WooCommerce Shop', 'niche-blog' ),
	);
	$by_group     = array();
	foreach ( $features as $slug => $feature ) {
		$by_group[ isset( $feature['group'] ) ? $feature['group'] : 'reading' ][ $slug ] = $feature;
	}
	// Show the groups in the order they are listed above.
	$by_group = array_merge( array_intersect_key( array_flip( array_keys( $group_labels ) ), $by_group ), $by_group );
	foreach ( $by_group as $group_key => $group_items ) {
		if ( ! is_array( $group_items ) ) {
			unset( $by_group[ $group_key ] );
		}
	}
	$sprite = get_theme_file_uri( 'assets/images/pro-feature-previews.svg' );
	foreach ( $by_group as $group_id => $items ) :
		?>
		<section class="nb-admin-pro-group">
			<h3 class="nb-admin-pro-group-title"><?php echo esc_html( isset( $group_labels[ $group_id ] ) ? $group_labels[ $group_id ] : ucfirst( $group_id ) ); ?> <span><?php echo esc_html( (string) count( $items ) ); ?></span></h3>
			<div class="nb-admin-feature-grid">
				<?php foreach ( $items as $slug => $feature ) : ?>
					<div class="nb-admin-feature">
						<span class="nb-admin-thumb" aria-hidden="true"><svg viewBox="0 0 320 180" focusable="false"><use href="<?php echo esc_url( $sprite . '#' . $slug ); ?>"></use></svg><span class="nb-admin-thumb-lock dashicons dashicons-lock"></span></span>
						<div class="nb-admin-feature-body">
							<h3><?php echo esc_html( (string) $feature['label'] ); ?></h3>
							<p><?php echo esc_html( (string) $feature['description'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>
	<?php if ( ! $installed ) : ?>
		<section class="nb-admin-promo-bar">
			<p><strong><?php esc_html_e( 'Ready to unlock all of this?', 'niche-blog' ); ?></strong> <?php esc_html_e( 'It costs less than a cup of coffee.', 'niche-blog' ); ?></p>
			<a class="nb-admin-promo-button" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span> <?php esc_html_e( 'Get PRO now', 'niche-blog' ); ?></a>
		</section>
	<?php endif; ?>
	<?php
	unset( $pro_active );
}

/**
 * Render the dashboard.
 *
 * @return void
 */
function niche_blog_render_admin_dashboard() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'niche-blog' ) );
	}

	niche_blog_dashboard_maybe_set_layout();

	$theme      = wp_get_theme();
	$tab        = niche_blog_dashboard_tab();
	$wide       = niche_blog_dashboard_is_wide();
	$buy_url    = 'https://fahimm.com/niche-blog/';
	$settings   = niche_blog_dashboard_settings();
	$checks     = niche_blog_dashboard_checks();
	$good       = count( wp_list_filter( $checks, array( 'status' => 'good' ) ) );
	$total      = count( $checks );
	$score      = $total ? (int) round( $good / $total * 100 ) : 0;
	$features   = niche_blog_pro_feature_definitions();
	$pro_active = niche_blog_pro_plugin_active();
	$pro_url    = 'niche-blog-pro/niche-blog-pro.php';
	$pro_installed = file_exists( WP_PLUGIN_DIR . '/' . $pro_url );
	$on         = 0;
	$all        = 0;

	foreach ( $settings as $section ) {
		foreach ( $section['toggles'] as $key => $toggle ) {
			++$all;
			if ( get_theme_mod( $key, $toggle[2] ) ) {
				++$on;
			}
		}
	}

	$score_cls = $score >= 80 ? 'good' : ( $score >= 55 ? 'warn' : 'bad' );
	$seo_plugin = niche_blog_detected_seo_plugin();
	?>
	<div class="wrap nb-admin-dashboard<?php echo $wide ? ' is-wide' : ' is-centered'; ?>">
		<div class="nb-admin-header">
			<div class="nb-admin-header-left">
				<span class="nb-admin-header-icon dashicons dashicons-superhero" aria-hidden="true"></span>
				<div>
					<p class="nb-admin-eyebrow"><?php esc_html_e( 'Control center', 'niche-blog' ); ?></p>
					<h1><?php esc_html_e( 'Niche Blog', 'niche-blog' ); ?></h1>
					<p class="nb-admin-lead"><?php esc_html_e( 'Tune speed, search and AI visibility, and reader features in one place.', 'niche-blog' ); ?></p>
				</div>
			</div>
			<div class="nb-admin-header-actions">
				<span class="nb-admin-badge nb-admin-badge-dark"><?php echo esc_html( 'v' . $theme->get( 'Version' ) ); ?></span>
				<a class="nb-admin-layout-toggle" href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'page' => 'niche-blog', 'tab' => 'dashboard' === $tab ? false : $tab, 'nb-layout' => $wide ? 'centered' : 'wide' ), admin_url( 'admin.php' ) ), 'nb_layout' ) ); ?>" title="<?php esc_attr_e( 'Switch between a centered and a full-width layout', 'niche-blog' ); ?>">
					<span class="dashicons <?php echo $wide ? 'dashicons-editor-contract' : 'dashicons-editor-expand'; ?>" aria-hidden="true"></span>
					<?php echo $wide ? esc_html__( 'Centered', 'niche-blog' ) : esc_html__( 'Full width', 'niche-blog' ); ?>
				</a>
				<?php if ( ! $pro_active && ! $pro_installed ) : ?>
					<a class="nb-admin-button nb-admin-button-pro" href="<?php echo esc_url( $buy_url ); ?>" target="_blank" rel="noopener">
						<span class="dashicons dashicons-star-filled" aria-hidden="true"></span>
						<?php esc_html_e( 'Buy PRO', 'niche-blog' ); ?>
						<span class="nb-admin-button-sub"><?php esc_html_e( 'coffee price', 'niche-blog' ); ?></span>
					</a>
				<?php elseif ( ! $pro_active ) : ?>
					<a class="nb-admin-button nb-admin-button-pro" href="<?php echo esc_url( wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( 'niche-blog-pro/niche-blog-pro.php' ) ), 'activate-plugin_niche-blog-pro/niche-blog-pro.php' ) ); ?>">
						<span class="dashicons dashicons-star-filled" aria-hidden="true"></span>
						<?php esc_html_e( 'Activate PRO', 'niche-blog' ); ?>
					</a>
				<?php endif; ?>
				<a class="nb-admin-button nb-admin-button-primary" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>">
					<span class="dashicons dashicons-customizer" aria-hidden="true"></span>
					<?php esc_html_e( 'Open Customizer', 'niche-blog' ); ?>
				</a>
			</div>
		</div>

		<?php if ( isset( $_GET['nb-updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'niche-blog' ); ?></p></div>
		<?php endif; ?>

		<nav class="nb-admin-tabs" aria-label="<?php esc_attr_e( 'Dashboard sections', 'niche-blog' ); ?>">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=niche-blog' ) ); ?>" class="<?php echo 'dashboard' === $tab ? 'is-active' : ''; ?>"><span class="dashicons dashicons-dashboard" aria-hidden="true"></span> <?php esc_html_e( 'Dashboard', 'niche-blog' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=niche-blog&tab=pro' ) ); ?>" class="nb-admin-tab-pro <?php echo 'pro' === $tab ? 'is-active' : ''; ?>"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span> <?php esc_html_e( 'PRO Features', 'niche-blog' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=niche-blog&tab=about' ) ); ?>" class="nb-admin-tab-about <?php echo 'about' === $tab ? 'is-active' : ''; ?>"><span aria-hidden="true">👨‍💻</span> <?php esc_html_e( 'About Developer', 'niche-blog' ); ?></a>
		</nav>

		<?php
		if ( 'about' === $tab ) {
			niche_blog_about_developer();
			echo '</div>';
			return;
		}

		if ( 'pro' === $tab ) {
			niche_blog_dashboard_pro_tab( $features, $buy_url );
			echo '</div>';
			return;
		}
		?>
		<?php if ( ! $pro_active && ! $pro_installed ) : ?>
			<?php niche_blog_dashboard_pro_promo( $buy_url, count( $features ), true ); ?>
		<?php endif; ?>
		<div class="nb-admin-status-grid">
			<div class="nb-admin-card nb-admin-stat">
				<p class="nb-admin-stat-label"><?php esc_html_e( 'Site health', 'niche-blog' ); ?></p>
				<p class="nb-admin-score nb-admin-score-<?php echo esc_attr( $score_cls ); ?>"><?php echo esc_html( $score . '%' ); ?></p>
				<div class="nb-admin-bar nb-admin-bar-<?php echo esc_attr( $score_cls ); ?>" aria-hidden="true"><span style="width: <?php echo esc_attr( (string) $score ); ?>%"></span></div>
				<p class="nb-admin-stat-note"><?php echo esc_html( sprintf( /* translators: 1: passed checks, 2: total checks. */ __( '%1$d of %2$d checks passed', 'niche-blog' ), $good, $total ) ); ?></p>
			</div>
			<div class="nb-admin-card nb-admin-stat">
				<p class="nb-admin-stat-label"><?php esc_html_e( 'Features enabled', 'niche-blog' ); ?></p>
				<p class="nb-admin-score" data-nb-on-count><?php echo esc_html( $on . '/' . $all ); ?></p>
				<div class="nb-admin-bar" aria-hidden="true"><span style="width: <?php echo esc_attr( (string) ( $all ? (int) round( $on / $all * 100 ) : 0 ) ); ?>%"></span></div>
				<p class="nb-admin-stat-note"><?php esc_html_e( 'Switches turned on below', 'niche-blog' ); ?></p>
			</div>
			<div class="nb-admin-card nb-admin-stat">
				<p class="nb-admin-stat-label"><?php esc_html_e( 'AI readiness', 'niche-blog' ); ?></p>
				<p class="nb-admin-pills">
					<span class="nb-admin-pill <?php echo ( get_theme_mod( 'seo_schema', true ) || $seo_plugin ) ? 'is-on' : 'is-off'; ?>"><?php esc_html_e( 'Schema', 'niche-blog' ); ?></span>
					<span class="nb-admin-pill is-pro"><span class="dashicons dashicons-lock" aria-hidden="true"></span> llms.txt</span>
					<span class="nb-admin-pill is-pro"><span class="dashicons dashicons-lock" aria-hidden="true"></span> Markdown</span>
				</p>
				<p class="nb-admin-stat-note"><a href="<?php echo esc_url( admin_url( 'admin.php?page=niche-blog&tab=pro' ) ); ?>"><?php esc_html_e( 'llms.txt and Markdown are PRO features', 'niche-blog' ); ?></a></p>
			</div>
		</div>

		<div class="nb-admin-layout">
			<main class="nb-admin-main">
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-nb-ajax>
					<input type="hidden" name="action" value="niche_blog_save_dashboard" />
					<?php wp_nonce_field( 'niche_blog_dashboard_save', 'niche_blog_dashboard_nonce' ); ?>

					<?php foreach ( $settings as $id => $section ) : ?>
						<section class="nb-admin-section-card nb-admin-section-<?php echo esc_attr( $id ); ?>" id="nb-section-<?php echo esc_attr( $id ); ?>">
							<div class="nb-admin-section-heading">
								<div>
									<h2><span class="dashicons <?php echo esc_attr( $section['icon'] ); ?>" aria-hidden="true"></span> <?php echo esc_html( $section['title'] ); ?></h2>
									<p><?php echo esc_html( $section['intro'] ); ?></p>
								</div>
							</div>
							<div class="nb-admin-toggle-grid">
								<?php foreach ( $section['toggles'] as $key => $toggle ) : ?>
									<?php niche_blog_dashboard_toggle( $key, $toggle ); ?>
								<?php endforeach; ?>
							</div>

							<?php if ( 'seo' === $id ) : ?>
								<?php if ( $seo_plugin ) : ?>
									<p class="nb-admin-note"><?php echo esc_html( sprintf( /* translators: %s: plugin name. */ __( '%s is active, so meta tags and structured data from the theme are paused. ', 'niche-blog' ), $seo_plugin ) ); ?></p>
								<?php endif; ?>
								<div class="nb-admin-fields">
									<div class="nb-field-wide">
										<span class="nb-field-label" id="nb-publisher-label"><?php esc_html_e( 'This site is published by', 'niche-blog' ); ?></span>
										<?php $publisher = get_theme_mod( 'seo_publisher_type', 'organization' ); ?>
										<div class="nb-choice-group" role="radiogroup" aria-labelledby="nb-publisher-label">
											<label class="nb-choice">
												<input type="radio" name="seo_publisher_type" value="person" <?php checked( 'person', $publisher ); ?> />
												<span class="nb-choice-card">
													<span class="dashicons dashicons-admin-users" aria-hidden="true"></span>
													<span class="nb-choice-text"><strong><?php esc_html_e( 'A person', 'niche-blog' ); ?></strong><span><?php esc_html_e( 'A personal blog or author site', 'niche-blog' ); ?></span></span>
												</span>
											</label>
											<label class="nb-choice">
												<input type="radio" name="seo_publisher_type" value="organization" <?php checked( 'person' !== $publisher ); ?> />
												<span class="nb-choice-card">
													<span class="dashicons dashicons-building" aria-hidden="true"></span>
													<span class="nb-choice-text"><strong><?php esc_html_e( 'Organization or brand', 'niche-blog' ); ?></strong><span><?php esc_html_e( 'A company, publication or team', 'niche-blog' ); ?></span></span>
												</span>
											</label>
										</div>
									</div>
									<div class="nb-field-wide">
										<label class="nb-field-label" for="seo_twitter_handle"><?php esc_html_e( 'X handle', 'niche-blog' ); ?></label>
										<div class="nb-input-group">
											<span class="nb-input-addon" aria-hidden="true">@</span>
											<input type="text" id="seo_twitter_handle" name="seo_twitter_handle" placeholder="yourhandle" maxlength="15" autocomplete="off" spellcheck="false" value="<?php echo esc_attr( get_theme_mod( 'seo_twitter_handle', '' ) ); ?>" />
										</div>
										<span class="description"><?php esc_html_e( 'Used for the X (Twitter) card site tag. Letters, numbers and underscores only.', 'niche-blog' ); ?></span>
									</div>
									<div class="nb-field-wide">
										<span class="nb-field-label"><?php esc_html_e( 'Default share image', 'niche-blog' ); ?></span>
										<div class="nb-media-field" data-nb-media>
											<div class="nb-media-preview" aria-hidden="true"></div>
											<div class="nb-media-body">
												<span class="nb-media-url"></span>
												<div class="nb-media-actions">
													<button type="button" class="nb-admin-button" data-nb-media-select><?php esc_html_e( 'Select image', 'niche-blog' ); ?></button>
													<button type="button" class="nb-admin-button nb-media-remove" data-nb-media-remove hidden><?php esc_html_e( 'Remove', 'niche-blog' ); ?></button>
												</div>
												<span class="description"><?php esc_html_e( 'Shown when a post has no featured image. 1200 x 630 px works best.', 'niche-blog' ); ?></span>
											</div>
											<input type="hidden" id="seo_default_image" name="seo_default_image" value="<?php echo esc_attr( get_theme_mod( 'seo_default_image', '' ) ); ?>" />
										</div>
									</div>
								</div>
							<?php endif; ?>
						</section>
					<?php endforeach; ?>

					<p class="nb-admin-save">
						<button type="submit" class="nb-admin-button nb-admin-button-primary"><?php esc_html_e( 'Save changes', 'niche-blog' ); ?></button>
					</p>
				</form>

				<section class="nb-admin-section-card">
					<div class="nb-admin-section-heading">
						<div>
							<h2><span class="dashicons dashicons-clipboard" aria-hidden="true"></span> <?php esc_html_e( 'Site health checklist', 'niche-blog' ); ?></h2>
							<p><?php esc_html_e( 'Quick wins for search, AI and speed.', 'niche-blog' ); ?></p>
						</div>
					</div>
					<ul class="nb-admin-checks">
						<?php foreach ( $checks as $check ) : ?>
							<li class="nb-admin-check is-<?php echo esc_attr( $check['status'] ); ?>">
								<span class="nb-admin-check-icon dashicons <?php echo 'good' === $check['status'] ? 'dashicons-yes-alt' : ( 'info' === $check['status'] ? 'dashicons-info' : 'dashicons-warning' ); ?>" aria-hidden="true"></span>
								<div>
									<strong><?php echo esc_html( $check['label'] ); ?></strong>
									<p><?php echo esc_html( $check['detail'] ); ?></p>
								</div>
								<?php if ( $check['url'] ) : ?>
									<a class="nb-admin-check-link" href="<?php echo esc_url( $check['url'] ); ?>"><?php echo 'good' === $check['status'] ? esc_html__( 'View', 'niche-blog' ) : esc_html__( 'Fix', 'niche-blog' ); ?></a>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>

				<section class="nb-admin-section-card nb-admin-shop">
					<div class="nb-shop-copy">
						<p class="nb-shop-eyebrow">
							<?php esc_html_e( 'WooCommerce', 'niche-blog' ); ?>
							<?php if ( class_exists( 'WooCommerce' ) ) : ?>
								<span class="nb-shop-status is-on"><?php esc_html_e( 'Active', 'niche-blog' ); ?></span>
							<?php else : ?>
								<span class="nb-shop-status"><?php esc_html_e( 'Not installed', 'niche-blog' ); ?></span>
							<?php endif; ?>
						</p>
						<h2><?php esc_html_e( 'Sell from the same site you write on', 'niche-blog' ); ?></h2>
						<p class="nb-shop-lead"><?php esc_html_e( 'Niche Blog is fully compatible with WooCommerce. Add the plugin and your shop, product pages, cart and checkout pick up your colors, typography and dark mode automatically.', 'niche-blog' ); ?></p>
						<ul class="nb-shop-points">
							<li><span class="dashicons dashicons-screenoptions" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Product grids', 'niche-blog' ); ?></strong><em><?php esc_html_e( 'Match your blog cards', 'niche-blog' ); ?></em></span></li>
							<li><span class="dashicons dashicons-format-gallery" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Product gallery', 'niche-blog' ); ?></strong><em><?php esc_html_e( 'Zoom, lightbox and slider', 'niche-blog' ); ?></em></span></li>
							<li><span class="dashicons dashicons-cart" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Cart and checkout', 'niche-blog' ); ?></strong><em><?php esc_html_e( 'Responsive, with My Account', 'niche-blog' ); ?></em></span></li>
							<li><span class="dashicons dashicons-admin-appearance" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Dark mode', 'niche-blog' ); ?></strong><em><?php esc_html_e( 'On every shop page', 'niche-blog' ); ?></em></span></li>
						</ul>
						<div class="nb-shop-actions">
							<?php if ( class_exists( 'WooCommerce' ) ) : ?>
								<a class="nb-admin-button" href="<?php echo esc_url( admin_url( 'admin.php?page=wc-admin' ) ); ?>"><?php esc_html_e( 'Open WooCommerce', 'niche-blog' ); ?></a>
							<?php else : ?>
								<a class="nb-admin-button" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ); ?>"><?php esc_html_e( 'Install WooCommerce', 'niche-blog' ); ?></a>
							<?php endif; ?>
						</div>
					</div>
					<div class="nb-shop-visual" aria-hidden="true">
						<div class="nb-shop-bar"><span></span><span></span><span></span><b></b></div>
						<div class="nb-shop-grid">
							<?php for ( $nb_i = 1; $nb_i <= 3; $nb_i++ ) : ?>
								<div class="nb-shop-item is-<?php echo (int) $nb_i; ?>">
									<div class="nb-shop-img"></div>
									<div class="nb-shop-line"></div>
									<div class="nb-shop-line is-short"></div>
									<div class="nb-shop-price"><span></span><i></i></div>
								</div>
							<?php endfor; ?>
						</div>
					</div>
				</section>
			</main>

			<aside class="nb-admin-sidebar">
				<div class="nb-admin-sidebar-card">
					<span class="dashicons dashicons-external" aria-hidden="true"></span>
					<h2><?php esc_html_e( 'Test your site', 'niche-blog' ); ?></h2>
					<ul class="nb-admin-links">
						<li><a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'XML sitemap', 'niche-blog' ); ?></a></li>
						<li><a href="<?php echo esc_url( 'https://search.google.com/test/rich-results?url=' . rawurlencode( home_url( '/' ) ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Google Rich Results Test', 'niche-blog' ); ?></a></li>
						<li><a href="<?php echo esc_url( 'https://pagespeed.web.dev/analysis?url=' . rawurlencode( home_url( '/' ) ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'PageSpeed Insights', 'niche-blog' ); ?></a></li>
						<li><a href="<?php echo esc_url( 'https://validator.schema.org/' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Schema validator', 'niche-blog' ); ?></a></li>
					</ul>
				</div>

				<div class="nb-admin-sidebar-card">
					<span class="dashicons dashicons-admin-customizer" aria-hidden="true"></span>
					<h2><?php esc_html_e( 'Look and layout', 'niche-blog' ); ?></h2>
					<p><?php esc_html_e( 'Colors, header, footer, typography and layout live in the Customizer.', 'niche-blog' ); ?></p>
					<a class="nb-admin-button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Open Customizer', 'niche-blog' ); ?></a>
				</div>

				<div class="nb-admin-sidebar-card">
					<span class="dashicons dashicons-lightbulb" aria-hidden="true"></span>
					<h2><?php esc_html_e( 'Tips', 'niche-blog' ); ?></h2>
					<p><?php esc_html_e( 'Write a clear excerpt for each post. It becomes the meta description, and the social card text.', 'niche-blog' ); ?></p>
				</div>
			</aside>
		</div>
	</div>
	<?php
}
