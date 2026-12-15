<?php
/**
 * The Template for displaying all single products
 *
 * GOM EDITED
 * 
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     1.6.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

get_header( 'shop' ); ?>

	<?php
		/**
		 * woocommerce_before_main_content hook.
		 *
		 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
		 * @hooked woocommerce_breadcrumb - 20
		 */
		#do_action( 'woocommerce_before_main_content' );
	?>

		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>

			<?php 
				$PRODUCT_ID =  get_the_ID();
				$PRODUCT_NAME = get_the_title();
			?>

<?php

	$CLS = 'section section-content section-header-img full-width';
			$count = 0;

	$IMGS = get_field('header_img');
	if (is_array($IMGS)) :
	  $count = count($IMGS);
	endif;

	if($count > 1) :
		$CLS .= ' ';
		$CLS .= 'slideshow--2-for-6';
	endif;

	// $rows = get_field('header_img');

	if( $IMGS ) :

	?>
	<div class="<?php echo $CLS; ?>" id="header_img_ID" style="--ratio-land:378/243; --ratio-port: 40/55;">

	    <?php 
			$NOSCRIPT_IMGS = '';
			foreach( $IMGS as $row ) :
				$image_ID = $row['header_img_item'];
				$img_src = wp_get_attachment_image_url( $image_ID, 'medium' );
				$img_srcset = wp_get_attachment_image_srcset( $image_ID, 'full' );
		?>
				<?php $img_alt = gom_img_alt( $image_ID, $PRODUCT_NAME ); ?>
				<img class="proj-list--item_img lazyload" data-srcset="<?php echo esc_attr( $img_srcset ); ?>" data-src="<?php echo esc_url( $img_src ); ?>" data-sizes="auto" alt="<?php echo esc_attr( $img_alt ); ?>">
				<?php $NOSCRIPT_IMGS .= gom_img_noscript( $image_ID, $img_alt ); ?>
		<?php 
		    endforeach;
		?>
		<?php echo $NOSCRIPT_IMGS; // after all <img>: keeps img:nth-child() slideshow intact ?>
	</div>

<?php
	endif;
?>


		<div class="section section-content section-content--title narrow">
			<?php wc_get_template( 'single-product/title.php' ); ?>
		</div>
		<div class="section section-content scroll-trigger scroll-trigger--caption_container narrow">
			<div class="perfume-tags perfume-tags--cols">
				<div class="perfume-caption--col">
					<h2 class="taL maw-19"><?php wc_get_template( 'single-product/meta.php' ); ?></h2>
				</div>
			</div>
			<div class="perfume-caption perfume-caption--cols">
		<?php
		    $PRODUCT_INSTANCE = wc_get_product($PRODUCT_ID);
		    $PRODUCT_FULL_DESCRIPTION = $PRODUCT_INSTANCE->get_description();
		?>
	    <div class="perfume-caption--col plain">
		    <p class="plain taL maw-32"><?php echo $PRODUCT_FULL_DESCRIPTION; ?></p>
		    <?php 
			    $SPECCS = get_field('perfume_speccs');
				if( $SPECCS ) :
	    	?>
		    	<p class="plain taL maw-32">
		    		<?php echo $SPECCS['perfume_speccs_line1']; ?>
		    	</p>

		    	<!-- LIST OF SAMPLES IF IS TESTER = DISCOVERY SET -->
<?php 
	$CONTAINS_OF = get_field('perfumes_contained'); 
	if($CONTAINS_OF) :
?>
		    	<div class="mar-T-1 mar-B-1">

		<?php 
			$MARKUP = '';
			foreach( $CONTAINS_OF as $PERFUME_ITEM ) :

				// $PERF_LABEL = $PERFUME_ITEM['perfume_label'];
				$PERF_ID = $PERFUME_ITEM['perfume_product'];
				$PERF_INSTANCE = wc_get_product($PERF_ID);
				$PERF_TITLE = $PERF_INSTANCE->get_title();
				// $PERF_LINK = $PERF_INSTANCE->get_permalink();

		?>
					<p class="plain taL maw-32 mar-T-0"><?php echo esc_attr($PERF_TITLE); ?></p>
					
		<?php 
		    endforeach;
		?>
			</div>
<?php
	endif;
