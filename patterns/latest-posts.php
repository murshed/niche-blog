<?php
/**
 * Title: Latest Posts Grid
 * Slug: niche-blog/latest-posts
 * Categories: query
 * Keywords: posts, blog, latest, query
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Latest from the blog', 'niche-blog' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:query {"queryId":0,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"displayLayout":{"type":"flex","columns":3}} -->
<div class="wp-block-query">
<!-- wp:post-template -->
<!-- wp:group -->
<div class="wp-block-group">
<!-- wp:post-featured-image {"aspectRatio":"16/9","scale":"cover","style":{"border":{"radius":"12px"}}} /-->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-date {"fontSize":"small"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
