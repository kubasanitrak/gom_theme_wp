<?php
// SEO, structured data, AI-search helpers.
require_once get_template_directory() . '/inc/seo.php';

add_action( 'after_setup_theme', 'gom_theme_wp_setup' );
function gom_theme_wp_setup() {
	load_theme_textdomain( 'gom_theme_wp', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	global $content_width;
	if ( ! isset( $content_width ) ) $content_width = 640;


	register_nav_menus( array(
		'main-menu'    => __( 'Hlavni Menu', 'gom_theme_wp' ),
		'lang-switch'    => __( 'Lang Menu', 'gom_theme_wp' ),
		'index-menu'    => __( 'Product Menu', 'gom_theme_wp' ),
		'fcbk-mail-tel' => __( 'Social links', 'gom_theme_wp' ),
		// 'support' => __( 'Podpora', 'gom_theme_wp' ),
	) );
}

add_action( 'comment_form_before', 'gom_theme_wp_enqueue_comment_reply_script' );
function gom_theme_wp_enqueue_comment_reply_script() {
	if ( get_option( 'thread_comments' ) ) { wp_enqueue_script( 'comment-reply' ); }
}
add_filter( 'the_title', 'gom_theme_wp_title' );
function gom_theme_wp_title( $title ) {
	if ( $title == '' ) {
		return '&rarr;';
	} else {
		return $title;
	}
}

add_action( 'after_setup_theme', 'setup_woocommerce_support' );
function setup_woocommerce_support() {
  add_theme_support('woocommerce');
}

function wp_example_excerpt_length( $length ) {
    return 12;
}
add_filter( 'excerpt_length', 'wp_example_excerpt_length');

// RENAME SUBMENU TO SUBNAV
add_filter( 'nav_menu_submenu_css_class', 'rename_sub_menus', 10, 3 );
function rename_sub_menus( $classes, $args, $depth ){
    foreach ( $classes as $key => $class ) {
	    if ( $class == 'sub-menu' ) {
	        $classes[ $key ] = 'sub-nav';
	    }
	}
	return $classes;
}


// REMOVE HARDCODED WIDTH & HEIGHT INLINE IN THUMBNAIL
add_filter( 'post_thumbnail_html', 'remove_thumbnail_dimensions', 10, 3 );

function remove_thumbnail_dimensions( $html, $post_id, $post_image_id ) {
    $html = preg_replace( '/(width|height)=\"\d*\"\s/', "", $html );
    return $html;
}
// END REMOVE WIDTH & HEIGHT


//remove_filter ('the_content', 'wpautop');

add_filter( 'wp_title', 'gom_theme_wp_filter_wp_title' );
function gom_theme_wp_filter_wp_title( $title ) {
	return $title . esc_attr( get_bloginfo( 'name' ) );
}
add_action( 'widgets_init', 'gom_theme_wp_widgets_init' );
function gom_theme_wp_widgets_init() {
	// Arguments used in all register_sidebar() calls.
	$shared_args = array(
		'before_title'  => '<!-- ',
		'after_title'   => ' -->',
		// 'before_widget' => '<div class="widget %2$s"><div class="widget-content">',
		'before_widget' => ' ',
		// 'after_widget'  => '</div></div>',
		'after_widget'  => ' ',
	);

	register_sidebar( 
		array_merge(
			$shared_args,
			array (
				'name' => __( 'Footer', 'gom_theme_wp' ),
				'id' => 'footer-widget-area',
				// 'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
				// 'after_widget' => "</li>",
				// 'before_title' => '<h3 class="widget-title">',
				// 'after_title' => '</h3>',
			)
		)
	);
	/*
	register_sidebar( 
		array_merge(
			$shared_args,
			array (
				'name' => __( 'Rezervace', 'gom_theme_wp' ),
				'id' => 'rezervace-widget-area',
				// 'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
				// 'after_widget' => "</li>",
				// 'before_title' => '<h3 class="widget-title">',
				// 'after_title' => '</h3>',
			)
		)
	);
	*/
}

/* / — / — / — / — / — / — / — / — / — */
/* / — / — / — / — / — / — / — / — / — */
/* RESPONSIVE IMG LAZYLOAD RELATED SCRIPTS */
add_action( 'wp_enqueue_scripts', 'gom_scripts' );
function gom_scripts() {
	wp_register_script('gom-lazysizes', get_template_directory_uri() . '/assets/js/libs/lazysizes.min.js', array(), '1.0.1', true);
	wp_enqueue_script('gom-lazysizes');
	wp_register_script('gom-picturefill', get_template_directory_uri() . '/assets/js/libs/picturefill.min.js', array(), '1.0.1', true);
	wp_enqueue_script('gom-picturefill');
	wp_register_script('gom-gsap', get_template_directory_uri() . '/assets/js/libs/gsap.min.js', array(), '1.0.1', true);
	wp_enqueue_script('gom-gsap');
	wp_register_script('gom-custom-input', get_template_directory_uri() . '/assets/js/cart-custom-input.js', array(), '1.0.1', true);
	wp_enqueue_script('gom-custom-input');
	wp_register_script('gom-custom-js', get_template_directory_uri() . '/assets/js/gom-utility-script.js', array(), '1.0.3', true);
	wp_enqueue_script('gom-custom-js');
}


function gom_theme_wp_custom_pings( $comment ) {
	$GLOBALS['comment'] = $comment;
	?>
	<li <?php comment_class(); ?> id="li-comment-<?php comment_ID(); ?>"><?php echo comment_author_link(); ?></li>
	<?php 
}
add_filter( 'get_comments_number', 'gom_theme_wp_comments_number' );

function gom_theme_wp_comments_number( $count ) {
	if ( !is_admin() ) {
		global $id;
		$temp_comments = get_comments( 'status=approve&post_id=' . $id );
		$comments_by_type = separate_comments( $temp_comments );
		return count( $comments_by_type['comment'] );
	} else {
		return $count;
	}
}
/* / — / — / — / — / — / — / — / — / — */
/* / — / — / — / — / — / — / — / — / — */
/* WRAP THE POST CONTENT IN CUSTOM DIV */
/* / — / — / — / — / — / — / — / — / — */
/* / — / — / — / — / — / — / — / — / — */
// function wrap_content_in_div($content) {
//     global $post;
//     return '<div class="flow">'.$content.'</div>';
// }
#add_filter('the_content', 'wrap_content_in_div');
/* / — / — / — / — / — / — / — / — / — */
/* / — / — / — / — / — / — / — / — / — */
/* / — / — / — / — / — / — / — / — / — */
/* / — / — / — / — / — / — / — / — / — */


/*	 — — —  — — — — — — — — — — — — */
/*	 — — —  — — — — — — — — — — — — */
/*	 — — —  — — — — — — — — — — — — */
/*	 — — —  — — — — — — — — — — — — */
/* ACF CUSTOM BLOCKS
/*	 — — —  — — — — — — — — — — — — */
add_action( 'init', 'register_acf_blocks', 5 );
function register_acf_blocks() {
    foreach ( glob( __DIR__ . '/blocks/block-*' ) as $block_path ) {
		register_block_type( $block_path );
	}
	
	// Register js files in block directories
	// You'll have to name your js file "josh-my-block-name.js" so that it adds the right name space for the block.
	foreach ( glob(__DIR__ . '/blocks/block-*/*.js') as $path) {
		$file_name = pathinfo($path, PATHINFO_FILENAME);
		// wp_register_script( $file_name, get_stylesheet_directory_uri() . '/blocks/' . $file_name . '/' . $file_name . '.js', '', $GLOBALS['version']);
		wp_register_script( $file_name, get_stylesheet_directory_uri() . '/blocks/' . $file_name . '/' . $file_name . '.js', '');
	}
}

add_filter( 'acf/blocks/wrap_frontend_innerblocks', 'acf_should_wrap_innerblocks', 10, 2 );
function acf_should_wrap_innerblocks( $wrap, $name ) {
    // if ( $name == 'acf/test-block' ) {
        // return true;
    // }
    return false;
}
add_filter( 'acf/blocks/default_block_version', function() {
    return 3;
});
// Gutenberg custom stylesheet
function custom_gutenberg_editor_styles() {
    wp_enqueue_style(
        'admin-styles',
        get_stylesheet_directory_uri().'/assets/css/style-editor.css?v18-06-2025.01'
    );
}
add_action( 'admin_enqueue_scripts', 'custom_gutenberg_editor_styles' );


/* / — / — / — / — / — / – */
/* / — / — / — / — / — / – */
/* CUSTOMIZE WP LOGIN PAGE */
/* / — / — / — / — / — / – */

function my_login_logo() { ?>
    <style type="text/css">
        #login h1 a, .login h1 a {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' id='gom-icon' viewBox='0 0 500 1000'%3E%3Cpath class='gom-logo-part gom-logo-part_bottom' d='M498.546 216.154C503.105 261.189 496.713 310.282 482.59 346.657C474.761 366.749 463.066 385.11 453.899 404.609C431.253 452.861 399.143 479.832 359.204 514.772C338.243 533.083 312.624 541.545 285.37 544.861C278.978 545.653 272.189 544.366 265.747 543.129C222.934 534.914 179.872 525.016 139.883 507.249C108.417 493.244 54.1071 466.322 43.3542 430.343C38.2007 413.022 43.4533 392.83 43.2551 374.915C43.0073 353.734 40.2819 332.8 43.6515 311.717C53.8594 247.431 108.12 195.616 159.853 160.379C192.954 137.862 231.308 118.709 269.513 103.368C304.547 89.3127 353.505 62.5885 392.107 71.942C431.303 81.4439 463.76 113.661 481.004 148.997C490.469 168.347 496.168 191.656 498.645 216.104L498.546 216.154Z'/%3E%3Cpath class='gom-logo-part gom-logo-part_top' d='M1.59311 849.967C-4.93689 802.763 9.6072 753.479 27.0205 710.337C39.9321 678.241 51.1618 635.742 81.9814 616.128C101.769 603.547 123.833 605.429 145.847 601.566C171.225 597.108 194.921 585.765 219.656 578.83C247.161 571.104 275.754 571.351 303.606 565.407C327.697 560.256 348.128 548.022 370.736 538.908C436.283 512.409 471.407 547.626 458.149 616.128C446.722 675.12 415.061 718.559 386.022 769.329C359.407 815.889 321.86 853.434 275.457 880.181C242.758 899.003 206.892 909.405 169.939 916.042C136.695 921.986 90.3418 936.003 57.3455 927.137C30.8297 920.005 12.2786 894.793 5.25387 868.244C3.67084 862.201 2.48357 856.158 1.59311 850.066V849.967Z'/%3E%3C/svg%3E");
						height:160px;
						width:80px;
						background-size: contain;
						background-repeat: no-repeat;
						padding-bottom: 30px;
        }
    </style>
<?php }
add_action( 'login_enqueue_scripts', 'my_login_logo' );

