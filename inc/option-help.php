<?php
/**
 * Short "what it does / why use it" notes for the visual Customizer options.
 *
 * Shown in the info popup next to each option. If a screenshot named
 * assets/images/options/{control-id}.jpg (or .svg / .png / .webp) exists, the popup
 * shows it above the text and visitors can click it to enlarge.
 *
 * @package niche_blog
 */

/**
 * Help text keyed by control id. Each entry is array( what, why ).
 *
 * @return array
 */
function niche_blog_get_option_help() {
	$help = array(
		// Colors & Design.
		'color_profile'           => array( __( 'Applies a ready-made palette (accent, backgrounds, text and borders) to the whole site in one click.', 'niche-blog' ), __( 'The quickest way to a good-looking, consistent color scheme without choosing each color yourself.', 'niche-blog' ) ),
		'design_accent'           => array( __( 'The main brand color used for links, buttons, badges and highlights.', 'niche-blog' ), __( 'Matches the site to your logo and brand so calls to action stand out.', 'niche-blog' ) ),
		'color_bg'                => array( __( 'The page background color behind all content.', 'niche-blog' ), __( 'Sets the overall mood: bright and clean, or soft and warm.', 'niche-blog' ) ),
		'color_bg_soft'           => array( __( 'A second, softer background used for sections, meta pills and the footer.', 'niche-blog' ), __( 'Separates areas of the page gently without hard lines.', 'niche-blog' ) ),
		'color_text'              => array( __( 'The color of body text and headings.', 'niche-blog' ), __( 'Strong contrast against the background keeps articles easy to read.', 'niche-blog' ) ),
		'color_muted'             => array( __( 'The color of secondary text such as dates, meta and descriptions.', 'niche-blog' ), __( 'Lets supporting details recede so titles and content lead.', 'niche-blog' ) ),
		'color_border'            => array( __( 'The color of lines, outlines and dividers.', 'niche-blog' ), __( 'Fine-tunes how crisp or subtle cards and boxes look.', 'niche-blog' ) ),
		'color_card'              => array( __( 'The background color of post cards and boxes.', 'niche-blog' ), __( 'Makes cards lift off the page background, or blend in with it.', 'niche-blog' ) ),
		'design_skin'             => array( __( 'Chooses the overall look of cards and boxes (for example flat, outlined or soft).', 'niche-blog' ), __( 'Changes the personality of the site without touching colors.', 'niche-blog' ) ),
		'design_radius'           => array( __( 'How rounded the corners of cards, buttons and boxes are.', 'niche-blog' ), __( 'Sharp corners feel editorial; round corners feel friendly and modern.', 'niche-blog' ) ),
		'design_font_scale'       => array( __( 'Scales the body text size across the site.', 'niche-blog' ), __( 'Larger text improves readability; smaller text fits more on screen.', 'niche-blog' ) ),

		// Header & Navigation.
		'header_layout'           => array( __( 'Arranges the logo, menu and icons: centered, split or classic left-aligned.', 'niche-blog' ), __( 'Pick the arrangement that suits your logo shape and menu length.', 'niche-blog' ) ),
		'header_size'             => array( __( 'Sets how tall the header is.', 'niche-blog' ), __( 'A compact header leaves more room for content; a roomy one gives your logo presence.', 'niche-blog' ) ),
		'sticky_header'           => array( __( 'Keeps the header fixed at the top while visitors scroll.', 'niche-blog' ), __( 'Navigation and search stay one tap away on long pages.', 'niche-blog' ) ),
		'header_shrink_on_scroll' => array( __( 'Makes the sticky header slimmer once the page is scrolled.', 'niche-blog' ), __( 'Keeps navigation available while giving the content more space.', 'niche-blog' ) ),
		'header_search'           => array( __( 'Shows a search icon in the header that opens a search panel.', 'niche-blog' ), __( 'Helps visitors find older posts quickly.', 'niche-blog' ) ),
		'dark_mode_toggle'        => array( __( 'Adds a light/dark switch to the header.', 'niche-blog' ), __( 'Lets readers choose the theme that is easier on their eyes, day or night.', 'niche-blog' ) ),

		// Page Layout & Sidebars.
		'design_container_width'  => array( __( 'The maximum width of the main content area, in pixels.', 'niche-blog' ), __( 'Narrower keeps lines short and readable; wider uses big screens fully.', 'niche-blog' ) ),
		'page_container_width'    => array( __( 'The default container style for every page: default, narrow or full width.', 'niche-blog' ), __( 'One setting to switch the whole site between boxed and edge-to-edge layouts.', 'niche-blog' ) ),
		'container_width_blog'    => array( __( 'Container style for the blog and homepage only.', 'niche-blog' ), __( 'Give your homepage a wider, magazine feel while keeping other pages narrow.', 'niche-blog' ) ),
		'container_width_single'  => array( __( 'Container style for single posts only.', 'niche-blog' ), __( 'A narrow post column is easiest to read for long articles.', 'niche-blog' ) ),
		'container_width_archive' => array( __( 'Container style for category, tag, author and search pages.', 'niche-blog' ), __( 'Wide archives fit more cards per row.', 'niche-blog' ) ),
		'container_width_page'    => array( __( 'Container style for static pages such as About or Contact.', 'niche-blog' ), __( 'Full width suits landing pages; narrow suits text pages.', 'niche-blog' ) ),
		'blog_sidebar'            => array( __( 'Sidebar position on the blog and homepage: none, left or right.', 'niche-blog' ), __( 'A sidebar adds widgets and navigation; no sidebar keeps focus on the posts.', 'niche-blog' ) ),
		'single_post_sidebar'     => array( __( 'Sidebar position on single posts.', 'niche-blog' ), __( 'No sidebar gives articles a clean, distraction-free reading column.', 'niche-blog' ) ),
		'archive_sidebar'         => array( __( 'Sidebar position on archives and search results.', 'niche-blog' ), __( 'Keep widgets handy while visitors browse a category.', 'niche-blog' ) ),
		'page_sidebar'            => array( __( 'Sidebar position on static pages.', 'niche-blog' ), __( 'Remove it for clean landing and contact pages.', 'niche-blog' ) ),

		// Blog & Archives.
		'blog_layout'             => array( __( 'Shows posts as a list or a grid of cards.', 'niche-blog' ), __( 'Grids show more posts at a glance; lists suit text-heavy blogs.', 'niche-blog' ) ),
		'blog_grid_columns'       => array( __( 'How many cards sit side by side on the blog page.', 'niche-blog' ), __( 'More columns show more posts; fewer give each post more space.', 'niche-blog' ) ),
		'archive_grid_columns'    => array( __( 'How many cards sit side by side on archive pages.', 'niche-blog' ), __( 'Tune density separately from the blog page.', 'niche-blog' ) ),
		'excerpt_length'          => array( __( 'The number of words shown in each post summary.', 'niche-blog' ), __( 'Short summaries keep cards even; longer ones tell more of the story.', 'niche-blog' ) ),
		'excerpt_more_text'       => array( __( 'The text added when a summary is cut short.', 'niche-blog' ), __( 'A small signal that there is more to read.', 'niche-blog' ) ),
		'hide_posted_on'          => array( __( 'Hides the publish date on cards and posts.', 'niche-blog' ), __( 'Good for evergreen content where dates are not important.', 'niche-blog' ) ),
		'hide_entry_meta'         => array( __( 'Hides the author and other meta line.', 'niche-blog' ), __( 'Cleaner cards for single-author sites.', 'niche-blog' ) ),
		'hide_cat_links'          => array( __( 'Hides the category label on cards.', 'niche-blog' ), __( 'Removes visual clutter if you do not rely on categories.', 'niche-blog' ) ),
		'category_badge_style'    => array( __( 'The look of the category badge: filled, outlined or soft.', 'niche-blog' ), __( 'Badges help readers spot topics at a glance.', 'niche-blog' ) ),
		'category_badge_radius'   => array( __( 'How rounded the category badge is.', 'niche-blog' ), __( 'Pill shapes feel friendly; square tags feel editorial.', 'niche-blog' ) ),
		'category_badge_size'     => array( __( 'The size of the category badge.', 'niche-blog' ), __( 'Balance badge presence against the post title.', 'niche-blog' ) ),
		'category_badge_uppercase' => array( __( 'Shows badge text in capital letters.', 'niche-blog' ), __( 'Capitals read as labels and stand apart from titles.', 'niche-blog' ) ),
		'hover_effects'           => array( __( 'Adds a subtle motion when a card is hovered.', 'niche-blog' ), __( 'Gives instant feedback that a card is clickable.', 'niche-blog' ) ),
		'scroll_reveal'           => array( __( 'Fades cards in as they scroll into view.', 'niche-blog' ), __( 'Adds polish to long lists. Turn off for the fastest, calmest feel.', 'niche-blog' ) ),

		// Single posts.
		'single_title_image'      => array( __( 'Controls how the title block sits on a post with a featured image.', 'niche-blog' ), __( 'Choose between a title above the image or an inset, overlapped layout.', 'niche-blog' ) ),
		'show_reading_time'       => array( __( 'Shows an estimated reading time on posts.', 'niche-blog' ), __( 'Sets expectations and encourages visitors to start reading.', 'niche-blog' ) ),
		'show_updated_date'       => array( __( 'Shows when a post was last updated.', 'niche-blog' ), __( 'Builds trust by showing that content is kept fresh.', 'niche-blog' ) ),
		'show_author_box'         => array( __( 'Shows a short author box under each post.', 'niche-blog' ), __( 'Puts a face and name to your content.', 'niche-blog' ) ),
		'show_related_posts'      => array( __( 'Shows related posts after the article.', 'niche-blog' ), __( 'Keeps readers on your site longer.', 'niche-blog' ) ),
		'show_share_buttons'      => array( __( 'Shows share buttons on posts.', 'niche-blog' ), __( 'Makes it easy for readers to spread your content.', 'niche-blog' ) ),

		// Images.
		'archive_image_shape'     => array( __( 'The shape of featured images on cards: landscape, square, portrait and more.', 'niche-blog' ), __( 'A consistent shape makes grids look tidy.', 'niche-blog' ) ),
		'image_radius'            => array( __( 'The corner rounding of images across the site.', 'niche-blog' ), __( 'Match image corners to your card style.', 'niche-blog' ) ),

		// Buttons.
		'btn_style'               => array( __( 'Filled buttons have a solid color. Outlined buttons show only a border and fill in on hover.', 'niche-blog' ), __( 'Pick the one that suits your design.', 'niche-blog' ) ),
		'btn_shape'               => array( __( 'The corner shape of every button: square, slightly rounded, rounded or pill.', 'niche-blog' ), __( 'Match your buttons to the rest of your design.', 'niche-blog' ) ),
		'btn_size'                => array( __( 'How big buttons are: the space around the label.', 'niche-blog' ), __( 'Larger buttons are easier to tap on a phone.', 'niche-blog' ) ),
		'btn_border'              => array( __( 'The border around every button. Filled and outlined buttons share it, so they stay the same size.', 'niche-blog' ), __( 'Keeps filled and outlined buttons looking like a pair.', 'niche-blog' ) ),
		'btn_hover'               => array( __( 'What a button does when the pointer is over it: nothing, darken, lift up or grow slightly.', 'niche-blog' ), __( 'Gives instant feedback that the button can be clicked.', 'niche-blog' ) ),
		'btn_shadow'              => array( __( 'Adds a soft or strong shadow under every button.', 'niche-blog' ), __( 'Makes buttons stand out from the page.', 'niche-blog' ) ),
		'btn_spacing'             => array( __( 'The space between the letters of a button label.', 'niche-blog' ), __( 'Wide spacing gives a lighter, more modern look.', 'niche-blog' ) ),
		'btn_weight'              => array( __( 'How heavy the button text looks.', 'niche-blog' ), __( 'Bolder text stands out on busy pages.', 'niche-blog' ) ),
		'btn_uppercase'           => array( __( 'Writes every button label in capital letters.', 'niche-blog' ), __( 'A stronger call to action, if it suits your style.', 'niche-blog' ) ),

		// Content & Links, Announcement.
		'show_back_to_top'        => array( __( 'Shows a floating button that scrolls back to the top.', 'niche-blog' ), __( 'Saves scrolling on long articles and archives.', 'niche-blog' ) ),
		'heading_anchors'         => array( __( 'Adds a link icon next to headings so a section can be linked to directly.', 'niche-blog' ), __( 'Great for long guides that readers want to share by section.', 'niche-blog' ) ),
		'ab_enabled'              => array( __( 'Shows a message bar above the header.', 'niche-blog' ), __( 'Announce a sale, event or notice to every visitor.', 'niche-blog' ) ),
		'ab_dismissible'          => array( __( 'Lets visitors close the announcement bar.', 'niche-blog' ), __( 'Less intrusive for returning visitors.', 'niche-blog' ) ),
	);

	return apply_filters( 'niche_blog_option_help', $help );
}

/**
 * Data handed to the Customizer script: help text plus any screenshot found.
 *
 * @return array
 */
function niche_blog_get_option_help_data() {
	$dir  = get_template_directory() . '/assets/images/options/';
	$url  = get_template_directory_uri() . '/assets/images/options/';
	$data = array();

	foreach ( niche_blog_get_option_help() as $id => $note ) {
		$image = '';

		foreach ( array( 'svg', 'jpg', 'png', 'webp' ) as $ext ) {
			if ( file_exists( $dir . $id . '.' . $ext ) ) {
				$image = $url . $id . '.' . $ext;
				break;
			}
		}

		$data[ $id ] = array(
			'what'  => $note[0],
			'why'   => $note[1],
			'image' => $image,
		);
	}

	return $data;
}
