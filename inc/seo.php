<?php
/**
 * SEO and AI-agent friendliness.
 *
 * - Meta description and Open Graph / Twitter cards.
 * - JSON-LD structured data graph (WebSite, Organization, WebPage, Article,
 *   Person, BreadcrumbList).
 *
 * Everything can be switched off from Niche Blog > Dashboard. Meta output and
 * structured data are skipped automatically when a dedicated SEO plugin is
 * active so tags are never duplicated.
 *
 * @package niche_blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a dedicated SEO plugin is handling meta tags and schema.
 *
 * @return bool
 */
function niche_blog_seo_plugin_active() {
	$active = defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' )
		|| defined( 'SLIM_SEO_VER' );

	return (bool) apply_filters( 'niche_blog_seo_plugin_active', $active );
}

/**
 * Whether the theme should print SEO meta tags.
 *
 * @return bool
 */
function niche_blog_seo_meta_enabled() {
	return (bool) get_theme_mod( 'seo_meta', true ) && ! niche_blog_seo_plugin_active();
}

/**
 * Whether the theme should print JSON-LD.
 *
 * @return bool
 */
function niche_blog_seo_schema_enabled() {
	return (bool) get_theme_mod( 'seo_schema', true ) && ! niche_blog_seo_plugin_active();
}

/**
 * Trim text to a sentence-friendly description length.
 *
 * @param string $text Raw text.
 * @param int    $max  Maximum characters.
 * @return string
 */
function niche_blog_seo_trim( $text, $max = 160 ) {
	$text = wp_strip_all_tags( strip_shortcodes( (string) $text ) );
	$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( $text, ENT_QUOTES, get_bloginfo( 'charset' ) ) ) );

	if ( function_exists( 'mb_strlen' ) && mb_strlen( $text ) > $max ) {
		$text = rtrim( mb_substr( $text, 0, $max - 1 ), " ,.;:-" ) . '…';
	} elseif ( ! function_exists( 'mb_strlen' ) && strlen( $text ) > $max ) {
		$text = rtrim( substr( $text, 0, $max - 1 ), " ,.;:-" ) . '…';
	}

	return $text;
}

/**
 * Description for the current request.
 *
 * @return string
 */
function niche_blog_seo_description() {
	$description = '';

	if ( is_singular() ) {
		$post = get_post();

		if ( $post && ! post_password_required( $post ) ) {
			$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : $post->post_content;
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$description = term_description();
	} elseif ( is_author() ) {
		$description = get_the_author_meta( 'description', get_queried_object_id() );
	} elseif ( is_post_type_archive() ) {
		$description = get_the_post_type_description();
	}

	if ( '' === trim( wp_strip_all_tags( (string) $description ) ) ) {
		$description = get_bloginfo( 'description', 'display' );
	}

	return niche_blog_seo_trim( $description );
}

/**
 * Best image URL for social sharing / schema.
 *
 * @return string
 */
function niche_blog_seo_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$url = get_the_post_thumbnail_url( null, 'full' );
		if ( $url ) {
			return $url;
		}
	}

	$default = (string) get_theme_mod( 'seo_default_image', '' );
	if ( $default ) {
		return $default;
	}

	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$logo = wp_get_attachment_image_url( $logo_id, 'full' );
		if ( $logo ) {
			return $logo;
		}
	}

	return (string) get_site_icon_url( 512 );
}

/**
 * Canonical URL for the current request.
 *
 * @return string
 */
function niche_blog_seo_url() {
	if ( is_singular() ) {
		return get_permalink();
	}

	if ( is_front_page() || is_home() ) {
		return is_paged() ? get_pagenum_link( get_query_var( 'paged' ) ) : home_url( '/' );
	}

	if ( is_category() || is_tag() || is_tax() ) {
		return get_term_link( get_queried_object() );
	}

	if ( is_author() ) {
		return get_author_posts_url( get_queried_object_id() );
	}

	global $wp;

	return home_url( add_query_arg( array(), $wp->request ? '/' . $wp->request . '/' : '/' ) );
}

/**
 * Print meta description, Open Graph and Twitter card tags.
 *
 * @return void
 */