function my_login_logo_url() {
    return home_url();
}
add_filter( 'login_headerurl', 'my_login_logo_url' );

function my_login_logo_url_title() {
    return esc_attr( get_bloginfo( 'name' ) );
    // return $title . esc_attr( get_bloginfo( 'name' ) );
}
add_filter( 'login_headertext', 'my_login_logo_url_title' );

/* / — / — / — / — / — / – */
/* END CUSTOMIZE WP LOGIN PAGE */
/* / — / — / — / — / — / – */
/* / — / — / — / — / — / – */

/* TRIM 00 AFTER PRODUCT PRICE */
add_filter( 'woocommerce_price_trim_zeros', '__return_true' );

/* / — / — / — / — / — / – / — / — / — / */
/* / — / — / — / — / — / – / — / — / — / */
/* ADDS SUPPORT FOR EDITOR COLOR PALETTE */
/* / — / — / — / — / — / – / — / — / — / */

function my_theme_color_features() {

    // The new colors we are going to add
    $newColorPalette = [
        [
            'name'  => __( 'Tmavomodrá', 'gom_theme_wp' ),
			'slug'  => 'tmavomodra',
			'color'	=> '#0B2A41',
        ],
        [
            'name'  => __( 'Modrá', 'gom_theme_wp' ),
			'slug'  => 'modra',
			'color' => '#304357',
        ],
        [
            'name'  => __( 'Oranžová', 'gom_theme_wp' ),
			'slug'  => 'oranzova',
			'color' => '#EB5F23',
        ],
    ];

    // Apply the color palette containing the original colors and 2 new colors:
    add_theme_support( 'editor-color-palette', $newColorPalette);
    // Disables color picker in block color palette.
    add_theme_support( 'disable-custom-colors' );
}
add_action( 'after_setup_theme', 'my_theme_color_features' );

