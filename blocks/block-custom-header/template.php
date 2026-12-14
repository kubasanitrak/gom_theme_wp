<?php
/**
 * Block Name: BLOCK-custom-header
 *
 * This is the template that displays the featured news block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
    

    $IS_CLIPPATH = get_field('is_clippath');

    $CLS_W = 'section section-content scroll-trigger full-width full-bgr';

    if($IS_CLIPPATH) :
        $CLS_W .= ' ';
        $CLS_W .= 'scroll-trigger--clip_path';
    endif;

    $img_L_count = 0;


    $IMGS = get_field('gom_img');
    if (is_array($IMGS)) :
      $img_L_count = count($IMGS);
    endif;

    if($img_L_count > 1) :
        $CLS_W .= ' ';
        $CLS_W .= 'slideshow--2-for-6';
    endif;

    $DATA_THEME = get_field('color_theme') ? strval(get_field('color_theme')) : 'default';
    
    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;
    
?>

<div class="<?php echo esc_attr( $classes ); ?>" data-theme="<?php echo $DATA_THEME; ?>" >

    <div class="full-bgr--container">

    <?php
        if( $IMGS ) :

            foreach( $IMGS as $img ) :
                $image_ID = $img['gom_img_item'];
                $img_src = wp_get_attachment_image_url( $image_ID, 'medium' );
                $img_srcset = wp_get_attachment_image_srcset( $image_ID, 'full' );
    ?>
            <img class="full-bgr--img lazyload" data-srcset="<?php echo esc_attr( $img_srcset ); ?>" data-src="<?php echo esc_url( $img_src ); ?>" data-sizes="auto" alt="">
    <?php 
                endforeach;
        endif;
    ?>
        <div class="full-bgr--content">
            <InnerBlocks/>
        </div>
    </div>
</div>



<?php
/*
[data-theme="chu"],
[data-theme="rlung"],
[data-theme="nyi_ma"],
[data-theme="rgyal_po"],
[data-theme="rgyal_mo"],
[data-theme="logo-light"],
[data-theme="logo-dark"],
[data-theme="default"],
[data-theme="light_grey"],
[data-theme="white"],
[data-theme="dark"],

chu : Chu
rlung : Rlung
nyi_ma : Nyi ma
rgyal_po : Rgyal po
rgyal_mo : Rgyal mo
logo-light : Logo light
logo-dark : Logo dark
light_grey : Light grey
white : White
dark : Dark
*/
?>