function niche_blog_seo_meta_tags() {
	if ( ! niche_blog_seo_meta_enabled() || is_404() || is_search() || is_feed() ) {
		return;
	}

	$description = niche_blog_seo_description();
	$title       = wp_get_document_title();
	$url         = niche_blog_seo_url();
	$image       = niche_blog_seo_image();
	$type        = is_singular( 'post' ) ? 'article' : 'website';
	$twitter     = ltrim( (string) get_theme_mod( 'seo_twitter_handle', '' ), '@' );

	if ( is_wp_error( $url ) ) {
		$url = home_url( '/' );
	}

	echo "\n<!-- Niche Blog SEO -->\n";

	// WordPress core prints canonical links for single views only.
	if ( ! is_singular() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}

	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );

	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}

	if ( is_singular( 'post' ) ) {
		printf( '<meta property="article:published_time" content="%s">' . "\n", esc_attr( get_the_date( 'c' ) ) );
		printf( '<meta property="article:modified_time" content="%s">' . "\n", esc_attr( get_the_modified_date( 'c' ) ) );
	}

	printf( '<meta name="twitter:card" content="%s">' . "\n", esc_attr( $image ? 'summary_large_image' : 'summary' ) );
	if ( $twitter ) {
		printf( '<meta name="twitter:site" content="@%s">' . "\n", esc_attr( $twitter ) );
	}

	echo "<!-- /Niche Blog SEO -->\n";
}
add_action( 'wp_head', 'niche_blog_seo_meta_tags', 3 );

/**
 * Build the BreadcrumbList items for the current request.
 *
 * @return array
 */
function niche_blog_seo_breadcrumb_items() {
	$items = array(
		array(
			'name' => get_bloginfo( 'name' ),
			'url'  => home_url( '/' ),
		),
	);

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( $cats ) {
			$cat       = $cats[0];
			$ancestors = array_reverse( get_ancestors( $cat->term_id, 'category' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, 'category' );
				if ( $ancestor && ! is_wp_error( $ancestor ) ) {
					$items[] = array(
						'name' => $ancestor->name,
						'url'  => get_category_link( $ancestor ),
					);
				}
			}
			$items[] = array(
				'name' => $cat->name,
				'url'  => get_category_link( $cat ),
			);
		}
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor_id ) {
			$items[] = array(
				'name' => get_the_title( $ancestor_id ),
				'url'  => get_permalink( $ancestor_id ),
			);
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && ! empty( $term->term_id ) ) {
			$items[] = array(
				'name' => $term->name,
				'url'  => get_term_link( $term ),
			);
		}
		return $items;
	}

	if ( is_singular() ) {
		$items[] = array(
			'name' => wp_strip_all_tags( get_the_title() ),
			'url'  => get_permalink(),
		);
	}

	return $items;
}

/**
 * Print the JSON-LD structured data graph.
 *
 * @return void
 */
