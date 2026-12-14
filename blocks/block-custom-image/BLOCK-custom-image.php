<?php
/**
 * Block Name: BLOCK-custom-image
 *
 * This is the template that displays the featured news block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
    $CLS_W = 'section section-content scroll-trigger full-width';
    
    $IMG_ID = get_field('custom_img_id');
    $IS_LINK = get_field('is_link');
    if($IS_LINK) :
        $LINK_2_ID = get_field('img_link_to');
        $LINK_2_INSTANCE = wc_get_product($LINK_2_ID);
        $LINK_2_LINK = $LINK_2_INSTANCE->get_permalink();
        $CLS_W .= ' ';
        $CLS_W .= 'pos-rel';
    endif;

    $IS_CLIPPATH = get_field('is_clippath');


    if($IS_CLIPPATH) :
        $CLS_W .= ' ';
        $CLS_W .= 'scroll-trigger--clip_path';
    endif;

    
    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;
?>

<div class="<?php echo esc_attr( $classes ); ?>" style="--ratio-land:378/243; --ratio-port: 127/107;">
    <?php
        $img_src = wp_get_attachment_image_url( $IMG_ID, 'medium' );
        $img_srcset = wp_get_attachment_image_srcset( $IMG_ID, 'full' );
    ?>
    <img class="proj-list--item_img lazyload" data-srcset="<?php echo esc_attr( $img_srcset ); ?>" data-src="<?php echo esc_url( $img_src ); ?>" data-sizes="auto" alt="">
    <?php
    if($IS_LINK) :
    ?>
    <a href="<?php echo esc_url($LINK_2_LINK); ?>" class="abs-link"></a>
    <?php
    endif;
    ?>
</div>