?>
		    	<!-- END LIST -->



		    	<p class="plain taL maw-32 mar-T-0">
		    		<?php echo $SPECCS['perfume_speccs_line2']; ?>
		    	</p>
	    	<?php
			    endif;
		    ?>

			<?php 
			$TONES = get_field('perfume_main_tones');

			if( $TONES && !empty($TONES['perfume_main_tones_label_main']) ) :
			?>
			<div class="accordeon">
			    <p class="plain taL maw-32 caps accordeon-title"><?php echo $TONES['perfume_main_tones_label_main']; ?></p>

				<input type="checkbox" id="accordTonesBtnID" class="desktop-hide accord-checkbox">
				<label for="accordTonesBtnID" class="accordeon-label desktop-hide">
					<span class="btn-view-switch">&nbps;</span>
				</label>

				<div class="accordeon-content">
				
					<div class="perfume-caption--col---inner_cols">
						<div class="perfume-caption--col---inner_col perfume-caption--col---inner_col_L">
							<p class="plain caps"><?php echo $TONES['perfume_main_tones_label1']; ?></p>
						</div>
						<div class="perfume-caption--col---inner_col perfume-caption--col---inner_col_R">
							<p class="plain"><?php echo $TONES['perfume_main_tones_content1']; ?></p>
						</div>
					</div>
					
					<div class="perfume-caption--col---inner_cols">
						<div class="perfume-caption--col---inner_col perfume-caption--col---inner_col_L">
							<p class="plain caps"><?php echo $TONES['perfume_main_tones_label2']; ?></p>
						</div>
						<div class="perfume-caption--col---inner_col perfume-caption--col---inner_col_R">
							<p class="plain"><?php echo $TONES['perfume_main_tones_content2']; ?></p>
						</div>
					</div>
					
					<div class="perfume-caption--col---inner_cols">
						<div class="perfume-caption--col---inner_col perfume-caption--col---inner_col_L">
							<p class="plain caps"><?php echo $TONES['perfume_main_tones_label3']; ?></p>
						</div>
						<div class="perfume-caption--col---inner_col perfume-caption--col---inner_col_R">
							<p class="plain"><?php echo $TONES['perfume_main_tones_content3']; ?></p>
						</div>
					</div>


				</div>
			</div>
			
			<?php
			endif;
			?>
		</div>
		<div class="perfume-caption--col perfume-caption--col_ingredients plain">
			<?php 
				$INGREDIENTS = get_field('perfume_ingredients');
				if(!empty($INGREDIENTS)) :

					if( $INGREDIENTS['perfume_ingredients_label'] && $INGREDIENTS['perfume_ingredients_content'] ) :
			?>
			<div class="accordeon">
				<p class="plain caps taL accordeon-title"><?php echo $INGREDIENTS['perfume_ingredients_label']; ?></p>

				<input type="checkbox" id="accordContentBtnID" class="desktop-hide accord-checkbox">
				<label for="accordContentBtnID" class="accordeon-label desktop-hide">
					<span class="btn-view-switch">&nbps;</span>
				</label>
				<div class="accordeon-content">
					<p class="plain taL maw-32"><?php echo $INGREDIENTS['perfume_ingredients_content']; ?></p>
				</div>
			</div>
			<?php 
					endif;
				endif;
			?>
			
			<?php 
				if ( $product && !$product->is_type( 'variable' ) ) :
			?>
					<h3 class="<?php echo esc_attr( apply_filters( 'woocommerce_product_price_class', 'price' ) ); ?>"><?php echo $product->get_price_html(); ?></h3>
			<?php 
					wc_get_template( 'single-product/add-to-cart/simple.php' );
				endif;
			?>
			<?php 
			// Check if it's a variable product (optional, but good practice)
				if ( $product && $product->is_type( 'variable' ) ) :
				    // This hook outputs the full variations form + Add to Cart for variable products
				    do_action( 'woocommerce_variable_add_to_cart' );
				endif;
			?>
		</div>
	</div>
</div>