function niche_blog_seo_schema() {
	if ( ! niche_blog_seo_schema_enabled() || is_404() || is_search() || is_feed() ) {
		return;
	}

	$niche_blog_home   = home_url( '/' );
	$site_name  = get_bloginfo( 'name' );
	$lang       = get_bloginfo( 'language' );
	$page_url   = niche_blog_seo_url();
	$page_url   = is_wp_error( $page_url ) ? $niche_blog_home : $page_url;
	$logo_id    = get_theme_mod( 'custom_logo' );
	$logo_url   = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : get_site_icon_url( 512 );
	$publisher  = 'person' === get_theme_mod( 'seo_publisher_type', 'organization' ) ? 'Person' : 'Organization';
	$same_as    = array();

	foreach ( array_keys( niche_blog_social_networks() ) as $network ) {
		$key  = 'social_' . $network;
		$link = get_theme_mod( $key );
		if ( $link ) {
			$same_as[] = esc_url_raw( $link );
		}
	}

	$graph = array();

	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => $niche_blog_home . '#website',
		'url'             => $niche_blog_home,
		'name'            => $site_name,
		'description'     => get_bloginfo( 'description', 'display' ),
		'inLanguage'      => $lang,
		'publisher'       => array( '@id' => $niche_blog_home . '#publisher' ),
		'potentialAction' => array(
			array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => $niche_blog_home . '?s={search_term_string}',
				),
				'query-input' => 'required name=search_term_string',
			),
		),
	);

	$publisher_node = array(
		'@type' => $publisher,
		'@id'   => $niche_blog_home . '#publisher',
		'name'  => $site_name,
		'url'   => $niche_blog_home,
	);
	if ( $logo_url ) {
		$publisher_node['logo'] = array(
			'@type'      => 'ImageObject',
			'@id'        => $niche_blog_home . '#logo',
			'url'        => $logo_url,
			'contentUrl' => $logo_url,
		);
		if ( 'Person' === $publisher ) {
			$publisher_node['image'] = $logo_url;
		}
	}
	if ( $same_as ) {
		$publisher_node['sameAs'] = $same_as;
	}
	$graph[] = $publisher_node;

	$description = niche_blog_seo_description();
	$image       = niche_blog_seo_image();
	$is_article  = is_singular( 'post' );
	$page_type   = is_singular() ? 'WebPage' : ( is_home() || is_front_page() || is_archive() ? 'CollectionPage' : 'WebPage' );

	if ( is_author() ) {
		$page_type = 'ProfilePage';
	}

	$webpage = array(
		'@type'      => $page_type,
		'@id'        => $page_url . '#webpage',
		'url'        => $page_url,
		'name'       => wp_get_document_title(),
		'isPartOf'   => array( '@id' => $niche_blog_home . '#website' ),
		'inLanguage' => $lang,
	);
	if ( $description ) {
		$webpage['description'] = $description;
	}
	if ( is_singular() ) {
		$webpage['datePublished'] = get_the_date( 'c' );
		$webpage['dateModified']  = get_the_modified_date( 'c' );
		if ( $image ) {
			$webpage['primaryImageOfPage'] = array( '@type' => 'ImageObject', 'url' => $image );
		}
	}

	$crumbs = niche_blog_seo_breadcrumb_items();
	if ( count( $crumbs ) > 1 && ! is_front_page() ) {
		$list = array();
		foreach ( $crumbs as $i => $crumb ) {
			if ( is_wp_error( $crumb['url'] ) ) {
				continue;
			}
			$list[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => wp_strip_all_tags( $crumb['name'] ),
				'item'     => $crumb['url'],
			);
		}
		if ( $list ) {
			$graph[]               = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $page_url . '#breadcrumb',
				'itemListElement' => $list,
			);
			$webpage['breadcrumb'] = array( '@id' => $page_url . '#breadcrumb' );
		}
	}

	if ( $is_article ) {
		$post      = get_post();
		$author_id = (int) $post->post_author;
		$author    = array(
			'@type' => 'Person',
			'@id'   => get_author_posts_url( $author_id ) . '#person',
			'name'  => get_the_author_meta( 'display_name', $author_id ),
			'url'   => get_author_posts_url( $author_id ),
		);
		$bio       = get_the_author_meta( 'description', $author_id );
		if ( $bio ) {
			$author['description'] = niche_blog_seo_trim( $bio, 300 );
		}
		$author_links = array();
		foreach ( array( 'niche_blog_facebook', 'niche_blog_twitter', 'niche_blog_instagram', 'niche_blog_linkedin' ) as $meta_key ) {
			$value = get_the_author_meta( $meta_key, $author_id );
			if ( $value ) {
				$author_links[] = esc_url_raw( $value );
			}
		}
		if ( $author_links ) {
			$author['sameAs'] = $author_links;
		}
		$graph[] = $author;

		$content   = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		$word_count = str_word_count( $content );
		$article   = array(
			'@type'            => 'BlogPosting',
			'@id'              => $page_url . '#article',
			'isPartOf'         => array( '@id' => $page_url . '#webpage' ),
			'mainEntityOfPage' => array( '@id' => $page_url . '#webpage' ),
			'headline'         => wp_strip_all_tags( get_the_title() ),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'author'           => array( '@id' => $author['@id'] ),
			'publisher'        => array( '@id' => $niche_blog_home . '#publisher' ),
			'inLanguage'       => $lang,
			'wordCount'        => $word_count,
		);
		if ( $description ) {
			$article['description'] = $description;
		}
		if ( $image ) {
			$article['image'] = array( $image );
		}
		$cats = get_the_category();
		if ( $cats ) {
			$article['articleSection'] = wp_list_pluck( $cats, 'name' );
		}
		$tags = get_the_tags();
		if ( $tags ) {
			$article['keywords'] = implode( ', ', wp_list_pluck( $tags, 'name' ) );
		}
		if ( comments_open() || get_comments_number() ) {
			$article['commentCount'] = (int) get_comments_number();
		}
		$article['timeRequired'] = 'PT' . max( 1, (int) ceil( $word_count / 220 ) ) . 'M';
		$article['speakable']    = array(
			'@type'       => 'SpeakableSpecification',
			'cssSelector' => array( '.entry-title', '.entry-content > p:first-of-type' ),
		);
		$graph[]                 = $article;
	}

	$graph[] = $webpage;

	$graph = apply_filters( 'niche_blog_schema_graph', $graph );

	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
	);

	if ( $json ) {
		echo '<script type="application/ld+json" class="niche-blog-schema">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'wp_head', 'niche_blog_seo_schema', 4 );

