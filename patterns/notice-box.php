<?php
/**
 * Title: Notice Box
 * Slug: niche-blog/notice-box
 * Categories: text
 * Keywords: notice, alert, tip, callout, info
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:group {"backgroundColor":"soft","style":{"border":{"width":"1px","color":"var:preset|color|border","radius":"16px"},"spacing":{"padding":{"top":"var:preset|spacing|normal","bottom":"var:preset|spacing|normal","left":"var:preset|spacing|normal","right":"var:preset|spacing|normal"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-soft-background-color has-background has-border-color" style="border-radius:16px;border-width:1px;border-color:var(--wp--preset--color--border);padding-top:var(--wp--preset--spacing--normal);padding-right:var(--wp--preset--spacing--normal);padding-bottom:var(--wp--preset--spacing--normal);padding-left:var(--wp--preset--spacing--normal)">
<!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Good to know', 'niche-blog' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Use this box for a tip, a warning or a short note that readers should not miss.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
