<?php
/**
 * Template part for displaying posts in archives and the blog index.
 *
 * @package niche_blog
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'nb-post-card' ); ?><?php niche_blog_schema_attr( 'article' ); ?>>
	<div class="blog-post-item">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="featured-image">
				<a href="<?php echo esc_url( get_permalink() ); ?>" aria-hidden="true" tabindex="-1">
					<?php the_post_thumbnail( 'medium_large' ); ?>
				</a>
				<?php if ( is_sticky() ) : ?>
					<span class="nb-badge"><?php esc_html_e( 'Featured', 'niche-blog' ); ?></span>
				<?php endif; ?>
			</div><!-- .featured-image -->
		<?php endif; ?>

		<div class="entry-container">
			<?php
			if ( 'post' === get_post_type() && ! get_theme_mod( 'hide_cat_links', false ) ) :
				$categories = get_the_category();

				if ( $categories ) :
					?>
					<a class="nb-category" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
					<?php
				endif;
			endif;
			?>

			<?php
			$niche_blog_show_archive_meta = ! get_theme_mod( 'hide_posted_on', false ) || niche_blog_option( 'show_reading_time', true );
			?>

			<header class="entry-header">
				<?php
				the_title(
					'<h2 class="entry-title"' . niche_blog_schema_string( 'headline' ) . '><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">',
					'</a></h2>'
				);
				?>
			</header><!-- .entry-header -->

			<?php if ( $niche_blog_show_archive_meta ) : ?>
				<div class="entry-meta">
					<?php niche_blog_posted_on(); ?>
					<?php niche_blog_reading_time_markup(); ?>
				</div><!-- .entry-meta -->
			<?php endif; ?>

			<div class="entry-content">
				<?php the_excerpt(); ?>
			</div><!-- .entry-content -->

			<a class="nb-read-more" href="<?php echo esc_url( get_permalink() ); ?>">
				<span><?php echo esc_html( get_theme_mod( 'excerpt_more_text', __( 'Continue reading', 'niche-blog' ) ) ); ?></span>
				<span aria-hidden="true">&rarr;</span>
			</a>
		</div><!-- .entry-container -->
	</div><!-- .blog-post-item -->
</article><!-- #post-<?php the_ID(); ?> -->
