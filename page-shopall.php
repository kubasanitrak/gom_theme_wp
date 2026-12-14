<?php
/**
 * Template Name: PAGE SHOP ALL
 *
 * If the user has selected a static page for their homepage, this is what will
 * appear.
 * Learn more: https://codex.wordpress.org/Template_Hierarchy
 *
 * @package WordPress
 * @subpackage gom_theme_wp
 * @since 1.0
 * * @version 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

get_header();
// get_header('shop');
?>



<?php
do_action('woocommerce_before_shop_loop');



?>

<!-- PAGE CONTENT -->

	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

		<?php the_content(); ?>

		
		<?php
			$CLS = 'section section-content full-width section-shopall shop-all--container ';
		?>
			<div class="<?php echo $CLS; ?>" data-theme="default">


		<?php 
		// Get
			$args = array(
			    'post_type' => 'product',
			    'numberposts' => -1,
			);
			$products = get_posts( $args );
			// echo '<pre>';
			// print_r($products);
			// echo '</pre>';

			$temp_markup = '';

			foreach($products as $product):
				$product_s = wc_get_product( $product->ID );
			    

			    $temp_title = get_the_title($product->ID);
			    $temp_permalink = get_the_permalink($product->ID);
			    $SPECCS = get_field('perfume_speccs', $product->ID);
			    // $SPECCS = get_field('perfume_speccs', $product->ID);

			    if ($product_s->product_type == 'variable') :
					// print_r($product_s);
				    $variations = $product_s->get_available_variations();
				    /*/
				    echo '<pre>';
				    print_r($variations);
				    echo '</pre>';
				    /*/
				    // echo '<h2>';
				    // echo get_the_title($product->ID);
				    // echo '</h2>';

				    foreach($variations as $variant) :
				    	// print_r($variant);

				    	$temp_markup .= '<div class="shop-all--item"> ';
				    	$temp_markup .= '<div class="shop-all--item_img_container">';
						$temp_markup .= '<img class="lazyload" data-srcset="';
				    	$temp_markup .= $variant['image']['srcset'];
						$temp_markup .= '" data-src="';
				    	$temp_markup .= $variant['image']['src'];
						$temp_markup .= '" data-sizes="auto" alt="">';
				    	$temp_markup .= '</div>';
				    	$temp_markup .= '<h2 class="shop-all--item_title taL">';
				    	$temp_markup .= $temp_title;
				    	$temp_markup .= '</h2>';
				    	$temp_markup .= '<p class="plain taL">';
				    	$temp_markup .= $SPECCS['perfume_speccs_line1'];
				    	$temp_markup .= '</p>';
				    	$temp_markup .= '<p class="plain taL">';
				    	$temp_markup .= $variant['attributes']['attribute_pa_varianta'];
				    	$temp_markup .= '</p>';
				    	$temp_markup .= '<h3 class="woocommerce_product_price_class price">';
				    	$variation_product = wc_get_product( $variant['variation_id'] );
				    	$temp_markup .= $variation_product ? gom_format_product_price_html( $variation_product ) : '';
				    	$temp_markup .= '</h3>';
				    	$temp_markup .= '<a class="shop-all--item_link abs-link" ';
				    	$temp_markup .= 'href="';
				    	$temp_markup .= $temp_permalink;
				    	$temp_markup .= '"">';
				    	$temp_markup .= '</a>';
				    	$temp_markup .= '<form class="shop-all--item_form variations_form cart shop-all--item_cart" action="';
				    	$temp_markup .= '" method="post" enctype="multipart/form-data" data-product_id="';
						$temp_markup .= $product->ID;
				    	$temp_markup .= '" data-product_variations="';
						$temp_markup .= $variant['variation_id'];
				    	$temp_markup .= '" current-image="">';
				    	$temp_markup .= '<div class="woocommerce-variation-add-to-cart variations_button"><button type="submit" class="single_add_to_cart_button button alt">';
				    	$temp_markup .= __('Přidat do košíku', 'gom_theme_wp');
				    	$temp_markup .= '</button><input type="hidden" name="add-to-cart" value="';
						$temp_markup .= $product->ID;
						$temp_markup .= '"><input type="hidden" name="product_id" value="';
						$temp_markup .= $product->ID;
						$temp_markup .= '"><input type="hidden" name="variation_id" class="variation_id" value="';
						$temp_markup .= $variant['variation_id'];
						$temp_markup .= '">';
						$temp_markup .= '</div>';
						$temp_markup .= '</form>';
						$temp_markup .= '</div>';
				    endforeach;

			    //* NON VARIABLE PRODUCTS/
			    elseif ($product_s->product_type == 'simple') :
					// print_r($product);
					// print_r($SPECCS);
			    	$productID = $product->ID;
			    	$productByID = wc_get_product( $productID );
					$shopall_img_id = get_field('shopall_img_id', $productID);
				    $img_src = wp_get_attachment_image_url( $shopall_img_id, 'medium' );
			        $img_srcset = wp_get_attachment_image_srcset( $shopall_img_id, 'full' );
					$temp_markup .= '<div class="shop-all--item"> ';
			    	$temp_markup .= '<div class="shop-all--item_img_container">';
					$temp_markup .= '<img class="lazyload" data-srcset="';
			    	$temp_markup .= $img_srcset;
					$temp_markup .= '" data-src="';
			    	$temp_markup .= $img_src;
					$temp_markup .= '" data-sizes="auto" alt="">';
					/*
					*/
			    	$temp_markup .= '</div>';
			    	$temp_markup .= '<h2 class="shop-all--item_title taL">';
			    	$temp_markup .= $temp_title;
			    	$temp_markup .= '</h2>';
			    	$temp_markup .= '<p class="plain taL">';
			    	$temp_markup .= $SPECCS['perfume_speccs_line1'];
			    	$temp_markup .= '</p>';
			    	$temp_markup .= '<p class="plain taL">';
			    	$temp_markup .= $SPECCS['perfume_speccs_line2'];
			    	$temp_markup .= '</p>';
			    	$temp_markup .= '<h3 class="woocommerce_product_price_class price">';
			    	$temp_markup .= gom_format_product_price_html( $productByID );
			    	$temp_markup .= '</h3>';
			    	$temp_markup .= '<a class="shop-all--item_link abs-link" ';
			    	$temp_markup .= 'href="';
			    	$temp_markup .= $temp_permalink;
			    	$temp_markup .= '"">';
			    	$temp_markup .= '</a>';
			    	$temp_markup .= '<form class="shop-all--item_form variations_form cart shop-all--item_cart" action="';
			    	$temp_markup .= '" method="post" enctype="multipart/form-data" data-product_id="';
					$temp_markup .= $productID;
			    	$temp_markup .= '" >';
			    	$temp_markup .= '<button type="submit" name="add-to-cart" class="single_add_to_cart_button button alt" value="';
					$temp_markup .= $productID;
					$temp_markup .= '">';
			    	$temp_markup .= __('Přidat do košíku', 'gom_theme_wp');
			    	$temp_markup .= '</button>';
					$temp_markup .= '<input type="hidden" name="product_id" value="';
					$temp_markup .= $productID;
					$temp_markup .= '">';
					$temp_markup .= '</form>';
					$temp_markup .= '</div>';
									
				endif;
			endforeach;

			print $temp_markup;

		?>
			
			</div><!-- END SECTION CONTENT -->
		
	<?php endwhile; endif; ?>

<?php
do_action('woocommerce_after_shop_loop');
// get_footer( 'shop' );
get_footer(); 