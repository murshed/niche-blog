<?php
/**
 * The "Unlock Niche Blog PRO" card at the top of Niche Blog Options.
 *
 * Shown only while the PRO plugin is not active, so visitors of the free theme can see
 * what PRO adds. It is an information card only: no option is locked or hidden.
 *
 * @package niche_blog
 */

if ( ! function_exists( 'niche_blog_customizer_pro_card' ) ) :

	/**
	 * Markup for the PRO feature card at the top of Niche Blog Options.
	 *
	 * Returns an empty string once the PRO plugin is active.
	 *
	 * @return string
	 */
	function niche_blog_customizer_pro_card() {
		if ( defined( 'NICHE_BLOG_PRO_VERSION' ) ) {
			return '';
		}

		$features = array(
			__( '10 extra color profiles, light and dark', 'niche-blog' ),
			__( 'Instagram, GitHub, LinkedIn and TikTok links, plus custom social icons', 'niche-blog' ),
			__( 'Table of contents, breadcrumbs and reading progress bar', 'niche-blog' ),
			__( 'WebP and AVIF image conversion for faster pages', 'niche-blog' ),
			__( 'Glass and auto-hiding header, newsletter box, cookie notice', 'niche-blog' ),
			__( 'Slide-out cart, quick view and sticky add to cart for WooCommerce', 'niche-blog' ),
		);

		$preview = get_theme_file_uri( 'assets/images/pro-preview.png' );

		$html  = '<div class="nb-pro-card">';
		$html .= '<div class="nb-pro-card-head"><span class="nb-pro-card-badge">' . esc_html__( 'PRO', 'niche-blog' ) . '</span>';
		$html .= '<strong class="nb-pro-card-title">' . esc_html__( 'Unlock Niche Blog PRO', 'niche-blog' ) . '</strong>';
		$html .= '<a class="nb-pro-card-cta" href="' . esc_url( 'https://fahimm.com/niche-blog/' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Get PRO', 'niche-blog' ) . '</a></div>';
		$html .= '<details class="nb-pro-card-more"><summary><span class="nb-when-closed">' . esc_html__( 'Show all features', 'niche-blog' ) . '</span><span class="nb-when-open">' . esc_html__( 'Hide features', 'niche-blog' ) . '</span></summary>';
		$html .= '<span class="nb-pro-card-text">' . esc_html__( 'A small payment that supports the developer and unlocks 60+ extras:', 'niche-blog' ) . '</span>';
		$html .= '<a class="nb-pro-card-shot" href="' . esc_url( $preview ) . '" target="_blank" rel="noopener" title="' . esc_attr__( 'Click to enlarge', 'niche-blog' ) . '">';
		$html .= '<img src="' . esc_url( $preview ) . '" width="1200" height="953" loading="lazy" alt="' . esc_attr__( 'Preview of the Niche Blog PRO features: extra color profiles, more social links and header sizes', 'niche-blog' ) . '" />';
		$html .= '<span>' . esc_html__( 'Click to enlarge', 'niche-blog' ) . '</span></a>';
		$html .= '<ul class="nb-pro-card-list">';

		foreach ( $features as $feature ) {
			$html .= '<li>' . esc_html( $feature ) . '</li>';
		}

		$html .= '</ul>';
		$html .= '<a class="nb-pro-card-buy" href="' . esc_url( 'https://buy.polar.sh/polar_cl_kW3rumGxmfW3Z3WxrTaUSjACnz3VJPTTo7zTh2dOT5A' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Buy PRO now', 'niche-blog' ) . ' <span aria-hidden="true">&rarr;</span></a>';
		$html .= '</details>';
		$html .= '</div>';

		return $html;
	}

endif;

if ( ! class_exists( 'Niche_Blog_Pro_Note_Control' ) && class_exists( 'WP_Customize_Control' ) ) :

	/**
	 * A small locked card that stands in for a group of PRO options. It stores no value.
	 */
	class Niche_Blog_Pro_Note_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'nb_pro_note';

		/**
		 * Purchase link.
		 *
		 * @var string
		 */
		public $url = 'https://buy.polar.sh/polar_cl_kW3rumGxmfW3Z3WxrTaUSjACnz3VJPTTo7zTh2dOT5A';

		/**
		 * Render control markup.
		 *
		 * @return void
		 */
		public function render_content() {
			?>
			<div class="nb-pro-note">
				<span class="nb-pro-note-lock dashicons dashicons-lock" aria-hidden="true"></span>
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?> <span class="nb-pro-note-badge">PRO</span></span>
				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php endif; ?>
				<a class="button button-primary nb-pro-note-link" href="<?php echo esc_url( $this->url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get Niche Blog PRO', 'niche-blog' ); ?></a>
			</div>
			<?php
		}
	}

endif;
