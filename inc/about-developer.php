<?php
/**
 * "About Developer" tab, shared by the free dashboard and the PRO dashboard.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue the About Developer styles on the Niche Blog dashboard page.
 *
 * Skipped when the PRO plugin is active, which ships its own copy.
 *
 * @param string $hook_suffix Current admin page hook.
 * @return void
 */
function niche_blog_about_assets( $hook_suffix ) {
	if ( 'toplevel_page_niche-blog' !== $hook_suffix || ( function_exists( 'niche_blog_pro_plugin_active' ) && niche_blog_pro_plugin_active() ) ) {
		return;
	}

	wp_enqueue_style(
		'niche-blog-admin-about',
		get_theme_file_uri( 'assets/css/admin-about.css' ),
		array(),
		niche_blog_asset_version( 'assets/css/admin-about.css' )
	);
}
add_action( 'admin_enqueue_scripts', 'niche_blog_about_assets' );

/**
 * Whether the About tab is requested (?tab=about).
 *
 * @return bool
 */
function niche_blog_about_requested() {
	return isset( $_GET['tab'] ) && 'about' === sanitize_key( wp_unslash( $_GET['tab'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

/**
 * The developer's services, shown as cards.
 *
 * @return array<int, array<string, string>>
 */
function niche_blog_about_services() {
	return array(
		array( '🔌', __( 'Custom Plugin Development', 'niche-blog' ), __( 'Bespoke WordPress and WooCommerce plugins built around your exact business logic and API needs.', 'niche-blog' ) ),
		array( '⚡', __( 'Speed & Performance Optimization', 'niche-blog' ), __( 'Database cleanup, query tuning, object caching, asset optimization and Core Web Vitals fixes.', 'niche-blog' ) ),
		array( '🛡️', __( 'Security Hardening & Malware Removal', 'niche-blog' ), __( 'Malware cleanup, security audits, firewall setup, vulnerability patches and site hardening.', 'niche-blog' ) ),
		array( '🔄', __( 'Store & Site Migration', 'niche-blog' ), __( 'Zero-downtime site and database migrations, server upgrades and PHP compatibility updates.', 'niche-blog' ) ),
		array( '🛠️', __( 'Website Care & Maintenance', 'niche-blog' ), __( 'Core and plugin updates, offsite backups, uptime monitoring and priority support plans.', 'niche-blog' ) ),
		array( '🔗', __( 'API & Custom Integrations', 'niche-blog' ), __( 'CRM, ERP, payment gateway and SaaS integrations through REST APIs and webhooks.', 'niche-blog' ) ),
		array( '🎨', __( 'Bespoke Theme Engineering', 'niche-blog' ), __( 'Custom themes, block templates, design systems and responsive layouts.', 'niche-blog' ) ),
		array( '🧩', __( 'Gutenberg & React Blocks', 'niche-blog' ), __( 'Native editor blocks built with React and ES6, with dynamic PHP rendering where needed.', 'niche-blog' ) ),
		array( '🛒', __( 'WooCommerce Scaling', 'niche-blog' ), __( 'HPOS tuning, custom checkout flows, dynamic pricing and marketplace builds.', 'niche-blog' ) ),
		array( '📊', __( 'SEO & Structured Data', 'niche-blog' ), __( 'JSON-LD schema, Open Graph metadata, sitemaps and indexing improvements.', 'niche-blog' ) ),
		array( '🚀', __( 'Headless WordPress & Next.js', 'niche-blog' ), __( 'Decoupled WordPress paired with Next.js, static rendering and modern hosting.', 'niche-blog' ) ),
		array( '💬', __( 'Code Audits & Consulting', 'niche-blog' ), __( 'Technical reviews, security audits, performance profiling and architectural guidance.', 'niche-blog' ) ),
	);
}

/**
 * Output the About Developer panel.
 *
 * @return void
 */
function niche_blog_about_developer() {
	$avatar   = get_theme_file_uri( 'assets/images/fahim-murshed.jpg' );
	$contact  = 'https://fahimm.com/contact';
	$site     = 'https://fahimm.com/';
	$services = niche_blog_about_services();

	$highlights = array(
		array( '⚡', __( 'Lightweight by design', 'niche-blog' ), __( 'No jQuery on the front end and small scripts, built for fast Core Web Vitals.', 'niche-blog' ), 'is-green' ),
		array( '🎨', __( 'Modern, accessible UI', 'niche-blog' ), __( 'Responsive layouts, dark mode and WCAG-minded contrast and focus states.', 'niche-blog' ), 'is-blue' ),
		array( '🛡️', __( 'Secure code', 'niche-blog' ), __( 'Sanitized input, nonces on actions, capability checks and escaped output.', 'niche-blog' ), 'is-amber' ),
		array( '🤝', __( 'Direct support', 'niche-blog' ), __( 'Work directly with the developer, with no middlemen.', 'niche-blog' ), 'is-purple' ),
	);
	?>
	<div class="nb-about">
		<aside class="nb-about-profile">
			<div class="nb-about-avatar">
				<img src="<?php echo esc_url( $avatar ); ?>" alt="<?php esc_attr_e( 'Fahim Murshid', 'niche-blog' ); ?>" width="140" height="140" loading="lazy" />
			</div>
			<h2 class="nb-about-name"><?php esc_html_e( 'Fahim Murshid', 'niche-blog' ); ?></h2>
			<p class="nb-about-role"><?php esc_html_e( 'WordPress Developer, Designer & Consultant', 'niche-blog' ); ?></p>
			<span class="nb-about-badge">🏆 <?php esc_html_e( '10+ Years Experience (Since 2014)', 'niche-blog' ); ?></span>
			<p class="nb-about-bio"><?php esc_html_e( 'I build fast, secure, high-performing WooCommerce stores, custom WordPress themes and plugins for founders, agencies and creative studios worldwide.', 'niche-blog' ); ?></p>
			<a class="nb-about-btn nb-about-btn-primary" href="<?php echo esc_url( $contact ); ?>" target="_blank" rel="noopener noreferrer">🚀 <?php esc_html_e( 'Contact for Custom Work', 'niche-blog' ); ?></a>
			<a class="nb-about-btn nb-about-btn-outline" href="<?php echo esc_url( $site ); ?>" target="_blank" rel="noopener noreferrer">🌐 <?php esc_html_e( 'Visit Official Website', 'niche-blog' ); ?></a>
		</aside>

		<div class="nb-about-main">
			<section class="nb-about-card">
				<h3 class="nb-about-title">✨ <?php esc_html_e( 'Engineering Standards', 'niche-blog' ); ?></h3>
				<div class="nb-about-highlights">
					<?php foreach ( $highlights as $item ) : ?>
						<div class="nb-about-highlight <?php echo esc_attr( $item[3] ); ?>">
							<span class="nb-about-icon" aria-hidden="true"><?php echo esc_html( $item[0] ); ?></span>
							<h4><?php echo esc_html( $item[1] ); ?></h4>
							<p><?php echo esc_html( $item[2] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="nb-about-card">
				<h3 class="nb-about-title">🛠️ <?php esc_html_e( 'Professional Services & Custom Engineering', 'niche-blog' ); ?></h3>
				<p class="nb-about-lead"><?php esc_html_e( 'Need custom features for Niche Blog, a faster site, or a bespoke plugin? These are the services I offer:', 'niche-blog' ); ?></p>
				<div class="nb-about-services">
					<?php foreach ( $services as $service ) : ?>
						<div class="nb-about-service">
							<span class="nb-about-icon" aria-hidden="true"><?php echo esc_html( $service[0] ); ?></span>
							<h4><?php echo esc_html( $service[1] ); ?></h4>
							<p><?php echo esc_html( $service[2] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="nb-about-cta">
				<div>
					<h3><?php esc_html_e( 'Have a custom project or client inquiry in mind?', 'niche-blog' ); ?></h3>
					<p><?php esc_html_e( 'Let\'s collaborate to build something exceptional for your WordPress site, store or agency.', 'niche-blog' ); ?></p>
				</div>
				<a class="nb-about-btn nb-about-btn-white" href="<?php echo esc_url( $contact ); ?>" target="_blank" rel="noopener noreferrer">📩 <?php esc_html_e( 'Get in Touch', 'niche-blog' ); ?></a>
			</section>
		</div>
	</div>
	<?php
}
