<?php
/**
 * GOM – SEO & AI-search helpers.
 *
 * - ACF "SEO" fields on pages / products / posts (title, description, OG image, noindex)
 * - ACF options page "GOM SEO" (Settings → GOM SEO) with per-language defaults
 * - <title>, meta description, Open Graph
 * - JSON-LD: Organization, WebSite, Product / ProductGroup, BreadcrumbList
 * - robots (noindex) + sitemap cleanup + hreflang x-default
 *
 * Homepage variants: published pages whose slug starts with "hp-" and that are NOT
 * the current front page (in any language) are automatically noindexed and left out
 * of the sitemap.
 *
 * @package gom_theme_wp
 */

defined( 'ABSPATH' ) || exit;

define( 'GOM_SEO_BRAND', 'GOM Perfumes' );

/* -------------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */

/** Current language slug: 'cs' | 'en'. */
function gom_seo_lang() {
	$lang = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : '';
	return $lang ? $lang : 'cs';
}

/**
 * Value from the GOM SEO options page for the current language, with a code default.
 *
 * @param string $key      Field base name (without _cs / _en suffix).
 * @param array  $defaults [ 'cs' => '', 'en' => '' ].
 */
function gom_seo_option( $key, $defaults = array() ) {
	$lang  = gom_seo_lang();
	$value = function_exists( 'get_field' ) ? get_field( $key . '_' . $lang, 'option' ) : '';
	if ( ! $value && isset( $defaults[ $lang ] ) ) {
		$value = $defaults[ $lang ];
	}
	return is_string( $value ) ? trim( $value ) : $value;
}

/** Plain text, single line, trimmed to ~$max chars on a word boundary. */
function gom_seo_clean_text( $text, $max = 0 ) {
	$text = html_entity_decode( wp_strip_all_tags( strip_shortcodes( (string) $text ) ), ENT_QUOTES, 'UTF-8' );
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );
	if ( $max && mb_strlen( $text ) > $max ) {
		$cut  = mb_substr( $text, 0, $max - 1 );
		$last = mb_strrpos( $cut, ' ' );
		$text = rtrim( $last ? mb_substr( $cut, 0, $last ) : $cut, " ,.;:–-" ) . '…';
	}
	return $text;
}

/** IDs of the front page in every language. */
function gom_seo_front_page_ids() {
	$front = (int) get_option( 'page_on_front' );
	if ( ! $front ) {
		return array();
	}
	$ids = array( $front );
	if ( function_exists( 'pll_get_post_translations' ) ) {
		$ids = array_merge( $ids, array_values( pll_get_post_translations( $front ) ) );
	}
	return array_map( 'intval', array_unique( $ids ) );
}

/** IDs of WooCommerce utility pages (cart, checkout, my account) in every language. */
function gom_seo_utility_page_ids() {
	$ids = array();
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return $ids;
	}
	foreach ( array( 'cart', 'checkout', 'myaccount' ) as $page ) {
		$id = (int) wc_get_page_id( $page );
		if ( $id > 0 ) {
			$ids[] = $id;
			if ( function_exists( 'pll_get_post_translations' ) ) {
				$ids = array_merge( $ids, array_values( pll_get_post_translations( $id ) ) );
			}
		}
	}
	return array_map( 'intval', array_unique( $ids ) );
}

/** Should this post be kept out of search engines? */
function gom_seo_is_noindex_post( $post ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return false;
	}
	if ( function_exists( 'get_field' ) && get_field( 'seo_noindex', $post->ID ) ) {
		return true;
	}
	if ( in_array( (int) $post->ID, gom_seo_utility_page_ids(), true ) ) {
		return true;
	}
	// Unused homepage variants (hp-*).
	if ( 'page' === $post->post_type && 0 === strpos( $post->post_name, 'hp-' ) ) {
		return ! in_array( (int) $post->ID, gom_seo_front_page_ids(), true );
	}
	return false;
}

/** The post the current request is about (front page included), or null. */
function gom_seo_queried_post() {
	if ( is_singular() || ( is_front_page() && get_option( 'page_on_front' ) ) ) {
		return get_queried_object();
	}
	return null;
}

/* -------------------------------------------------------------------------
 * ACF: field group on content + options page
 * ---------------------------------------------------------------------- */

