<?php
/**
 * Block Name: BLOCK-section-item
 * Project Info Block Template.
 * 
 * @param   array $block The block settings and attributes.
 */

    // Create class attribute allowing for custom "className" values.
    $CLS_W = 'section section-content scroll-trigger scroll-trigger--caption_container section-salespoint narrow';
    
    $SALES_NAME = get_field('salespoint_name');
    
    $SALES_IMGOBJ = get_field('salespoint_img');
    
    if($SALES_IMGOBJ) :
        $imgID = $SALES_IMGOBJ['ID'];

        // Thumbnail size attributes.
        $size = 'large';
        $thumb = $SALES_IMGOBJ['sizes'][ $size ];
        $img_W = $SALES_IMGOBJ['sizes'][ $size . '-width' ];
        $img_H = $SALES_IMGOBJ['sizes'][ $size . '-height' ];
        
        $ORIENTATION_CLS = " is_landscape";

        $RATIO = $img_W / $img_H;
        if($RATIO < 1) :
            $ORIENTATION_CLS = " is_portrait";
        endif;

    endif;

    // $SALES_MAP = get_field('salespoint_maplink');

    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;

?>

<div class="<?php echo esc_attr( $classes ); ?>">
    <div class="salespoint-row">
        <h2 class="salespoint-headline caps"><?php echo $SALES_NAME; ?></h2>
    </div>
    <div class="salespoint-row salespoint-row--cols">
        <div class="salespoint-column salespoint-column_L">
            <InnerBlocks/>
            <?php
            // if(!empty($SALES_MAP)) : 
                // echo $SALES_MAP;  
            // endif;
            ?>
        </div>
        <?php if( !empty($SALES_IMGOBJ) ) : ?>
            <div class="salespoint-column salespoint-column_R <?php echo $ORIENTATION_CLS; ?>">
                <?php
                    $img_src = wp_get_attachment_image_url( $imgID, 'medium' );
                    $img_srcset = wp_get_attachment_image_srcset( $imgID, 'full' );
                ?>
                <img class="salespoint_img lazyload " data-srcset="<?php echo esc_attr( $img_srcset ); ?>" data-src="<?php echo esc_url( $img_src ); ?>" data-sizes="auto" alt="">
            </div>
        <?php endif; ?>
    </div>
</div>