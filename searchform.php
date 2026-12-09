<?php
/**
 * Search form.
 *
 * @package niche_blog
 */

$niche_blog_form_id = ! empty( $args['form_id'] ) ? $args['form_id'] : 'nb-search-field';
?>
<form role="search" method="get" class="nb-search-form search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $niche_blog_form_id ); ?>"><?php esc_html_e( 'Search for:', 'niche-blog' ); ?></label>
	<input id="<?php echo esc_attr( $niche_blog_form_id ); ?>" type="search" class="nb-search-field search-field" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Search articles…', 'niche-blog' ); ?>" autocomplete="off" />
	<button type="submit" class="nb-search-submit search-submit"><?php esc_html_e( 'Search', 'niche-blog' ); ?></button>
</form>
