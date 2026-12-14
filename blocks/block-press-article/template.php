<?php
/**
 * Block Name: BLOCK-press-article
 *
 * This is the template that displays the press article block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
    $DATA_GALLERY = "";
    $COL_L_CLS = "article-grid--col ";

    $IS_EXTERNAL_LINK = get_field('is_external_link');
    $HAS_LOGO = get_field('has_logo');
    $COL_L_IMG = get_field('left_col_img_id');
    $COL_R_IMG = get_field('right_col_img_id');

    // Create class attribute allowing for custom "className" values.
    $CLS_W = 'article-grid--item';

    if($HAS_LOGO) :
        $COL_L_CLS .= 'article-grid--col_logo';
    else :
        $COL_L_CLS .= 'article-grid--col_img';
    endif;

    if(!$IS_EXTERNAL_LINK) :
        $DATA_GALLERY = get_field('gallery_img_url');
        // $CLS_W .= ' lightbox';
    endif;

    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;
?>


<div class="<?php echo esc_attr( $classes ); ?>" >
    <!-- LEFT COLUMN -->
    <div class="<?php echo $COL_L_CLS; ?>">
    <?php 
        if($HAS_LOGO) :
            echo wp_get_attachment_image( $COL_L_IMG, 'large', false, array( "class" => "lazyload", "loading" => "lazy", "decoding" => "async") );
    ?>
    <?php 
        else :
    ?>
        <?php
            $img_L_src = wp_get_attachment_image_url( $COL_L_IMG, 'medium' );
            $img_L_srcset = wp_get_attachment_image_srcset( $COL_L_IMG, 'full' );
        ?>
        <img decoding="async" loading="lazy" class="lazyload" data-srcset="<?php echo esc_attr( $img_L_srcset ); ?>" data-src="<?php echo esc_url( $img_L_src ); ?>" data-sizes="auto" title="" alt="" >
    <?php 
        endif;
    ?>
    </div>

    <!-- RIGHT COLUMN -->
    <div class="article-grid--col article-grid--col_img">
        <?php
            $img_R_src = wp_get_attachment_image_url( $COL_R_IMG, 'medium' );
            $img_R_srcset = wp_get_attachment_image_srcset( $COL_R_IMG, 'full' );
        ?>
    <?php 
        if($IS_EXTERNAL_LINK) :
    ?>
        <img decoding="async" loading="lazy" class="lazyload" data-srcset="<?php echo esc_attr( $img_R_srcset ); ?>" data-src="<?php echo esc_url( $img_R_src ); ?>" data-sizes="auto" title="" alt="" >
    <?php 
        else :
    ?>
        <img decoding="async" loading="lazy" class="lazyload lightbox" data-srcset="<?php echo esc_attr( $img_R_srcset ); ?>" data-src="<?php echo esc_url( $img_R_src ); ?>" data-sizes="auto" title="" alt="" data-gallery="<?php echo $DATA_GALLERY; ?>">
    <?php 
        endif;
    ?>
    </div>
    <?php 
        if($IS_EXTERNAL_LINK) :
    ?>
            <a href="<?php echo get_field('external_link_url');?>" class="article-grid--link" target="_blank"></a>
    <?php 
        endif;
    ?>
</div>