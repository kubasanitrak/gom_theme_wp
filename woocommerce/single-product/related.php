<?php
/**
 * Related Products
 * 
 * GOM EDITED
 * 
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/related.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     10.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( $related_products ) : ?>

		<?php woocommerce_product_loop_start(); ?>
					
		<?php $RELATED_MARKUP_ARR = []; ?>

			<?php foreach ( $related_products as $related_product ) : ?>

					<?php

					$product_ID = $related_product->get_id();
					$post_object = get_post( $product_ID );

					setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found

					global $product;

					// Check if the product is a valid WooCommerce product and ensure its visibility before proceeding.
					if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) :
						return;
					endif;

					$TEMP_MARKUP = '';

					$TEMP_MARKUP .= '<li class="main-nav--item product-list-nav--item caps">';
					$TEMP_MARKUP .= '<a href="';
					$TEMP_MARKUP .= get_the_permalink($product_ID);
					$TEMP_MARKUP .= '">';
					$TEMP_MARKUP .= get_the_title($product_ID);
					$TEMP_MARKUP .= '</a></li>';
					?>
						<?php
						if ( has_term( array( 'tester', 'testsample' ), 'product_cat', $product_ID ) ) :
							// PUSH = PLACES ITEM AT THE END OF ARRAY
							array_push($RELATED_MARKUP_ARR, $TEMP_MARKUP);
						else:
							// UNSHIFT = PLACES ITEM AT THE BEGINING OF ARRAY
							array_unshift($RELATED_MARKUP_ARR, $TEMP_MARKUP);
						endif;
							
						?>

			<?php endforeach; ?>

			<?php
				foreach($RELATED_MARKUP_ARR as $MARKUP_ITEM):
					echo $MARKUP_ITEM;
				endforeach;
			?>


		<?php woocommerce_product_loop_end(); ?>

	<?php
endif;

wp_reset_postdata();