/**
 * @snippet WooCommerce Display Variations as Radio Buttons
 * @author Misha Rudrastyh
 * @url https://rudrastyh.com/woocommerce/variations-as-radio-buttons.html
 */
add_filter( 'woocommerce_dropdown_variation_attribute_options_html', 'gom_variations_radios', 20, 2 );
function gom_variations_radios( $html, $args ) {

	// in wc_dropdown_variation_attribute_options() they also extract all the array elements into variables
	$options   = $args[ 'options' ];
	$product   = $args[ 'product' ];
	$attribute = $args[ 'attribute' ];
	$name      = $args[ 'name' ] ? $args[ 'name' ] : 'attribute_' . sanitize_title( $attribute );
	$id        = $args[ 'id' ] ? $args[ 'id' ] : sanitize_title( $attribute );
	$class     = $args[ 'class' ];

	if( empty( $options ) || ! $product ) {
		return $html;
	}
	
	// HTML for our radio buttons
	$radios = '<div class="gom-variation--radios">';

	// taxonomy-based attributes
	if( taxonomy_exists( $attribute ) ) {

		$terms = wc_get_product_terms(
			$product->get_id(),
			$attribute,
			array(
				'fields' => 'all',
			)
		);

		foreach( $terms as $term ) {
			if( in_array( $term->slug, $options, true ) ) {
				$checked = checked( $args[ 'selected' ], $term->slug, false );
				$radios .= "<div class='gom-variation--item'>";
				$radios .= "<input type=\"radio\" id=\"{$name}-{$term->slug}\" name=\"{$name}\" value=\"{$term->slug}\" {$checked}><label for=\"{$name}-{$term->slug}\">{$term->name}</label></div>";
			}
		}
	// individual product attributes
	} else {
		foreach( $options as $option ) {
			$checked = sanitize_title( $args[ 'selected' ] ) === $args[ 'selected' ] ? checked( $args[ 'selected' ], sanitize_title( $option ), false ) : checked( $args[ 'selected' ], $option, false );
			$radios .= "<div class='gom-variation--item'>";
			$radios .= "<input type=\"radio\" id=\"{$name}-{$option}\" name=\"{$name}\" value=\"{$option}\" {$checked}><label for=\"{$name}-{$option}\">{$option}</label></div>";
		}
	}
  
	$radios .= '</div>';

	return $html . $radios;
	
}

