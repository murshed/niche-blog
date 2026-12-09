<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package niche_blog
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?><?php niche_blog_schema_attr( 'article' ); ?>>
	<div class="blog-post-item">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="featured-image">
				<?php niche_blog_post_thumbnail(); ?>
			</div><!-- .featured-image -->
		<?php endif; ?>

		<div class="entry-container">
			<header class="entry-header">
				<?php
				if ( is_singular() ) :
					if ( ! niche_blog_hide_page_title() ) :
						the_title( '<h1 class="entry-title"' . niche_blog_schema_string( 'headline' ) . '>', '</h1>' );
					endif;
				else :
					the_title( '<h2 class="entry-title"' . niche_blog_schema_string( 'headline' ) . '><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
				endif;
				?>
			</header><!-- .entry-header -->

			<?php
			if ( 'post' === get_post_type() && ! get_theme_mod( 'hide_entry_meta', false ) ) :
				?>
				<div class="entry-meta">
					<?php
					niche_blog_posted_by();
					niche_blog_posted_on();
					niche_blog_reading_time_markup();
					niche_blog_updated_date_markup();
					?>
				</div><!-- .entry-meta -->
			<?php endif; ?>

			<?php do_action( 'niche_blog_single_before_content' ); ?>

			<div class="entry-content">
				<?php the_content(); ?>
			</div><!-- .entry-content -->

			<footer class="entry-footer">
				<?php niche_blog_entry_footer(); ?>
			</footer><!-- .entry-footer -->
		</div><!-- .entry-container -->
	</div><!-- .blog-post-item -->
</article><!-- #post-<?php the_ID(); ?> -->

<?php do_action( 'niche_blog_single_after_content' ); ?>
