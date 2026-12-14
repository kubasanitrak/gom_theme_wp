<?php

//Exit if accessed directly
if(!defined('ABSPATH')){
	return; 	
}

global $xoo_cp_gl_splk_value;

$cart_contents = WC()->cart->get_cart();
$show_full_cart = xoo_cp_helper()->get_general_option('m-fullcart') === 'yes' ? true : false;

if(!$show_full_cart){
	if(isset($cart_contents[$cart_item_key])){
		foreach ($cart_contents as $key => $value) {
			if($key != $cart_item_key) unset($cart_contents[$key]);
		}
	}
	else{
		return false;
	}
	
}

$cart_data = $cart_contents;


?>

<?php if(empty($cart_data)): ?>

	<span class="xoo-cp-empty-cart-notice"><?php _e('Your cart is empty','added-to-cart-popup-woocommerce'); ?></span>

	<a class="xcp-btn xoo-cp-sn-btn btn outline gom-cart-popup--cartisempty" href="<?php echo xoo_cp_helper()->get_general_option('txt-splk')?> "><?php _e('Shop Now','added-to-cart-popup-woocommerce'); ?></a>


<?php else: ?>
	<div class="xoo-cp-cart-table-cont gom-cart-popup--container">
		<!-- xoo-cp-cart -->
		<div class="xoo-cp-cart gom-cart-popup--content">
			<?php if($show_full_cart): ?>
				<!-- <tr class="xoo-cp-ths">
					<th scope="col" class="xcp-rhead"><?php #_e('Remove','added-to-cart-popup-woocommerce'); ?></th>
					<th scope="col"><?php #_e('Image','added-to-cart-popup-woocommerce'); ?></th>
					<th scope="col"><?php #_e('Title','added-to-cart-popup-woocommerce'); ?></th>
					<th scope="col" class="xcp-phead"><?php #_e('Price','added-to-cart-popup-woocommerce'); ?></th>
					<th scope="col"><?php #_e('Quantity','added-to-cart-popup-woocommerce'); ?></th>
					<th scope="col"><?php #_e('Total','added-to-cart-popup-woocommerce'); ?></th>
				</tr> -->
			<?php endif; ?>

		<?php

		foreach ( $cart_data as $cart_item_key => $cart_item ) {

				if(function_exists('wc_pb_is_bundled_cart_item')){
					if(wc_pb_is_bundled_cart_item($cart_item)) continue;
				}

				//Woocommerce Bundled Products
					$bundled_parent  = $bundled_child = null;
					$extra_classes 	 = array();
					if(isset($cart_item['bundled_items'])){
						$bundled_parent = true;
						$extra_classes[] = 'xoo-cp-bundled-parent';
					}
					elseif(isset($cart_item['bundled_by'])){
						$bundled_child = true;
						$extra_classes[] = 'xoo-cp-bundled-child';
					}


					//Mix and match
					if(isset($cart_item['mnm_contents'])){
						$bundled_parent = true;
						$extra_classes[] = 'xoo-cp-mnm-parent';
					}
					elseif(isset($cart_item['mnm_container'])){
						$bundled_child = true;
						$extra_classes[] = 'xoo-cp-mnm-child';
					}

					//Composite products
					if(isset($cart_item['composite_children'])){
						$bundled_parent = true;
						$extra_classes[] = 'xoo-cp-comp-parent';
					}
					elseif(isset($cart_item['composite_parent'])){
						$bundled_child = true;
						$extra_classes[] = 'xoo-cp-comp-child';
					}


					//Chained
					if( isset( $cart_item['chained_item_of'] ) ){
						$bundled_child = true;
						$extra_classes[] = 'xoo-cp-chained-child';
					}


					if($bundled_parent){
						$extra_classes[] = 'xoo-cp-is-parent';
					}
					elseif($bundled_child){
						$extra_classes[] = 'xoo-cp-is-child';
					}

				//If yith bundle
				if( isset( $cart_item['bundled_by'] )  || isset( $cart_item['woosb_parent_id']) ) continue;

				$is_yith_bundle_parent = true;
				$bundled_html = '';

				if( isset( $cart_item['cartstamp'] ) && !empty( $cart_item['cartstamp'] )  ) {
					foreach ( $cart_item['cartstamp'] as $ch_product_data ) {
						$child_product = wc_get_product( $ch_product_data['product_id'] );		
						$bundled_html .= '<span>'.$child_product->get_title().'</span>';
					}
				}

				$_product     = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );

				$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

				$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );


				
				$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );

				
				$product_name =  apply_filters( 'woocommerce_cart_item_name', $_product->get_title(), $cart_item, $cart_item_key ) . '&nbsp;';
				
										

				$product_price = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );

				$product_subtotal = apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key );

				// Meta data
				$attributes = '';

				//Variation
				$attributes .= $_product->is_type('variable') || $_product->is_type('variation')  ? wc_get_formatted_variation($_product) : '';
				// Meta data
				if(version_compare( WC()->version , '3.3.0' , "<" )){
					$attributes .=  WC()->cart->get_item_data( $cart_item );
				}
				else{
					$attributes .=  wc_get_formatted_cart_item_data( $cart_item );
				}

				$defaults = array(
					'input_value' 	=> $cart_item['quantity'],
                    'max_value' 	=>  apply_filters( 'woocommerce_quantity_input_max', $_product->get_max_purchase_quantity(), $_product ),
                    'min_value' 	=> apply_filters( 'woocommerce_quantity_input_min', $_product->get_min_purchase_quantity(), $_product ),
                    'step'      	=> apply_filters( 'woocommerce_quantity_input_step', 1, $_product ),
                    'pattern'   	=> apply_filters( 'woocommerce_quantity_input_pattern', has_filter( 'woocommerce_stock_amount', 'intval' ) ? '[0-9]*' : '' ),
                );

                if( isset( $cart_item['composite_parent'] ) ){
                	$composite_item = $cart_item[ 'composite_data' ][ $cart_item['composite_item'] ];
                	$defaults['min_value'] = $composite_item['quantity_min'];
                	$defaults['max_value'] = $composite_item['quantity_max'];
                }

                $args = apply_filters( 'woocommerce_quantity_input_args', $defaults , $_product );

		?>

			<div class="xoo-cp-pdetails gom-cart-popup--row gom-cart-popup--row_details <?php echo implode(' ',$extra_classes); ?>" data-xoo_cp_key="<?php echo $cart_item_key; ?>">
				<!-- xoo-cp-remove  -->
				<div data-label="<?php _e('Remove','added-to-cart-popup-woocommerce'); ?>" class="xoo-cp-remove gom-cart-popup--col gom-cart-popup--col_remove">
					<?php if(!$bundled_child): ?>
						<span class="xoo-cp-icon-close xoo-cp-remove-pd gom-cart-popup--col_remove_icn"></span>
					<?php endif; ?>
				</div>
				<!-- xoo-cp-pimg -->
				<div data-label="<?php _e('Image','added-to-cart-popup-woocommerce'); ?>" class="gom-cart-popup--col gom-cart-popup--col_img"><?php echo $thumbnail; ?></div>
				<!-- xoo-cp-ptitle -->
				<div data-label="<?php _e('Title','added-to-cart-popup-woocommerce'); ?>" class="gom-cart-popup--col gom-cart-popup--col_title"><a href="<?php echo $product_permalink; ?>"><?php echo $product_name; ?></a>

					<?php if($attributes): ?>
						<div class="xoo-cp-variations"><?php echo $attributes; ?></div>
					<?php endif; ?>

					<?php if( isset( $is_yith_bundle_parent ) ): ?>
						<div class="xoo-cp-yith-bundled-items"><?php echo $bundled_html; ?></div>
					<?php endif; ?>

				</div>
				<!-- xoo-cp-pprice -->
				<div data-label="<?php _e('Price','added-to-cart-popup-woocommerce'); ?>" class=" gom-cart-popup--col gom-cart-popup--col_price"><?php echo $product_price; ?></div>
				<!-- xoo-cp-pqty -->
				<div data-label="<?php _e('Quantity','added-to-cart-popup-woocommerce'); ?>" class="xoo-cp-pqty gom-cart-popup--col gom-cart-popup--col_qty">

					<?php if ( $_product->is_sold_individually() || xoo_cp_helper()->get_general_option('m-qtyen') !== 'yes' ): ?>
						<span><?php echo $cart_item['quantity']; ?></span>				
					<?php else: ?>
						<div class="xoo-cp-qtybox">
						<span class="xcp-minus xcp-chng">-</span>
						<input type="number" class="xoo-cp-qty" max="<?php esc_attr_e( 0 < $args['max_value'] ? $args['max_value'] : '' ); ?>" min="<?php esc_attr_e($args['min_value']); ?>" step="<?php echo esc_attr_e($args['step']); ?>" value="<?php echo $cart_item['quantity'] ?>" pattern="<?php esc_attr_e( $args['pattern'] ); ?>">
						<span class="xcp-plus xcp-chng">+</span></div>
					<?php endif; ?>

				</div>
				<!-- xoo-cp-ptotal -->
				<div data-label="<?php _e('Total','added-to-cart-popup-woocommerce'); ?>" class="xoo-cp-ptotal gom-cart-popup--col gom-cart-popup--col_total"><?php echo $product_subtotal; ?></div>
			</div>
		<?php }; ?>

		</div>
	</div>
