<?php
/**
 * Title: About Sidebar Box
 * Slug: niche-blog/sidebar-about
 * Categories: text
 * Keywords: about, sidebar, biography, popular
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:group {"style":{"color":{"background":"#f6f8fb"},"border":{"radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|normal","bottom":"var:preset|spacing|normal","left":"var:preset|spacing|normal","right":"var:preset|spacing|normal"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-background" style="border-radius:14px;background-color:#f6f8fb;padding-top:var(--wp--preset--spacing--normal);padding-right:var(--wp--preset--spacing--normal);padding-bottom:var(--wp--preset--spacing--normal);padding-left:var(--wp--preset--spacing--normal)">
<!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'About me', 'niche-blog' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:image {"width":80,"height":80,"aspectRatio":"1","scale":"cover","style":{"border":{"radius":"999px"}}} -->
<figure class="wp-block-image" style="width:80px;height:80px"><img alt="<?php echo esc_attr__( 'Portrait of the author', 'niche-blog' ); ?>" style="border-radius:999px;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'I write about design, code, and building things on the web. 15+ years of shipping side projects.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Popular posts', 'niche-blog' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo esc_html__( 'A calm guide to CSS layouts', 'niche-blog' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'What I learned shipping 10 apps', 'niche-blog' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'The honest cost of running a blog', 'niche-blog' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