<div class="section section-content section-img-columns scroll-trigger scroll-trigger--img_container">
<?php

	$CLS_COL_L = 'section-img-columns_col w_6';
	$img_L_count = 0;

	$IMGS = get_field('col_left_img');
	if (is_array($IMGS)) :
	  $img_L_count = count($IMGS);
	endif;

	if($img_L_count > 1) :
		$CLS_COL_L .= ' ';
		$CLS_COL_L .= 'slideshow--2-for-6';
	endif;

	if( $IMGS ) :

	?>
	<div class="<?php echo $CLS_COL_L; ?>" id="" style="--ratio-land:653/1014; --ratio-port: 381/572;">

	    <?php 
			$NOSCRIPT_IMGS = '';
			foreach( $IMGS as $img ) :
				$image_ID = $img['col_left_img_item'];
				$img_src = wp_get_attachment_image_url( $image_ID, 'medium' );
				$img_srcset = wp_get_attachment_image_srcset( $image_ID, 'full' );
				$img_alt = gom_img_alt( $image_ID, $PRODUCT_NAME );
		?>
				<img class="proj-list--item_img lazyload" data-srcset="<?php echo esc_attr( $img_srcset ); ?>" data-src="<?php echo esc_url( $img_src ); ?>" data-sizes="auto" alt="<?php echo esc_attr( $img_alt ); ?>">
				<?php $NOSCRIPT_IMGS .= gom_img_noscript( $image_ID, $img_alt ); ?>
		<?php 
		    endforeach;
		?>
		<?php echo $NOSCRIPT_IMGS; // after all <img>: keeps img:nth-child() slideshow intact ?>
	</div>

<?php
	endif;
?>
<?php

	$CLS_COL_R = 'section-img-columns_col w_7';
	$img_R_count = 0;

	$IMGS = get_field('col_right_img');
	if (is_array($IMGS)) :
	  $img_L_count = count($IMGS);
	endif;

	if($img_L_count > 1) :
		$CLS_COL_R .= ' ';
		$CLS_COL_R .= 'slideshow--2-for-6';
	endif;

	if( $IMGS ) :

	?>
	<div class="<?php echo $CLS_COL_R; ?>" id="variant_imgID" style="--ratio-land:653/1014; --ratio-port: 381/572;">

	    <?php 
			$NOSCRIPT_IMGS = '';
			foreach( $IMGS as $img ) :
				$image_ID = $img['col_right_img_item'];
				$img_src = wp_get_attachment_image_url( $image_ID, 'medium' );
				$img_srcset = wp_get_attachment_image_srcset( $image_ID, 'full' );
				$img_alt = gom_img_alt( $image_ID, $PRODUCT_NAME );
		?>
				<img id="main-variant-image" class="proj-list--item_img lazyload" data-srcset="<?php echo esc_attr( $img_srcset ); ?>" data-src="<?php echo esc_url( $img_src ); ?>" data-sizes="auto" alt="<?php echo esc_attr( $img_alt ); ?>">
				<?php $NOSCRIPT_IMGS .= gom_img_noscript( $image_ID, $img_alt ); ?>
		<?php 
		    endforeach;
		?>
		<?php echo $NOSCRIPT_IMGS; // after all <img>: keeps img:nth-child() slideshow intact ?>
	</div>

<?php
	endif;
?>

<?php
if ( $product && $product->is_type( 'variable' ) ) : ?>

<script>
	jQuery( function( $ ) {
		var variationsData = <?php echo wp_json_encode( $product->get_available_variations() ); ?>;
// console.log(variationsData);

	// Map variation ID to its image URL
		var variationImages = {};
		variationsData.forEach(function(variation) {
		    if (variation.image && variation.image.src) {
		        variationImages[variation.variation_id] = {
		            src: variation.image.src,
		            full_src: variation.image.full_src, // optional: larger version
		            alt: variation.image.alt || '<?php echo esc_js( $product->get_name() ); ?>'
		        };
		    }
		});

	// console.log(variationImages);

		const imgElement = document.getElementById('main-variant-image');


		$( 'form.variations_form' ).on( 'show_variation', function( event, variation ) {
			// console.log( 'show_variation' )
			// console.log( variation.variation_id )
			var imgData = variationImages[variation.variation_id];

			updateImg(imgData);
// console.log(imgData.src);
			            
		} );

		function updateImg(param) {
			// console.log(param.src);
			// document.getElementById('main-variant-image').src = param.src;
			imgElement.src = param.src;
			imgElement.srcset = param.src;
			imgElement.dataset.src = param.src;
			imgElement.dataset.srcset = param.src;
            imgElement.alt = param.alt;
		}
	} );
// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function () {
	// Prepare variations data for JS

    // Listen for changes on radio buttons inside .gom-variation-radios
    document.addEventListener('change', function (e) {
        if (e.target.matches('.gom-variation--radios input[type="radio"]')) {
            const radio = e.target;

            // console.log(e.target.id);
            // console.log(variationImages[e.target.id]);

            // Only proceed if this radio is checked
            if (radio.checked) {
                const radioName = radio.name;        // equivalent to .attr('name')
                const radioValue = radio.value;      // equivalent to .attr('value')

                // Find the corresponding <select> with the same name
                const select = document.querySelector(`select[name="${radioName}"]`);

                if (select) {
                    // Set the select value and trigger the change event
                    select.value = radioValue;
                    
                    // Dispatch a native change event so WooCommerce reacts to it
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        }
    });

    // Optional: Sync initial checked radios to selects on page load
    // (in case a radio is pre-checked, e.g. from browser back or default selection)
    document.querySelectorAll('.gom-variation-radios input[type="radio"]:checked').forEach(function (radio) {
        const radioName = radio.name;
        const radioValue = radio.value;
        const select = document.querySelector(`select[name="${radioName}"]`);

        if (select && select.value !== radioValue) {
            select.value = radioValue;
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });

});
</script>
<?php endif ?>
</div>

<!-- COLS OF SAMPLES HEAD/HEART/BASE IF IS TESTER = DISCOVERY SET -->

<?php 
	$CONTAINS_OF = get_field('perfumes_contained'); 
	if($CONTAINS_OF) :
?>
	<div class="section section-speccs scroll-trigger scroll-trigger--caption_container narrow">

	<?php 
			
			foreach( $CONTAINS_OF as $PERFUME_ITEM ) :

				$PERF_ID = $PERFUME_ITEM['perfume_product'];
				$PERF_INSTANCE = wc_get_product($PERF_ID);
				$PERF_LABEL = $PERFUME_ITEM['perfume_label'];
				// $PERF_TITLE = $PERF_INSTANCE->get_title();
				
				$CONTAINED_TONES = get_field('perfume_main_tones', $PERF_ID);

				$CONTAINED_SPECCS = get_field('perfume_speccs', $PERF_ID);

				if( $CONTAINED_TONES ) :
			?>
				<div class="section-speccs--item">
					<p class="plain taL maw-32 mar-B-1"><?php echo esc_attr($PERF_LABEL); ?></p>
					<p class="plain"><span class=""><?php echo $CONTAINED_TONES['perfume_main_tones_label1']; ?>:</span> <?php echo $CONTAINED_TONES['perfume_main_tones_content1']; ?></p>
					<p class="plain"><span class=""><?php echo $CONTAINED_TONES['perfume_main_tones_label2']; ?>:</span> <?php echo $CONTAINED_TONES['perfume_main_tones_content2']; ?></p>
					<p class="plain"><span class=""><?php echo $CONTAINED_TONES['perfume_main_tones_label3']; ?>:</span> <?php echo $CONTAINED_TONES['perfume_main_tones_content3']; ?></p>
					<?php 
						if( $CONTAINED_TONES ) :
					?>
						<p class="plain"><?php echo $CONTAINED_SPECCS['perfume_speccs_line1']; ?></p>
						<p class="plain"><?php echo $CONTAINED_SPECCS['perfume_speccs_line2']; ?></p>
					<?php
						endif;
					?>
				</div>
			<?php
				endif;
			?>


						
					
		<?php 
		    endforeach;
		?>
	</div>
<?php
	endif;
?>
<!-- END COLS -->

<!-- PARFÉMY -->
<div class="section full-width section-content section-content--nav scroll-trigger ">


<?php
	woocommerce_related_products( array(
	    'posts_per_page' => 10,
	    // 'columns'        => 4,
	    // 'orderby'        => 'asc',
	    // 'order'        => 'asc',
	) );
?>
	
</div>

		<?php endwhile; // end of the loop. ?>

	

<?php
get_footer( 'shop' );

/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */
