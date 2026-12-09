<?php
/**
 * Title: Big Quote
 * Slug: niche-blog/big-quote
 * Categories: featured
 * Keywords: quote, testimonial, pullquote
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|loose","bottom":"var:preset|spacing|loose","left":"var:preset|spacing|normal","right":"var:preset|spacing|normal"}}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--loose);padding-right:var(--wp--preset--spacing--normal);padding-bottom:var(--wp--preset--spacing--loose);padding-left:var(--wp--preset--spacing--normal)">
<!-- wp:quote {"className":"is-style-nb-highlight","style":{"typography":{"fontSize":"28px"}}} -->
<blockquote class="wp-block-quote is-style-nb-highlight" style="font-size:28px"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“The best time to start writing was yesterday. The second best time is after you finish this sentence.”', 'niche-blog' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( '— A procrastinating optimist', 'niche-blog' ); ?></cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:group -->