add_action( 'acf/init', 'gom_seo_register_options_page' );
function gom_seo_register_options_page() {
	if ( ! function_exists( 'acf_add_options_sub_page' ) ) {
		return;
	}
	acf_add_options_sub_page(
		array(
			'page_title'  => 'GOM SEO',
			'menu_title'  => 'GOM SEO',
			'menu_slug'   => 'gom-seo',
			'parent_slug' => 'options-general.php',
			'capability'  => 'manage_options',
		)
	);
}

add_action( 'acf/include_fields', 'gom_seo_register_fields' );
function gom_seo_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// Per page / product / post.
	acf_add_local_field_group(
		array(
			'key'      => 'group_gom_seo',
			'title'    => 'SEO',
			'fields'   => array(
				array(
					'key'          => 'field_gom_seo_title',
					'label'        => 'SEO titulek',
					'name'         => 'seo_title',
					'type'         => 'text',
					'instructions' => 'Volitelné. Celý text značky <title> (cca 50–60 znaků). Prázdné = automaticky „Název – … | GOM Perfumes“.',
					'translations' => 'translate',
				),
				array(
					'key'          => 'field_gom_seo_description',
					'label'        => 'Meta description',
					'name'         => 'seo_description',
					'type'         => 'textarea',
					'rows'         => 3,
					'instructions' => 'Volitelné. Popis pro vyhledávače a AI (cca 140–160 znaků). Prázdné = začátek popisu produktu / stránky.',
					'translations' => 'translate',
				),
				array(
					'key'           => 'field_gom_seo_og_image',
					'label'         => 'Obrázek pro sdílení (OG)',
					'name'          => 'seo_og_image',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'instructions'  => 'Volitelné. Ideálně 1200 × 630 px. Prázdné = hlavní obrázek produktu / výchozí obrázek z Nastavení → GOM SEO.',
					'translations'  => 'copy_once',
				),
				array(
					'key'           => 'field_gom_seo_noindex',
					'label'         => 'Skrýt před vyhledávači (noindex)',
					'name'          => 'seo_noindex',
					'type'          => 'true_false',
					'ui'            => 1,
					'instructions'  => 'Stránka nebude indexována a zmizí ze sitemap. Varianty homepage „hp-…“, které nejsou nastavené jako úvodní stránka, jsou skryté automaticky.',
					'translations'  => 'translate',
				),
			),
			'location' => array(
				array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ),
				array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ),
				array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ),
			),
			'menu_order'      => 100,
			'position'        => 'normal',
			'style'           => 'default',
			'label_placement' => 'top',
			'active'          => true,
		)
	);

	// Options page: site-wide defaults per language.
	$lang_fields = array();
	foreach ( array( 'cs' => 'Čeština', 'en' => 'English' ) as $lang => $label ) {
		$lang_fields[] = array(
			'key'   => 'field_gom_seo_tab_' . $lang,
			'label' => $label,
			'type'  => 'tab',
		);
		$lang_fields[] = array(
			'key'          => 'field_gom_seo_home_title_' . $lang,
			'label'        => 'Titulek homepage',
			'name'         => 'seo_home_title_' . $lang,
			'type'         => 'text',
			'instructions' => 'Celý <title> úvodní stránky. Platí pro jakoukoli variantu homepage.',
		);
		$lang_fields[] = array(
			'key'          => 'field_gom_seo_home_description_' . $lang,
			'label'        => 'Meta description homepage',
			'name'         => 'seo_home_description_' . $lang,
			'type'         => 'textarea',
			'rows'         => 3,
		);
		$lang_fields[] = array(
			'key'          => 'field_gom_seo_product_suffix_' . $lang,
			'label'        => 'Přípona titulku produktu',
			'name'         => 'seo_product_suffix_' . $lang,
			'type'         => 'text',
			'instructions' => 'Výsledek: „RGYAL MO – {přípona} | GOM Perfumes“. Prázdné = bez přípony.',
		);
		$lang_fields[] = array(
			'key'          => 'field_gom_seo_org_description_' . $lang,
			'label'        => 'Popis značky (Schema.org Organization)',
			'name'         => 'seo_org_description_' . $lang,
			'type'         => 'textarea',
			'rows'         => 3,
			'instructions' => 'Krátký faktický popis značky pro vyhledávače a AI asistenty.',
		);
	}
	$lang_fields[] = array(
		'key'   => 'field_gom_seo_tab_global',
		'label' => 'Společné',
		'type'  => 'tab',
	);
	$lang_fields[] = array(
		'key'           => 'field_gom_seo_default_og_image',
		'label'         => 'Výchozí obrázek pro sdílení (OG)',
		'name'          => 'seo_default_og_image',
		'type'          => 'image',
		'return_format' => 'id',
		'preview_size'  => 'medium',
		'instructions'  => '1200 × 630 px. Prázdné = og-image.jpg ze šablony.',
	);
	$lang_fields[] = array(
		'key'          => 'field_gom_seo_same_as',
		'label'        => 'Profily značky (sameAs)',
		'name'         => 'seo_same_as',
		'type'         => 'textarea',
		'rows'         => 3,
		'instructions' => 'Jedna URL na řádek (Instagram, Facebook, Fragrantica …).',
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_gom_seo_options',
			'title'    => 'GOM SEO – výchozí hodnoty',
			'fields'   => $lang_fields,
			'location' => array(
				array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'gom-seo' ) ),
			),
			'style'    => 'default',
			'active'   => true,
		)
	);
}

