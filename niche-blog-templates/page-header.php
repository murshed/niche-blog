<?php
/**
 * Page and archive header: eyebrow, title, description and result count.
 *
 * @package niche_blog
 */

if ( function_exists( 'niche_blog_hide_page_title' ) && niche_blog_hide_page_title() ) {
	return;
}

$niche_blog_eyebrow = '';
$niche_blog_count   = '';

if ( is_category() ) {
	$niche_blog_eyebrow = __( 'Category', 'niche-blog' );
} elseif ( is_tag() ) {
	$niche_blog_eyebrow = __( 'Tag', 'niche-blog' );
} elseif ( is_author() ) {
	$niche_blog_eyebrow = __( 'Author', 'niche-blog' );
} elseif ( is_search() ) {
	$niche_blog_eyebrow = __( 'Search results', 'niche-blog' );
} elseif ( is_404() ) {
	$niche_blog_eyebrow = __( 'Error 404', 'niche-blog' );
} elseif ( is_archive() ) {
	$niche_blog_eyebrow = __( 'Archive', 'niche-blog' );
}

$niche_blog_found = ( is_archive() || is_search() ) ? (int) $GLOBALS['wp_query']->found_posts : 0;
if ( $niche_blog_found ) {
	/* translators: %s: number of posts. */
	$niche_blog_count = sprintf( _n( '%s article', '%s articles', $niche_blog_found, 'niche-blog' ), number_format_i18n( $niche_blog_found ) );
}
?>
<header class="entry-header page-header nb-page-header">
	<?php if ( $niche_blog_eyebrow ) : ?>
		<p class="nb-page-eyebrow"><?php echo esc_html( $niche_blog_eyebrow ); ?></p>
	<?php endif; ?>

	<?php if ( is_search() ) : ?>
		<h1 class="entry-title page-title">
			<?php
			/* translators: %s: search query. */
			printf( esc_html__( 'Results for: %s', 'niche-blog' ), '<span>' . esc_html( get_search_query( false ) ) . '</span>' );
			?>
		</h1>
	<?php elseif ( is_404() ) : ?>
		<?php $niche_blog_404_title = trim( (string) get_theme_mod( 'nf_404_title', '' ) ); ?>
		<h1 class="entry-title page-title"><?php echo '' !== $niche_blog_404_title ? esc_html( $niche_blog_404_title ) : esc_html__( 'Oops! That page can&rsquo;t be found.', 'niche-blog' ); ?></h1>
	<?php elseif ( is_archive() ) : ?>
		<?php the_archive_title( '<h1 class="entry-title page-title">', '</h1>' ); ?>
	<?php else : ?>
		<?php the_title( '<h1 class="entry-title page-title">', '</h1>' ); ?>
	<?php endif; ?>

	<?php if ( is_archive() ) : ?>
		<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
	<?php endif; ?>

	<?php if ( $niche_blog_count ) : ?>
		<span class="nb-page-count"><?php echo esc_html( $niche_blog_count ); ?></span>
	<?php endif; ?>
</header><!-- .page-header -->