<!-- xoo-cp-table-bottom -->
	<div class="gom-cart-popup--row gom-cart-popup--row_summary">
		
		<div class="gom-cart-popup--sum">
			<span class="xcp-totxt"><?php _e('Total','added-to-cart-popup-woocommerce');?> : </span><span class="xcp-ctotal"><?php echo wc_price(WC()->cart->subtotal); ?></span>
		</div>

	</div>

	<!-- <div class="xoo-cp-cart-btns"> -->
	<div class="gom-cart-popup--row gom-cart-popup--row_btns">

		<?php if($show_full_cart): ?>
			<!-- <a class="btn outline xoo-cp-empct gom-cart-popup--empty_cart"><span class="xoo-cp-icon-close"></span><?php #_e('Empty Cart','added-to-cart-popup-woocommerce'); ?></a> -->
			<a class="btn outline xoo-cp-empct gom-cart-popup--empty_cart"><?php _e('Empty Cart','added-to-cart-popup-woocommerce'); ?></a>
		<?php endif; ?>
		<!-- xoo-cp-btn-vc xcp-btn -->
		<a class="btn outline gom-cart-popup--view_cart" href="<?php echo wc_get_cart_url(); ?>"><?php _e('View Cart','added-to-cart-popup-woocommerce'); ?></a>
		<!-- xoo-cp-btn-ch xcp-btn -->
		<a class="btn outline gom-cart-popup--go2checkout" href="<?php echo wc_get_checkout_url(); ?>"><?php _e('Checkout','added-to-cart-popup-woocommerce'); ?></a>
		<!-- xoo-cp-close xcp-btn -->
		<a class="btn outline gom-cart-popup--go2shop" href="<?php echo apply_filters('xoo_cp_continue_shopping_url',''); ?>"><?php _e('Continue Shopping','added-to-cart-popup-woocommerce'); ?></a>
	</div>


<?php endif; ?>