/* -------------------------------------------------------------------------
 * Default texts (used when the options page is empty)
 * ---------------------------------------------------------------------- */

function gom_seo_defaults( $key ) {
	$defaults = array(
		'home_title'       => array(
			'cs' => 'GOM Perfumes – přírodní niche parfémy ručně vyráběné v Česku',
			'en' => 'GOM Perfumes – natural niche perfumes, handmade in Czechia',
		),
		'home_description' => array(
			'cs' => 'GOM Perfumes – nezávislá česká parfémová značka. Přírodní niche parfémy z esenciálních olejů a absolutních výtažků. Objevte celou kolekci v Discovery setu.',
			'en' => 'GOM Perfumes is an independent European perfume house. Natural niche perfumes made from essential oils and absolutes. Explore the whole collection with the Discovery Set.',
		),
		'product_suffix'   => array(
			'cs' => 'přírodní niche parfém',
			'en' => 'natural niche perfume',
		),
		'org_description'  => array(
			'cs' => 'Nezávislá česká parfémová značka vytvářející přírodní niche parfémy.',
			'en' => 'Independent European perfume house from Czechia creating natural niche perfumes.',
		),
	);
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : array();
}

/* -------------------------------------------------------------------------
 * <title>
 * ---------------------------------------------------------------------- */

add_filter( 'document_title_separator', function () {
	return '|';
} );

add_filter( 'pre_get_document_title', 'gom_seo_pre_title', 20 );
function gom_seo_pre_title( $title ) {
	if ( is_front_page() ) {
		$home = gom_seo_option( 'seo_home_title', gom_seo_defaults( 'home_title' ) );
		if ( $home ) {
			return esc_html( $home );
		}
	}
	$post = gom_seo_queried_post();
	if ( $post && function_exists( 'get_field' ) ) {
		$custom = trim( (string) get_field( 'seo_title', $post->ID ) );
		if ( $custom ) {
			return esc_html( $custom );
		}
	}
	return $title;
}

add_filter( 'document_title_parts', 'gom_seo_title_parts', 20 );
function gom_seo_title_parts( $parts ) {
	$parts['site'] = GOM_SEO_BRAND;
	unset( $parts['tagline'] );

	if ( is_singular( 'product' ) ) {
		$suffix = gom_seo_option( 'seo_product_suffix', gom_seo_defaults( 'product_suffix' ) );
		if ( $suffix ) {
			$parts['title'] = $parts['title'] . ' – ' . $suffix;
		}
	}
	return $parts;
}

/* -------------------------------------------------------------------------
 * Meta description + Open Graph
 * ---------------------------------------------------------------------- */

function gom_seo_description() {
	if ( is_front_page() ) {
		return gom_seo_option( 'seo_home_description', gom_seo_defaults( 'home_description' ) );
	}
	$post = gom_seo_queried_post();
	if ( ! $post ) {
		if ( is_tax() || is_category() || is_tag() ) {
			return gom_seo_clean_text( term_description(), 160 );
		}
		return '';
	}
	if ( function_exists( 'get_field' ) ) {
		$custom = trim( (string) get_field( 'seo_description', $post->ID ) );
		if ( $custom ) {
			return gom_seo_clean_text( $custom );
		}
	}
	if ( 'product' === $post->post_type && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( $post->ID );
		if ( $product ) {
			$text = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
			return gom_seo_clean_text( $text, 158 );
		}
	}
	if ( has_excerpt( $post ) ) {
		return gom_seo_clean_text( $post->post_excerpt, 158 );
	}
	// Text from core text blocks only (ACF blocks are not rendered here). May be empty: fill the SEO field.
	return gom_seo_clean_text( excerpt_remove_blocks( $post->post_content ), 158 );
}

