<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package niche_blog
 */

if ( ! function_exists( 'niche_blog_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function niche_blog_posted_on() {
		if ( get_theme_mod( 'hide_posted_on', false ) ) {
			return;
		}
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf( $time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = '<span class="screen-reader-text">' . esc_html_x( 'Posted on: ', 'post date', 'niche-blog' ) . '</span>'
			. '<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>';

		echo '<span class="posted-on nb-meta-item">' . niche_blog_pro_icon( 'calendar' ) . '<span class="nb-meta-text">' . $posted_on . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
endif;

if ( ! function_exists( 'niche_blog_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function niche_blog_posted_by() {
		$byline = '<span class="screen-reader-text">' . esc_html_x( 'by: ', 'post author', 'niche-blog' ) . '</span>'
			. '<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>';

		echo '<span class="byline nb-meta-item">' . niche_blog_pro_icon( 'user' ) . '<span class="nb-meta-text">' . $byline . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
endif;

if ( ! function_exists( 'niche_blog_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function niche_blog_entry_footer() {
		$show_cats = 'post' === get_post_type() && ! get_theme_mod( 'hide_cat_links', false );
		$single    = is_single() && ! post_password_required();

		$categories_list = $show_cats ? get_the_category_list( esc_html__( ' / ', 'niche-blog' ) ) : '';
		$tags_list       = $single ? get_the_tag_list( '', '' ) : '';
		$has_comments    = $single && ( comments_open() || get_comments_number() );

		if ( $categories_list ) {
			printf(
				'<div class="nb-footer-group nb-footer-cats"><span class="nb-footer-label">%1$s</span><span class="cat-links">%2$s</span></div>',
				esc_html__( 'Filed under', 'niche-blog' ),
				$categories_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
		}

		if ( $tags_list ) {
			printf(
				'<div class="nb-footer-group nb-footer-tags"><span class="nb-footer-label">%1$s</span><span class="tags-links">%2$s</span></div>',
				esc_html__( 'Tags', 'niche-blog' ),
				$tags_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
		}

		if ( $has_comments || ( $single && get_edit_post_link() ) ) {
			echo '<div class="nb-footer-group nb-footer-actions">';

			if ( $has_comments ) {
				echo '<span class="comments-link">';
				comments_popup_link(
					sprintf(
						wp_kses(
							/* translators: %s: post title */
							__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'niche-blog' ),
							array( 'span' => array( 'class' => array() ) )
						),
						get_the_title()
					)
				);
				echo '</span>';
			}

			edit_post_link(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Edit <span class="screen-reader-text">%s</span>', 'niche-blog' ),
						array( 'span' => array( 'class' => array() ) )
					),
					get_the_title()
				),
				'<span class="edit-link">',
				'</span>'
			);

			echo '</div>';
		}
	}
endif;

if ( ! function_exists( 'niche_blog_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function niche_blog_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() && !is_page_template() ) :
			?>

			<div class="post-thumbnail">
				<?php the_post_thumbnail(); ?>
			</div><!-- .post-thumbnail -->

		<?php else : ?>

		<a class="post-thumbnail" href="<?php echo esc_url( get_permalink() ); ?>" aria-hidden="true" tabindex="-1">
			<?php
			the_post_thumbnail( 'post-thumbnail', array(
				'alt' => the_title_attribute( array(
					'echo' => false,
				) ),
			) );
			?>
		</a>

		<?php
		endif; // End is_singular().
	}
endif;

if ( ! function_exists( 'niche_blog_get_container_class' ) ) :
	/**
	 * Retrieve the container class based on customizer settings.
	 *
	 * @param string $context Optional page type: blog, single, archive or page.
	 *                        Header and footer pass nothing and follow Page Container Width.
	 * @return string Container class (container, container-full, or container-narrow).
	 */
	function niche_blog_get_container_class( $context = '' ) {
		$layout = get_theme_mod( 'page_container_width', 'default' );

		if ( in_array( $context, array( 'blog', 'single', 'archive', 'page' ), true ) ) {
			$own = get_theme_mod( 'container_width_' . $context, 'inherit' );

			if ( in_array( $own, array( 'default', 'full', 'narrow' ), true ) ) {
				$layout = $own;
			}
		}

		switch ( $layout ) {
			case 'full':
				return 'container-full';
			case 'narrow':
				return 'container-narrow';
			case 'default':
			default:
				return 'container';
		}
	}
endif;

if ( ! function_exists( 'niche_blog_get_grid_class' ) ) :
	/**
	 * Retrieve the blog grid class based on customizer settings.
	 *
	 * @return string Grid class (columns-1 to columns-4).
	 */
	function niche_blog_get_grid_class() {
		// Category, tag, author and date archives default to two columns.
		if ( is_archive() ) {
			$columns = absint( get_theme_mod( 'archive_grid_columns', 2 ) );
		} else {
			$columns = absint( get_theme_mod( 'blog_grid_columns', 3 ) );
		}

		return 'columns-' . max( 1, min( 4, $columns ) );
	}endif;