add_filter( 'woocommerce_billing_fields', 'make_phone_field_required', 10, 1 );

function make_phone_field_required( $fields ) {
    $fields['billing_phone']['required'] = true;
    return $fields;
}

/**
 * Format amount as whole crowns: "4 400 Kč"
 */
function gom_format_czk_amount( $amount ) {
	return number_format( (float) $amount, 0, ',', ' ' ) . ' Kč';
}

/**
 * True when product is on sale AND has a WooCommerce sale schedule (from and/or to).
 */
function gom_product_has_active_scheduled_sale( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return false;
	}
	if ( ! $product->is_on_sale() ) {
		return false;
	}
	$from = $product->get_date_on_sale_from();
	$to   = $product->get_date_on_sale_to();
	return (bool) ( $from || $to );
}

/**
 * Sale label: ACF override (product or parent) or auto "SLEVA X% PLATÍ j.n. — j.n."
 */
function gom_get_sale_label_text( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return '';
	}

	if ( function_exists( 'get_field' ) ) {
		$override = get_field( 'sale_label_override', $product->get_id() );
		if ( ( ! is_string( $override ) || trim( $override ) === '' ) && $product->is_type( 'variation' ) ) {
			$override = get_field( 'sale_label_override', $product->get_parent_id() );
		}
		if ( is_string( $override ) && trim( $override ) !== '' ) {
			return trim( $override );
		}
	}

	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();
	if ( $regular <= 0 || $sale <= 0 || $sale >= $regular ) {
		return '';
	}

	$pct   = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
	$parts = array( sprintf( __( 'SLEVA %d%%', 'gom_theme_wp' ), $pct ) );

	$from = $product->get_date_on_sale_from();
	$to   = $product->get_date_on_sale_to();
	if ( $from && $to ) {
		$parts[] = sprintf(
			__( 'PLATÍ %1$s — %2$s', 'gom_theme_wp' ),
			$from->date_i18n( 'j.n.' ),
			$to->date_i18n( 'j.n.' )
		);
	} elseif ( $from ) {
		$parts[] = sprintf(
			__( 'PLATÍ OD %s', 'gom_theme_wp' ),
			$from->date_i18n( 'j.n.' )
		);
	} elseif ( $to ) {
		$parts[] = sprintf(
			__( 'PLATÍ DO %s', 'gom_theme_wp' ),
			$to->date_i18n( 'j.n.' )
		);
	}

	return implode( ' ', $parts );
}