/** Image ID used for sharing / schema. */
function gom_seo_image_id() {
	$post = gom_seo_queried_post();
	if ( $post && ! is_front_page() ) {
		if ( function_exists( 'get_field' ) && get_field( 'seo_og_image', $post->ID ) ) {
			return (int) get_field( 'seo_og_image', $post->ID );
		}
		if ( has_post_thumbnail( $post ) ) {
			return (int) get_post_thumbnail_id( $post );
		}
	}
	if ( function_exists( 'get_field' ) && get_field( 'seo_default_og_image', 'option' ) ) {
		return (int) get_field( 'seo_default_og_image', 'option' );
	}
	return 0;
}

function gom_seo_current_url() {
	if ( is_front_page() ) {
		return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	}
	$post = gom_seo_queried_post();
	if ( $post ) {
		$canonical = wp_get_canonical_url( $post );
		return $canonical ? $canonical : get_permalink( $post );
	}
	if ( is_tax() || is_category() || is_tag() ) {
		return get_term_link( get_queried_object() );
	}
	return '';
}

add_action( 'wp_head', 'gom_seo_head_meta', 2 );
function gom_seo_head_meta() {
	$description = gom_seo_description();
	$url         = gom_seo_current_url();
	$image_id    = gom_seo_image_id();
	$image       = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : get_template_directory_uri() . '/og-image.jpg';
	$locale      = 'en' === gom_seo_lang() ? 'en_GB' : 'cs_CZ';
	$alt_locale  = 'en' === gom_seo_lang() ? 'cs_CZ' : 'en_GB';

	echo "\n<!-- GOM SEO -->\n";
	if ( $description ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $description ) );
	}
	printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( GOM_SEO_BRAND ) );
	printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( wp_get_document_title() ) );
	if ( $description ) {
		printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $description ) );
	}
	if ( $url && ! is_wp_error( $url ) ) {
		printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( $url ) );
	}
	printf( '<meta property="og:type" content="%s" />' . "\n", is_singular( 'product' ) ? 'product' : 'website' );
	printf( '<meta property="og:locale" content="%s" />' . "\n", esc_attr( $locale ) );
	printf( '<meta property="og:locale:alternate" content="%s" />' . "\n", esc_attr( $alt_locale ) );
	printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $image ) );

	if ( is_singular( 'product' ) && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product && '' !== $product->get_price() ) {
			printf( '<meta property="product:price:amount" content="%s" />' . "\n", esc_attr( wc_format_decimal( wc_get_price_to_display( $product ), wc_get_price_decimals() ) ) );
			printf( '<meta property="product:price:currency" content="%s" />' . "\n", esc_attr( get_woocommerce_currency() ) );
		}
	}
	echo "<!-- /GOM SEO -->\n";
}

/* -------------------------------------------------------------------------
 * Robots, sitemap, hreflang
 * ---------------------------------------------------------------------- */

add_filter( 'wp_robots', 'gom_seo_wp_robots' );
function gom_seo_wp_robots( $robots ) {
	$post = gom_seo_queried_post();
	if ( $post && ! is_front_page() && gom_seo_is_noindex_post( $post ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['index'] );
	}
	return $robots;
}

// No author archives in the sitemap (exposes login names, no content value).
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

// Exclude noindexed posts / pages / products from the sitemap.
add_filter( 'wp_sitemaps_posts_query_args', 'gom_seo_sitemap_query_args', 10, 2 );
function gom_seo_sitemap_query_args( $args, $post_type ) {
	$exclude = gom_seo_utility_page_ids();

	$candidates = get_posts(
		array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'lang'           => '', // all languages (Polylang)
			'no_found_rows'  => true,
		)
	);
	foreach ( $candidates as $id ) {
		if ( gom_seo_is_noindex_post( $id ) ) {
			$exclude[] = (int) $id;
		}
	}

	if ( $exclude ) {
		$args['post__not_in'] = array_values( array_unique( array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), $exclude ) ) );
	}
	return $args;
}

