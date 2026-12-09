<?php
/**
 * Template Name: Landing Page
 *
 * A focused, sidebar-free page with a compact hero header.
 *
 * @package niche_blog
 */

get_header();
?>

<div id="content-wrap" class="container-narrow">
	<div id="primary" class="content-area">
		<main id="main" class="site-main nb-landing">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<?php if ( ! niche_blog_hide_page_title() ) : ?>
					<header class="entry-header page-header">
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
						<?php if ( get_the_excerpt() ) : ?>
							<p class="nb-landing-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php endif; ?>
					</header>
					<?php endif; ?>

					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</main><!-- #main -->
	</div><!-- #primary -->
</div><!-- .container-narrow -->

<?php
get_footer();
