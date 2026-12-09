<?php
/**
 * Template Name: Full Width
 *
 * A page without a sidebar.
 *
 * @package niche_blog
 */

get_header();
?>

<div id="content-wrap" class="container-full">
	<div id="primary" class="content-area">
		<main id="main" class="site-main">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'niche-blog-templates/content', 'page' );

				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;
			endwhile;
			?>
		</main><!-- #main -->
	</div><!-- #primary -->
</div><!-- .container-full -->

<?php
get_footer();
