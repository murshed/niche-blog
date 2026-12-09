<?php
/**
 * Title: Testimonial Row
 * Slug: niche-blog/testimonial-row
 * Categories: text
 * Keywords: testimonial, quotes, reviews
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:group {"align":"full","style":{"color":{"background":"#f6f8fb"},"spacing":{"padding":{"top":"var:preset|spacing|loose","bottom":"var:preset|spacing|loose"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background" style="background-color:#f6f8fb;padding-top:var(--wp--preset--spacing--loose);padding-bottom:var(--wp--preset--spacing--loose)">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'What readers say', 'niche-blog' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:quote {"className":"is-style-nb-highlight"} -->
<blockquote class="wp-block-quote is-style-nb-highlight"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“The clearest writing about this topic anywhere on the web.”', 'niche-blog' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( '— Long-time subscriber', 'niche-blog' ); ?></cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:quote {"className":"is-style-nb-highlight"} -->
<blockquote class="wp-block-quote is-style-nb-highlight"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“I built my whole site from these guides in a weekend.”', 'niche-blog' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( '— Weekend builder', 'niche-blog' ); ?></cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:quote {"className":"is-style-nb-highlight"} -->
<blockquote class="wp-block-quote is-style-nb-highlight"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“Honest reviews that saved me money and time.”', 'niche-blog' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( '— Careful shopper', 'niche-blog' ); ?></cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