// hreflang x-default → Czech (default language) version.
add_filter( 'pll_rel_hreflang_attributes', 'gom_seo_hreflang_x_default' );
function gom_seo_hreflang_x_default( $hreflangs ) {
	if ( ! isset( $hreflangs['x-default'] ) && is_array( $hreflangs ) && ! empty( $hreflangs ) ) {
		$default = function_exists( 'pll_default_language' ) ? pll_default_language( 'locale' ) : '';
		$default = $default ? str_replace( '_', '-', $default ) : '';
		foreach ( $hreflangs as $code => $url ) {
			if ( 'cs' === $code || 0 === strpos( (string) $code, 'cs' ) || ( $default && 0 === stripos( $default, (string) $code ) ) ) {
				$hreflangs['x-default'] = $url;
				break;
			}
		}
	}
	return $hreflangs;
}

/* -------------------------------------------------------------------------
 * JSON-LD
 * ---------------------------------------------------------------------- */

function gom_seo_home_url() {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

function gom_seo_org_id() {
	return home_url( '/#organization' );
}

function gom_seo_schema_organization() {
	$same_as = array();
	$raw     = function_exists( 'get_field' ) ? (string) get_field( 'seo_same_as', 'option' ) : '';
	foreach ( preg_split( '/\R/', $raw ) as $line ) {
		$line = trim( $line );
		if ( $line && wp_http_validate_url( $line ) ) {
			$same_as[] = $line;
		}
	}
	if ( ! $same_as ) {
		$same_as[] = 'https://www.instagram.com/gom_perfumes/';
	}

	return array(
		'@type'       => 'Organization',
		'@id'         => gom_seo_org_id(),
		'name'        => GOM_SEO_BRAND,
		'url'         => home_url( '/' ),
		'logo'        => array(
			'@type'  => 'ImageObject',
			'url'    => get_template_directory_uri() . '/assets/icon-512.png',
			'width'  => 512,
			'height' => 512,
		),
		'description' => gom_seo_option( 'seo_org_description', gom_seo_defaults( 'org_description' ) ),
		'sameAs'      => $same_as,
	);
}

function gom_seo_schema_website() {
	return array(
		'@type'      => 'WebSite',
		'@id'        => home_url( '/#website' ),
		'name'       => GOM_SEO_BRAND,
		'url'        => gom_seo_home_url(),
		'inLanguage' => 'en' === gom_seo_lang() ? 'en-GB' : 'cs-CZ',
		'publisher'  => array( '@id' => gom_seo_org_id() ),
	);
}

function gom_seo_schema_brand() {
	return array(
		'@type' => 'Brand',
		'name'  => GOM_SEO_BRAND,
	);
}

/** Adds gtin8/12/13/14 to $data based on length. */
function gom_seo_add_gtin( &$data, $gtin ) {
	$gtin = preg_replace( '/\D/', '', (string) $gtin );
	if ( in_array( strlen( $gtin ), array( 8, 12, 13, 14 ), true ) ) {
		$data[ 'gtin' . strlen( $gtin ) ] = $gtin;
	}
}

function gom_seo_availability( $product ) {
	switch ( $product->get_stock_status() ) {
		case 'outofstock':
			return 'https://schema.org/OutOfStock';
		case 'onbackorder':
			return 'https://schema.org/BackOrder';
		default:
			return 'https://schema.org/InStock';
	}
}

function gom_seo_offer( $product, $url ) {
	$offer = array(
		'@type'         => 'Offer',
		'url'           => $url,
		'price'         => wc_format_decimal( wc_get_price_to_display( $product ), wc_get_price_decimals() ),
		'priceCurrency' => get_woocommerce_currency(),
		'availability'  => gom_seo_availability( $product ),
		'itemCondition' => 'https://schema.org/NewCondition',
		'seller'        => array( '@id' => gom_seo_org_id() ),
	);
	if ( $product->is_on_sale() && $product->get_date_on_sale_to() ) {
		$offer['priceValidUntil'] = $product->get_date_on_sale_to()->date( 'Y-m-d' );
	}
	return $offer;
}

/** Perfume facts from ACF fields → schema additionalProperty. */
function gom_seo_perfume_properties( $product_id ) {
	$props = array();
	if ( ! function_exists( 'get_field' ) ) {
		return $props;
	}

	$tones = get_field( 'perfume_main_tones', $product_id );
	if ( is_array( $tones ) ) {
		for ( $i = 1; $i <= 3; $i++ ) {
			$label   = gom_seo_clean_text( isset( $tones[ 'perfume_main_tones_label' . $i ] ) ? $tones[ 'perfume_main_tones_label' . $i ] : '' );
			$content = gom_seo_clean_text( isset( $tones[ 'perfume_main_tones_content' . $i ] ) ? $tones[ 'perfume_main_tones_content' . $i ] : '' );
			if ( $label && $content ) {
				$props[] = array( '@type' => 'PropertyValue', 'name' => $label, 'value' => $content );
			}
		}
	}

	$ingredients = get_field( 'perfume_ingredients', $product_id );
	if ( is_array( $ingredients ) && ! empty( $ingredients['perfume_ingredients_content'] ) ) {
		$props[] = array(
			'@type' => 'PropertyValue',
			'name'  => 'en' === gom_seo_lang() ? 'Ingredients (INCI)' : 'Složení (INCI)',
			'value' => gom_seo_clean_text( $ingredients['perfume_ingredients_content'] ),
		);
	}

	$specs = get_field( 'perfume_speccs', $product_id );
	if ( is_array( $specs ) ) {
		$lines = array( isset( $specs['perfume_speccs_line1'] ) ? $specs['perfume_speccs_line1'] : '' );
		// Line 2 holds the size; variable products describe sizes in their variants instead.
		$product = wc_get_product( $product_id );
		if ( $product && ! $product->is_type( 'variable' ) && ! empty( $specs['perfume_speccs_line2'] ) ) {
			$lines[] = $specs['perfume_speccs_line2'];
		}
		$value = gom_seo_clean_text( implode( ' / ', array_filter( $lines ) ) );
		if ( $value ) {
			$props[] = array(
				'@type' => 'PropertyValue',
				'name'  => 'en' === gom_seo_lang() ? 'Specification' : 'Specifikace',
				'value' => $value,
			);
		}
	}

	$contained = get_field( 'perfumes_contained', $product_id );
	if ( is_array( $contained ) && $contained ) {
		$names = array();
		foreach ( $contained as $row ) {
			$p = ! empty( $row['perfume_product'] ) ? wc_get_product( $row['perfume_product'] ) : null;
			if ( $p ) {
				$names[] = $p->get_name();
			}
		}
		if ( $names ) {
			$props[] = array(
				'@type' => 'PropertyValue',
				'name'  => 'en' === gom_seo_lang() ? 'Contains' : 'Obsahuje',
				'value' => implode( ', ', $names ),
			);
		}
	}
	return $props;
}

function gom_seo_product_images( $product ) {
	$ids = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );
	if ( function_exists( 'get_field' ) ) {
		foreach ( array( 'header_img' => 'header_img_item', 'col_left_img' => 'col_left_img_item', 'col_right_img' => 'col_right_img_item' ) as $field => $sub ) {
			$rows = get_field( $field, $product->get_id() );
			if ( is_array( $rows ) ) {
				foreach ( $rows as $row ) {
					if ( ! empty( $row[ $sub ] ) ) {
						$ids[] = is_array( $row[ $sub ] ) ? $row[ $sub ]['ID'] : $row[ $sub ];
					}
				}
			}
		}
	}
	$urls = array();
	foreach ( array_unique( array_map( 'intval', $ids ) ) as $id ) {
		$url = wp_get_attachment_image_url( $id, 'large' );
		if ( $url ) {
			$urls[] = $url;
		}
	}
	return array_slice( $urls, 0, 6 );
}

