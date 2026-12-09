<?php
/**
 * Title: Cover Image Hero
 * Slug: niche-blog/cover-hero
 * Categories: featured
 * Keywords: hero, cover, image, intro
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:cover {"dimRatio":70,"align":"full","tagName":"section"} -->
<section class="wp-block-cover alignfull"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-70 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo esc_attr__( 'Wide landscape image', 'niche-blog' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
<!-- wp:heading {"textAlign":"center","style":{"color":{"text":"#ffffff"},"typography":{"fontSize":"48px"}}} -->
<h2 class="wp-block-heading has-text-align-center has-text-color" style="color:#ffffff;font-size:48px"><?php echo esc_html__( 'Field notes from the edge of the web', 'niche-blog' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","style":{"color":{"text":"rgba(255,255,255,0.85)"}}} -->
<p class="has-text-align-center has-text-color" style="color:rgba(255,255,255,0.85)"><?php echo esc_html__( 'Slow, thoughtful writing about design, code, and the open internet.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"style":{"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" style="border-radius:999px"><?php echo esc_html__( 'Read the latest', 'niche-blog' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div></section>
<!-- /wp:cover -->
