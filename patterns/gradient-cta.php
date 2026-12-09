<?php
/**
 * Title: Gradient CTA Banner
 * Slug: niche-blog/gradient-cta
 * Categories: buttons
 * Keywords: cta, newsletter, subscribe, gradient
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:group {"align":"full","style":{"color":{"gradient":"linear-gradient(135deg,#2c7dfa 0%,#7b5cfa 100%)"},"spacing":{"padding":{"top":"var:preset|spacing|loose","bottom":"var:preset|spacing|loose","left":"var:preset|spacing|normal","right":"var:preset|spacing|normal"}},"border":{"radius":"18px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background" style="border-radius:18px;background:linear-gradient(135deg,#2c7dfa 0%,#7b5cfa 100%);padding-top:var(--wp--preset--spacing--loose);padding-right:var(--wp--preset--spacing--normal);padding-bottom:var(--wp--preset--spacing--loose);padding-left:var(--wp--preset--spacing--normal)">
<!-- wp:heading {"textAlign":"center","style":{"color":{"text":"#ffffff"}}} -->
<h2 class="wp-block-heading has-text-align-center has-text-color" style="color:#ffffff"><?php echo esc_html__( 'Never miss a post', 'niche-blog' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","style":{"color":{"text":"rgba(255,255,255,0.85)"}}} -->
<p class="has-text-align-center has-text-color" style="color:rgba(255,255,255,0.85)"><?php echo esc_html__( 'One email each Friday with the best articles, tools, and links from the week.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"style":{"color":{"background":"#ffffff","text":"#1f2933"},"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-text-color has-background wp-element-button" style="border-radius:999px;color:#1f2933;background-color:#ffffff"><?php echo esc_html__( 'Join the newsletter', 'niche-blog' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