function gom_seo_schema_product( $product ) {
	$url         = get_permalink( $product->get_id() );
	$description = gom_seo_clean_text( $product->get_description() ? $product->get_description() : $product->get_short_description() );
	$category    = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
	$keywords    = wp_get_post_terms( $product->get_id(), 'product_tag', array( 'fields' => 'names' ) );

	$data = array(
		'@type'       => $product->is_type( 'variable' ) ? 'ProductGroup' : 'Product',
		'@id'         => $url . '#product',
		'name'        => $product->get_name(),
		'description' => $description,
		'url'         => $url,
		'image'       => gom_seo_product_images( $product ),
		'brand'       => gom_seo_schema_brand(),
		'manufacturer' => array( '@id' => gom_seo_org_id() ),
	);
	if ( $category && ! is_wp_error( $category ) ) {
		$data['category'] = $category[0];
	}
	if ( $keywords && ! is_wp_error( $keywords ) ) {
		$data['keywords'] = implode( ', ', $keywords );
	}
	$props = gom_seo_perfume_properties( $product->get_id() );
	if ( $props ) {
		$data['additionalProperty'] = $props;
	}
	if ( $product->get_sku() ) {
		$data['sku'] = $product->get_sku();
	}
	if ( method_exists( $product, 'get_global_unique_id' ) ) {
		gom_seo_add_gtin( $data, $product->get_global_unique_id() );
	}

	if ( $product->is_type( 'variable' ) ) {
		$data['productGroupID'] = $product->get_sku() ? $product->get_sku() : (string) $product->get_id();
		$data['variesBy']       = array( 'https://schema.org/size' );
		$data['hasVariant']     = array();
		unset( $data['sku'] );

		foreach ( $product->get_children() as $child_id ) {
			$variation = wc_get_product( $child_id );
			if ( ! $variation || ! $variation->is_purchasable() || 'publish' !== get_post_status( $child_id ) ) {
				continue;
			}
			$size        = implode( ' ', array_filter( array_map( 'wc_clean', $variation->get_attributes() ) ) );
			$variant_url = $variation->get_permalink();
			$variant     = array(
				'@type'  => 'Product',
				'@id'    => $url . '#variant-' . $child_id,
				'name'   => trim( $product->get_name() . ' ' . $size ),
				'url'    => $variant_url,
				'size'   => $size,
				'offers' => gom_seo_offer( $variation, $variant_url ),
			);
			if ( $variation->get_image_id() && $variation->get_image_id() !== $product->get_image_id() ) {
				$variant['image'] = wp_get_attachment_image_url( $variation->get_image_id(), 'large' );
			}
			if ( $variation->get_sku() && $variation->get_sku() !== $product->get_sku() ) {
				$variant['sku'] = $variation->get_sku();
			}
			if ( method_exists( $variation, 'get_global_unique_id' ) && $variation->get_global_unique_id() ) {
				gom_seo_add_gtin( $variant, $variation->get_global_unique_id() );
			}
			$data['hasVariant'][] = $variant;
		}
	} else {
		$data['offers'] = gom_seo_offer( $product, $url );
	}

	return $data;
}

