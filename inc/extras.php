<?php
/**
 * Extra front-end features: announcement bar, heading anchors, external link
 * handling, code copy buttons and an accessible back-to-top link.
 *
 * Every feature is controlled from Appearance > Customize > Niche Blog Options
 * and from the Niche Blog dashboard.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stable ID for the current announcement, so a changed message reappears for
 * visitors who dismissed the previous one.
 *
 * @return string
 */
function niche_blog_announcement_id() {
	return substr(
		md5(
			(string) get_theme_mod( 'ab_text', '' ) . '|' . (string) get_theme_mod( 'ab_link_text', '' ) . '|' . (string) get_theme_mod( 'ab_link_url', '' )
		),
		0,
		10
	);
}

/**
 * Whether the announcement bar should be shown.
 *
 * @return bool
 */
function niche_blog_announcement_active() {
	return (bool) get_theme_mod( 'ab_enabled', false ) && '' !== trim( (string) get_theme_mod( 'ab_text', '' ) );
}

/**
 * Print the announcement bar.
 *
 * @return void
 */
function niche_blog_announcement_bar() {
	if ( ! niche_blog_announcement_active() ) {
		return;
	}

	$text        = (string) get_theme_mod( 'ab_text', '' );
	$link_text   = (string) get_theme_mod( 'ab_link_text', '' );
	$link_url    = (string) get_theme_mod( 'ab_link_url', '' );
	$dismissible = (bool) get_theme_mod( 'ab_dismissible', true );
	?>
	<div class="nb-announcement" role="region" aria-label="<?php esc_attr_e( 'Announcement', 'niche-blog' ); ?>" data-id="<?php echo esc_attr( niche_blog_announcement_id() ); ?>">
		<div class="nb-announcement-inner">
			<p>
				<?php echo esc_html( $text ); ?>
				<?php if ( $link_text && $link_url ) : ?>
					<a href="<?php echo esc_url( $link_url ); ?>"><?php echo esc_html( $link_text ); ?></a>
				<?php endif; ?>
			</p>
			<?php if ( $dismissible ) : ?>
				<button type="button" class="nb-announcement-close" aria-label="<?php esc_attr_e( 'Dismiss announcement', 'niche-blog' ); ?>">&times;</button>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
add_action( 'wp_body_open', 'niche_blog_announcement_bar', 5 );

/**
 * Hide a dismissed announcement before first paint (no layout jump).
 *
 * @return void
 */
function niche_blog_announcement_head_script() {
	if ( ! niche_blog_announcement_active() || ! get_theme_mod( 'ab_dismissible', true ) ) {
		return;
	}

	$id = wp_json_encode( niche_blog_announcement_id() );

	echo '<script>try{if(localStorage.getItem("nicheBlogAnnouncement")===' . $id . '){document.documentElement.classList.add("nb-ab-dismissed");}}catch(e){}</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'niche_blog_announcement_head_script', 1 );

/**
 * Add anchor IDs and link icons to headings, and tidy external links, inside
 * single post and page content.
 *
 * @param string $content Post content.
 * @return string
 */
function niche_blog_filter_content( $content ) {
	if ( is_admin() || is_feed() || ! is_singular() || ! in_the_loop() || ! is_main_query() || '' === $content ) {
		return $content;
	}

	if ( get_theme_mod( 'heading_anchors', true ) ) {
		$content = niche_blog_add_heading_anchors( $content );
	}

	if ( get_theme_mod( 'ext_links_new_tab', false ) || get_theme_mod( 'ext_links_nofollow', false ) ) {
		$content = niche_blog_process_external_links( $content );
	}

	return $content;
}
add_filter( 'the_content', 'niche_blog_filter_content', 25 );

/**
 * Give h2-h4 headings an ID and a copyable anchor link.
 *
 * @param string $content HTML.
 * @return string
 */
function niche_blog_add_heading_anchors( $content ) {
	$used = array();

	return preg_replace_callback(
		'#<h([2-4])([^>]*)>(.*?)</h\1>#is',
		function ( $m ) use ( &$used ) {
			$level = $m[1];
			$attrs = $m[2];
			$inner = $m[3];

			if ( preg_match( '#\sid=(["\'])(.*?)\1#i', $attrs, $id_match ) ) {
				$id = $id_match[2];
			} else {
				$base = sanitize_title( wp_strip_all_tags( $inner ) );
				$id   = '' !== $base ? $base : 'section';
				$n    = 2;
				$try  = $id;
				while ( isset( $used[ $try ] ) ) {
					$try = $id . '-' . $n++;
				}
				$id    = $try;
				$attrs = $attrs . ' id="' . esc_attr( $id ) . '"';
			}

			$used[ $id ] = true;

			if ( false !== strpos( $inner, 'nb-anchor' ) ) {
				return $m[0];
			}

			$anchor = sprintf(
				' <a class="nb-anchor" href="#%1$s" aria-label="%2$s">#</a>',
				esc_attr( $id ),
				esc_attr__( 'Link to this section', 'niche-blog' )
			);

			return '<h' . $level . $attrs . '>' . $inner . $anchor . '</h' . $level . '>';
		},
		$content
	);
}

/**
 * Add rel and target attributes to links that leave the site.
 *
 * @param string $content HTML.
 * @return string
 */
function niche_blog_process_external_links( $content ) {
	if ( ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $content;
	}

	$home     = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$new_tab  = (bool) get_theme_mod( 'ext_links_new_tab', false );
	$nofollow = (bool) get_theme_mod( 'ext_links_nofollow', false );
	$p        = new WP_HTML_Tag_Processor( $content );

	while ( $p->next_tag( 'a' ) ) {
		$href = $p->get_attribute( 'href' );

		if ( ! is_string( $href ) || ! preg_match( '#^https?://#i', $href ) ) {
			continue;
		}

		$host = strtolower( (string) wp_parse_url( $href, PHP_URL_HOST ) );

		if ( '' === $host || $host === $home ) {
			continue;
		}

		$rel    = $p->get_attribute( 'rel' );
		$tokens = is_string( $rel ) ? preg_split( '/\s+/', trim( $rel ), -1, PREG_SPLIT_NO_EMPTY ) : array();

		if ( $new_tab && ! $p->get_attribute( 'target' ) ) {
			$p->set_attribute( 'target', '_blank' );
			$tokens[] = 'noopener';
			$tokens[] = 'noreferrer';
		}

		if ( $nofollow ) {
			$tokens[] = 'nofollow';
		}

		if ( $tokens ) {
			$p->set_attribute( 'rel', implode( ' ', array_unique( $tokens ) ) );
		}
	}

	return $p->get_updated_html();
}

/**
 * Load the small extras script only when a feature needs it.
 *
 * @return void
 */
function niche_blog_enqueue_extras() {
	$needs_dismiss = niche_blog_announcement_active() && get_theme_mod( 'ab_dismissible', true );

	if ( ! $needs_dismiss ) {
		return;
	}

	wp_enqueue_script(
		'niche-blog-extras',
		get_theme_file_uri( niche_blog_asset_path( 'assets/js/extras.js' ) ),
		array(),
		niche_blog_asset_version( niche_blog_asset_path( 'assets/js/extras.js' ) ),
		niche_blog_script_args()
	);

}
add_action( 'wp_enqueue_scripts', 'niche_blog_enqueue_extras' );

/**
 * Per-page and per-post "Hide title" option, shown in the editor sidebar.
 */
function niche_blog_register_hide_title_meta() {
	foreach ( array( 'page', 'post' ) as $niche_blog_type ) {
		register_post_meta(
			$niche_blog_type,
			'niche_blog_hide_title',
			array(
				'show_in_rest'  => true,
				'single'        => true,
				'type'          => 'boolean',
				'default'       => false,
				'auth_callback' => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'niche_blog_register_hide_title_meta' );

/**
 * Load the editor sidebar control for pages and posts.
 */
function niche_blog_enqueue_hide_title_control() {
	wp_enqueue_script(
		'niche-blog-hide-title',
		get_theme_file_uri( 'assets/js/editor-hide-title.js' ),
		array( 'wp-plugins', 'wp-editor', 'wp-element', 'wp-components', 'wp-data', 'wp-i18n', 'wp-dom-ready' ),
		(string) filemtime( get_theme_file_path( 'assets/js/editor-hide-title.js' ) ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'niche_blog_enqueue_hide_title_control' );

/**
 * Whether the current page or post hides its title.
 *
 * @return bool
 */
function niche_blog_hide_page_title() {
	return is_singular( array( 'page', 'post' ) ) && (bool) get_post_meta( get_the_ID(), 'niche_blog_hide_title', true );
}
