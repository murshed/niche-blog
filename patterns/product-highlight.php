<?php
/**
 * Title: Product Highlight
 * Slug: niche-blog/product-highlight
 * Categories: featured
 * Keywords: product, offer, price, shop, highlight
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:group {"backgroundColor":"soft","style":{"spacing":{"padding":{"top":"var:preset|spacing|normal","bottom":"var:preset|spacing|normal","left":"var:preset|spacing|normal","right":"var:preset|spacing|normal"}},"border":{"radius":"16px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-soft-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--normal);padding-right:var(--wp--preset--spacing--normal);padding-bottom:var(--wp--preset--spacing--normal);padding-left:var(--wp--preset--spacing--normal)">
<!-- wp:paragraph {"textColor":"accent"} -->
<p class="has-accent-color has-text-color"><strong><?php echo esc_html__( 'NEW', 'niche-blog' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Your product name', 'niche-blog' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Write one or two short lines about the product here. Say who it is for and why it is worth buying.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-large"} -->
<p class="has-x-large-font-size"><strong><?php echo esc_html__( '$29', 'niche-blog' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo esc_html__( 'Free updates', 'niche-blog' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html__( 'Friendly support', 'niche-blog' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html__( '30-day refund', 'niche-blog' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Buy now', 'niche-blog' ); ?></a></div>
<!-- /wp:button --><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Learn more', 'niche-blog' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
