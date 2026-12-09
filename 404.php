<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package niche_blog
 */

get_header();
?>

<div id="content-wrap" class="<?php echo esc_attr( niche_blog_get_container_class() ); ?>">
	<div id="primary" class="content-area">
		<main id="main" class="site-main">
			<?php
			$niche_blog_404_layout  = 'left' === get_theme_mod( 'nf_404_layout', 'centered' ) ? 'left' : 'centered';
			$niche_blog_404_style   = 'card' === get_theme_mod( 'nf_404_style', 'plain' ) ? 'card' : 'plain';
			$niche_blog_404_message = trim( (string) get_theme_mod( 'nf_404_message', '' ) );
			$niche_blog_404_image   = (string) get_theme_mod( 'nf_404_image', '' );
			$niche_blog_404_btn_txt = trim( (string) get_theme_mod( 'nf_404_button_text', '' ) );
			$niche_blog_404_btn_url = trim( (string) get_theme_mod( 'nf_404_button_url', '' ) );
			?>
			<section class="error-404 not-found nb-404-layout-<?php echo esc_attr( $niche_blog_404_layout ); ?> nb-404-style-<?php echo esc_attr( $niche_blog_404_style ); ?>">
				<?php if ( $niche_blog_404_image ) : ?>
					<img class="nb-404-image" src="<?php echo esc_url( $niche_blog_404_image ); ?>" alt="" loading="lazy" decoding="async" />
				<?php endif; ?>
				<?php if ( get_theme_mod( 'nf_404_show_code', true ) ) : ?>
					<p class="nb-404-code" aria-hidden="true"><?php esc_html_e( '404', 'niche-blog' ); ?></p>
				<?php endif; ?>
				<?php get_template_part( 'niche-blog-templates/page-header' ); ?>

				<div class="page-content">
					<p>
						<?php
						if ( '' !== $niche_blog_404_message ) {
							echo esc_html( $niche_blog_404_message );
						} else {
							esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'niche-blog' );
						}
						?>
					</p>
					<?php if ( get_theme_mod( 'nf_404_show_button', false ) ) : ?>
						<p class="nb-404-actions">
							<a class="nb-404-button" href="<?php echo esc_url( '' !== $niche_blog_404_btn_url ? $niche_blog_404_btn_url : home_url( '/' ) ); ?>"><?php echo esc_html( '' !== $niche_blog_404_btn_txt ? $niche_blog_404_btn_txt : __( 'Back to homepage', 'niche-blog' ) ); ?></a>
						</p>
					<?php endif; ?>
					<?php
					if ( get_theme_mod( 'nf_404_show_search', true ) ) {
						get_search_form();
					}
					if ( get_theme_mod( 'nf_404_show_posts', true ) ) {
						niche_blog_404_suggestions( absint( get_theme_mod( 'nf_404_posts_count', 6 ) ) );
					}
					?>
				</div><!-- .page-content -->
			</section><!-- .error-404 -->
		</main><!-- #main -->
	</div><!-- #primary -->

</div><!-- .container -->

<?php
get_footer();
