<?php
/**
 * Title: Announcement Banner
 * Slug: niche-blog/announcement-banner
 * Categories: featured
 * Keywords: announcement, banner, promo
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:group {"align":"full","style":{"color":{"background":"#e8f1ff"},"spacing":{"padding":{"top":"var:preset|spacing|normal","bottom":"var:preset|spacing|normal","left":"var:preset|spacing|normal","right":"var:preset|spacing|normal"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background" style="background-color:#e8f1ff;padding-top:var(--wp--preset--spacing--normal);padding-right:var(--wp--preset--spacing--normal);padding-bottom:var(--wp--preset--spacing--normal);padding-left:var(--wp--preset--spacing--normal)">
<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:paragraph {"style":{"color":{"text":"#1f2933"}},"fontSize":"medium"} -->
<p class="has-text-color has-medium-font-size" style="color:#1f2933"><strong><?php echo esc_html__( 'New: ', 'niche-blog' ); ?></strong><?php echo esc_html__( 'the complete guide to theme.json is out now.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%">
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"style":{"color":{"background":"#2c7dfa"},"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-background wp-element-button" style="border-radius:999px;background-color:#2c7dfa"><?php echo esc_html__( 'Read the guide', 'niche-blog' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
