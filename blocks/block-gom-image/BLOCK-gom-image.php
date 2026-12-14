<?php
/**
 * Block Name: BLOCK-gom-image
 *
 * This is the template that displays the featured news block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
    

    $IS_CLIPPATH = get_field('is_clippath');

    $CLS_W = 'scroll-trigger';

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
    
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;

    if( $IMGS ) :
    
    // Create class attribute allowing for custom "className" values.
?>

<div class="<?php echo esc_attr( $classes ); ?>" >

        <?php 
            foreach( $IMGS as $img ) :
                $image_ID = $img['gom_img_item'];
                $img_src = wp_get_attachment_image_url( $image_ID, 'medium' );
                $img_srcset = wp_get_attachment_image_srcset( $image_ID, 'full' );
        ?>
                <img class="section-content--img lazyload" data-srcset="<?php echo esc_attr( $img_srcset ); ?>" data-src="<?php echo esc_url( $img_src ); ?>" data-sizes="auto" alt="">
        <?php 
            endforeach;
        ?>
    </div>

<?php
    endif;
?>