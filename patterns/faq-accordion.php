<?php
/**
 * Title: FAQ Accordion
 * Slug: niche-blog/faq-accordion
 * Categories: text
 * Keywords: faq, questions, accordion, details
 * Viewport Width: 1280
 *
 * @package niche-blog
 */

?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Frequently asked questions', 'niche-blog' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Is the theme free to use?', 'niche-blog' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Yes. The free version includes every layout and the Customizer options. PRO adds extra feature switches.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Does it work with the block editor?', 'niche-blog' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Absolutely — Niche Blog ships block styles and patterns that work seamlessly with Gutenberg.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Can I change the colors?', 'niche-blog' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Yes. Color profiles in the Customizer sync every part of the theme — header, footer, links, and buttons.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Is it translation-ready?', 'niche-blog' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html__( 'All strings are wrapped in gettext calls and the theme ships a translation-ready languages folder.', 'niche-blog' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
