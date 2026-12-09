<?php
/**
 * Title: Newsletter Box
 * Slug: niche-blog/newsletter-box
 * Categories: buttons
 * Keywords: newsletter, subscribe, email
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:group {"style":{"color":{"background":"#f6f8fb"},"border":{"radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|normal","bottom":"var:preset|spacing|normal","left":"var:preset|spacing|normal","right":"var:preset|spacing|normal"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-background" style="border-radius:14px;background-color:#f6f8fb;padding-top:var(--wp--preset--spacing--normal);padding-right:var(--wp--preset--spacing--normal);padding-bottom:var(--wp--preset--spacing--normal);padding-left:var(--wp--preset--spacing--normal)">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Get the Friday digest', 'niche-blog' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Join thousands of readers. One email a week, unsubscribe anytime.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Subscribe', 'niche-blog' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