/**
 * Shared price HTML for product detail, variation AJAX, and shop-all.
 */
function gom_format_product_price_html( $product ) {
	if ( ! $product instanceof WC_Product || '' === $product->get_price() ) {
		return '';
	}

	if ( gom_product_has_active_scheduled_sale( $product ) ) {
		$regular_incl = wc_get_price_including_tax(
			$product,
			array( 'price' => $product->get_regular_price() )
		);
		$sale_price = $product->get_sale_price();
		$sale_incl  = '' !== $sale_price
			? wc_get_price_including_tax( $product, array( 'price' => $sale_price ) )
			: wc_get_price_including_tax( $product );

		$html  = '';
		$label = gom_get_sale_label_text( $product );
		if ( $label !== '' ) {
			$html .= '<span class="gom-sale-label">' . esc_html( $label ) . '</span>';
		}
		$html .= '<del aria-hidden="true"><span class="woocommerce-Price-amount amount">' . esc_html( gom_format_czk_amount( $regular_incl ) ) . '</span></del> ';
		$html .= '<ins><span class="woocommerce-Price-amount amount">' . esc_html( gom_format_czk_amount( $sale_incl ) ) . '</span></ins>';

		return $html;
	}

	$price_incl = wc_get_price_including_tax( $product );
	return esc_html( gom_format_czk_amount( $price_incl ) );
}

add_filter( 'woocommerce_get_price_html', 'custom_price_format', 100, 2 );
function custom_price_format( $price, $product ) {
	if ( '' === $product->get_price() ) {
		return $price;
	}

	$formatted = gom_format_product_price_html( $product );
	return $formatted !== '' ? $formatted : $price;
}

/**
 * Optional ACF text override for sale label (hybrid: empty = auto from schedule + %).
 */
add_action( 'acf/include_fields', 'gom_register_sale_label_override_field' );
function gom_register_sale_label_override_field() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_gom_sale_label',
			'title'                 => 'Akční sleva – popisek',
			'fields'                => array(
				array(
					'key'           => 'field_gom_sale_label_override',
					'label'         => 'Vlastní text slevy',
					'name'          => 'sale_label_override',
					'type'          => 'text',
					'instructions'  => 'Volitelné. Prázdné = automaticky „SLEVA X% PLATÍ …“ / „SALE X% VALID …“ podle jazyka stránky. U vlastní textu vyplňte v každé jazykové verzi produktu zvlášť.',
					'placeholder'   => 'SLEVA 10% PLATÍ 25.5. — 31.5.',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'product',
					),
				),
			),
			'position'              => 'side',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
}

