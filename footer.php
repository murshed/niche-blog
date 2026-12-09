<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package nice_blog
 */

?>
	</div><!-- #content -->
<!-- Footer Menu -->
<?php if ( has_nav_menu( 'footer_menu' ) ) : ?>
			<nav id="footer-navigation" class="footer-navigation niche-blog-navigation-menu" aria-label="<?php esc_attr_e( 'Footer menu', 'niche-blog' ); ?>">
				<div class="<?php echo esc_attr( niche_blog_get_container_class() ); ?>">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer_menu',
						'container'      => false,
						'menu_id'        => 'footer-menu',
						'menu_class'     => 'nav-menu',
					) );
					?>
				</div><!-- .container -->
			</nav><!-- #site-navigation -->
		<?php endif; ?>

	<?php if ( is_active_sidebar( 'footer-cta' ) ) : ?>
		<section id="footer-cta" class="nb-footer-cta">
			<div class="<?php echo esc_attr( niche_blog_get_container_class() ); ?>">
				<?php dynamic_sidebar( 'footer-cta' ); ?>
			</div>
		</section><!-- #footer-cta -->
	<?php endif; ?>

	<footer id="colophon" class="site-footer"<?php niche_blog_schema_attr( 'footer' ); ?>>
		<?php if ( is_active_sidebar( 'sidebar-2' ) || is_active_sidebar( 'sidebar-3' ) || is_active_sidebar( 'sidebar-4' ) ) : ?>
			<div id="footer-widgets" class="<?php echo esc_attr( niche_blog_get_container_class() ); ?>">
				<?php
					get_template_part( 'inc/footer', 'widgets' );
				?>
			</div><!-- .container -->
		<?php endif; ?>

		<div class="site-info">
			<div class="<?php echo esc_attr( niche_blog_get_container_class() ); ?>">
				<?php
				niche_blog_footer_credit(); ?>
			</div><!-- .container -->
		</div><!-- .site-info -->
	</footer><!-- #colophon -->

	<?php if ( get_theme_mod( 'show_back_to_top', true ) ) : ?>
	<a href="#page" aria-label="<?php esc_attr_e( 'Back to top', 'niche-blog' ); ?>" class="to-top"></a>
	<?php endif; ?>
	
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
