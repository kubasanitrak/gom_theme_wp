<?php

//Exit if accessed directly
if(!defined('ABSPATH')){
	return; 	
}

$glSettings = xoo_cp_helper()->get_general_option();
$sySettings = xoo_cp_helper()->get_style_option();

?>

<div class="xoo-cp-opac"></div>
<div class="xoo-cp-modal">
	
	<div class="xoo-cp-container">

		<span class="xoo-cp-close xoo-cp-icon-cross gom-cart-custom-close"></span>

		<div class="xoo-cp-content-cont">

			<div class="xoo-cp-outer">
				<div class="xoo-cp-cont-opac"></div>
				<span class="xoo-cp-preloader xoo-cp-icon-spinner"></span>
			</div>


			<?php if( $glSettings['m-fullcart'] === 'yes' ): ?>
				<!-- <div class="xoo-cp-hdtxt"><?php #echo esc_html($glSettings['txt-ct']); ?></div> -->
				<div class="xoo-cp-hdtxt"><?php echo esc_attr__( 'Cart', 'woocommerce' ); ?></div>
			<?php endif; ?>

			<div class="xoo-cp-atcn"></div>

			<div class="xoo-cp-container-scroll ">

				<?php do_action('xoo_cp_before_cart_content'); ?>

				<div class="xoo-cp-content"></div>

				<?php do_action('xoo_cp_after_cart_content'); ?>

				<div class="xoo-cp-rp-container"></div>

			</div>
		</div>
	</div>
</div>


<?php if( $sySettings['bk-en'] === 'yes' ): ?>
	<div class ="xoo-cp-basket gom-cart-custom-basket">
		<span class="xcp-bk-count gom-cart-custom-count"><?php echo WC()->cart->get_cart_contents_count();  ?></span>
		<span class="xcp-bk-icon gom-cart-custom-icon"></span>
	</div>
<?php endif; ?>


<div class="xoo-cp-notice-box" style="display: none;">
	<div>
	  <span class="xoo-cp-notice"></span>
	</div>
</div>