function gom_seo_schema_breadcrumbs( $product ) {
	$items = array(
		array(
			'@type'    => 'ListItem',
			'position' => 1,
			'name'     => GOM_SEO_BRAND,
			'item'     => gom_seo_home_url(),
		),
	);
	$terms = wp_get_post_terms( $product->get_id(), 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$link = get_term_link( $terms[0] );
		if ( ! is_wp_error( $link ) ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => $terms[0]->name,
				'item'     => $link,
			);
		}
	}
	$items[] = array(
		'@type'    => 'ListItem',
		'position' => count( $items ) + 1,
		'name'     => $product->get_name(),
		'item'     => get_permalink( $product->get_id() ),
	);
	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => get_permalink( $product->get_id() ) . '#breadcrumb',
		'itemListElement' => $items,
	);
}

add_action( 'wp_head', 'gom_seo_output_json_ld', 30 );
function gom_seo_output_json_ld() {
	if ( is_admin() || is_404() ) {
		return;
	}
	$graph = array( gom_seo_schema_organization(), gom_seo_schema_website() );

	if ( is_singular( 'product' ) && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$graph[] = gom_seo_schema_product( $product );
			$graph[] = gom_seo_schema_breadcrumbs( $product );
		}
	}

	$json = array(
		'@context' => 'https://schema.org',
		'@graph'   => apply_filters( 'gom_seo_json_ld_graph', $graph ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}

/* -------------------------------------------------------------------------
 * Image helper for lazysizes markup (crawler-visible fallback + alt)
 * ---------------------------------------------------------------------- */

/**
 * Alt text for an attachment: its own alt, else $fallback.
 */
function gom_img_alt( $image_id, $fallback = '' ) {
	$alt = trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) );
	return $alt ? $alt : $fallback;
}

/**
 * <noscript> fallback for a lazysizes image, so crawlers that don't run JS see it.
 */
function gom_img_noscript( $image_id, $alt = '', $size = 'large' ) {
	$src = wp_get_attachment_image_url( $image_id, $size );
	if ( ! $src ) {
		return '';
	}
	return '<noscript><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy"></noscript>';
}
