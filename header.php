<?php
/**
 * Header - Niche Blog
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package niche_blog
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?><?php niche_blog_schema_attr( 'body' ); ?>>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'niche-blog' ); ?></a>

<?php wp_body_open(); ?>

<div id="page" class="site">

	<?php if ( is_front_page() || ( is_home() && ! is_paged() ) ) {
		get_template_part( 'inc/header', 'image' );
	} ?>
	
	<header id="masthead" class="site-header <?php echo esc_attr( 'header-layout-' . get_theme_mod( 'header_layout', 'left' ) ); ?>"<?php niche_blog_schema_attr( 'header' ); ?>>
		<div class="site-branding">
			<div class="<?php echo esc_attr( niche_blog_get_container_class() ); ?>">
				<div class="site-branding-logo">
					<?php the_custom_logo(); ?>
				</div><!-- .site-branding-logo -->

				<?php
				$niche_blog_show_title   = (bool) get_theme_mod( 'show_site_title', true );
				$niche_blog_show_tagline = (bool) get_theme_mod( 'show_tagline', true );
				$niche_blog_title_class  = $niche_blog_show_title ? 'site-title' : 'site-title screen-reader-text';
				?>
				<div class="site-branding-text">
					<?php if ( is_front_page() ) : ?>
						<h1 class="<?php echo esc_attr( $niche_blog_title_class ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
					<?php else : ?>
						<p class="<?php echo esc_attr( $niche_blog_title_class ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
					<?php endif; ?>

					<?php
					$description = get_bloginfo( 'description', 'display' );

					if ( $niche_blog_show_tagline && ( $description || is_customize_preview() ) ) :
						?>
						<p class="site-identity-description"><?php echo esc_html( $description ); ?></p>
					<?php endif; ?>
				</div><!-- .site-branding-text -->
			</div><!-- .container -->
		</div><!-- .site-branding -->

		<!-- Social Icons -->
		<div class="col-md-4 col-sm-4 col-xs-3">
					<ul class="social-header clearfix">
						<?php niche_blog_output_social_icons(); ?>
					</ul>
				</div>

		<div class="nb-header-actions">
			<?php do_action( 'niche_blog_header_actions' ); ?>
		</div>

		<nav id="site-navigation" class="main-navigation niche-blog-navigation-menu" aria-label="<?php esc_attr_e( 'Primary menu', 'niche-blog' ); ?>"<?php niche_blog_schema_attr( 'nav' ); ?>>
			<div class="<?php echo esc_attr( niche_blog_get_container_class() ); ?>">
				<button aria-label="<?php esc_attr_e( 'Menu', 'niche-blog' ); ?>" class="primary-menu-toggle" aria-controls="primary-menu" aria-expanded="false">
					<?php
						echo niche_blog_get_svg( array( 'icon' => 'bars' ) );
						echo niche_blog_get_svg( array( 'icon' => 'close' ) );
					?>
					<span class="primary-menu-label"><?php esc_html_e( 'Menu', 'niche-blog' ); ?></span>
				</button>

				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary_menu',
	    			'container' 	 => false,
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'nav-menu',
				) );
				?>
			</div><!-- .container -->
		</nav><!-- #site-navigation -->

	</header><!-- #masthead -->

	<?php do_action( 'niche_blog_before_main' ); ?>

	<div id="content" class="site-content" tabindex="-1">
		

