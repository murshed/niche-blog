<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package niche_blog
 */

get_header();
?>

<div id="content-wrap" class="<?php echo esc_attr( niche_blog_get_container_class( 'blog' ) ); ?>">
	<div id="primary" class="content-area">
		<main id="main" class="site-main">
			<?php if ( is_home() && ! is_front_page() ) :
				$posts_page_id = get_option( 'page_for_posts' );
				$blog_title    = $posts_page_id ? get_the_title( $posts_page_id ) : __( 'Blog', 'niche-blog' );
				?>
				<header class="page-header">
					<h1 class="page-title"><?php echo esc_html( $blog_title ); ?></h1>
				</header><!-- .page-header -->
			<?php endif; ?>

			<div class="blog-archive <?php echo esc_attr( niche_blog_get_grid_class() ); ?> clear">
				<?php
				if ( have_posts() ) :
					/* Start the Loop */
					while ( have_posts() ) :
						the_post();

						/*
						 * Include the Post-Type-specific template for the content.
						 * If you want to override this in a child theme, then include a file
						 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
						 */
						get_template_part( 'niche-blog-templates/content', get_post_type() );

					endwhile;

				else :

					get_template_part( 'niche-blog-templates/content', 'none' );

				endif;
				?>
			</div><!-- .blog-archive -->

			<?php
			the_posts_pagination(
				array(
					'prev_text'          => niche_blog_get_svg( array( 'icon' => 'arrow-left' ) ) . '<span class="screen-reader-text">' . __( 'Previous page', 'niche-blog' ) . '</span>',
					'next_text'          => '<span class="screen-reader-text">' . __( 'Next page', 'niche-blog' ) . '</span>' . niche_blog_get_svg( array( 'icon' => 'arrow-right' ) ),
					'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( 'Page', 'niche-blog' ) . ' </span>',
				)
			); ?>
		</main><!-- #main -->
	</div><!-- #primary -->

<?php get_sidebar(); ?>

</div><!-- .container -->

<?php
get_footer();
