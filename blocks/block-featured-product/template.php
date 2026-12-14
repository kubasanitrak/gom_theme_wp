<?php
/**
 * Block Name: BLOCK-featured-product
 *
 * This is the template that displays the featured product block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
    $CLS_W = 'section section-featured full-width';

    /*
- custom headline = optional - if not, perfume headline applied
- custom text = optional - if not, perfume content applied
- choose product - from existing products (ID) wc_get_product($FEAT_PRODUCT_ID)…
- variant(?) - nice to have
- content and markup copied from cpt detail page
- button "View perfume" => link to product detail page => add to basket
    */
    
    // $IMG_ID = get_field('custom_img_id');
    $HAS_LINK = get_field('has_link');
    $SHOW_SPECCS = get_field('show_speccs');
    $SHOW_META = get_field('show_meta');
    $SHOW_TONES = get_field('show_tones');
    $SHOW_INGREDIENTS = get_field('show_ingedients');
    $CUSTOM_CAPTION = get_field('custom_prod_caption');
    $FEAT_PRODUCT_ID = get_field('feat_prod_id');
    $FEAT_PRODUCT_INSTANCE = wc_get_product($FEAT_PRODUCT_ID);
    $FEAT_PRODUCT_TITLE = get_the_title($FEAT_PRODUCT_ID);
    $FEAT_PRODUCT_LINK = $FEAT_PRODUCT_INSTANCE->get_permalink();
    $FEAT_PRODUCT_FULL_DESCRIPTION = $FEAT_PRODUCT_INSTANCE->get_description();

    $CLS_W .= ' ';
    $CLS_W .= 'pos-rel';
    if($HAS_LINK) :
    endif;

    $IS_CLIPPATH = get_field('is_clippath');
    if($IS_CLIPPATH) :
        $CLS_W .= ' ';
        $CLS_W .= 'scroll-trigger--clip_path';
    endif;

    $DATA_THEME = get_field('color_theme') ? strval(get_field('color_theme')) : 'default';

    
    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;
?>

<div class="<?php echo esc_attr( $classes ); ?>" data-theme="<?php echo $DATA_THEME; ?>" >
    

<!-- PERFUME CONTENT -->
        <div class="section section-content section-content--title narrow">
            <h2 class="taC caps"><?php echo $FEAT_PRODUCT_TITLE; ?></h2>
        </div>
        <div class="section section-content scroll-trigger scroll-trigger--caption_container narrow">
            <?php 
                if($SHOW_META) :
            ?>
            <div class="perfume-tags perfume-tags--cols">
                <div class="perfume-caption--col">
                    <h2 class="taL maw-19">
                        <!-- <div class="product_meta"> -->
                        <?php 
                            #wc_get_template( 'single-product/meta.php' );
                            do_action( 'woocommerce_product_meta_start' );
                            echo wc_get_product_tag_list( $FEAT_PRODUCT_ID, _n( '', ' ', count( $FEAT_PRODUCT_INSTANCE->get_tag_ids() ), 'woocommerce' ) );
                            do_action( 'woocommerce_product_meta_end' );
                        ?>
                        <!-- </div> -->
                    </h2>
                </div>
            </div>
            <?php 
                endif;
            ?>
            <div class="perfume-caption perfume-caption--cols">
       
                <div class="perfume-caption--col plain">
                    <?php 
                        if(!get_field('has_custom_prod_caption')) :
                    ?>
                    <p class="plain taL maw-32"><?php echo $FEAT_PRODUCT_FULL_DESCRIPTION; ?></p>
                    <?php
                        else :
                    ?>
                    <p class="plain taL maw-32"><?php echo $CUSTOM_CAPTION; ?></p>
                    <?php
                        endif;
                    ?>
                    <?php 
                        if($SHOW_SPECCS) :
                            $SPECCS = get_field('perfume_speccs', $FEAT_PRODUCT_ID);
                            if( $SPECCS ) :
                    ?>
                            <p class="plain taL maw-32">
                                <?php echo $SPECCS['perfume_speccs_line1']; ?>
                            </p>

                            <p class="plain taL maw-32 mar-T-0">
                                <?php echo $SPECCS['perfume_speccs_line2']; ?>
                            </p>
                    <?php
                            endif;
                        endif;
                    ?>
                    <?php
                        if($HAS_LINK) :
                    ?>
                        <div class="wp-block-button is-style-outline is-style-outline--1 mar-T-4">
                            <a href="<?php echo esc_url($FEAT_PRODUCT_LINK); ?>" class="wp-block-button__link wp-element-button btn outline button caps"><?php echo __('Zobrazit parfém', 'gom_theme_wp'); ?></a>
                        </div>
                    <?php
                        endif;
                    ?>
                </div>
<!-- END TONES ACCORDEON ON MOBILE -->
<!-- INGREDIENTS ACCORDEON ON MOBILE -->
                <div class="perfume-caption--col perfume-caption--col_ingredients plain">
                    <?php
                        if($SHOW_INGREDIENTS) :
                    ?>
                        <?php 
                            $INGREDIENTS = get_field('perfume_ingredients', $FEAT_PRODUCT_ID);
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
                        endif;
                    ?>
                    <!-- TONES ACCORDEON ON MOBILE -->
                    <?php 
                    if($SHOW_TONES) :
                        $TONES = get_field('perfume_main_tones', $FEAT_PRODUCT_ID);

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
                    endif;
                    ?>
                </div>
<!-- END INGREDIENTS ACCORDEON ON MOBILE -->
            </div>
        </div>
<!-- END PERFUME CONTENT -->
<!-- IMG COLUMNS -->
        <div class="section section-content section-img-columns scroll-trigger scroll-trigger--img_container">
        <?php

            $CLS_COL_L = 'section-img-columns_col w_6';
            $img_L_count = 0;

            $IMGS = get_field('col_left_img', $FEAT_PRODUCT_ID);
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
                    foreach( $IMGS as $img ) :
                        $image_ID = $img['col_left_img_item'];
                        $img_src = wp_get_attachment_image_url( $image_ID, 'medium' );
                        $img_srcset = wp_get_attachment_image_srcset( $image_ID, 'full' );
                ?>
                        <img class="proj-list--item_img lazyload" data-srcset="<?php echo esc_attr( $img_srcset ); ?>" data-src="<?php echo esc_url( $img_src ); ?>" data-sizes="auto" alt="">
                <?php 
                    endforeach;
                ?>
            </div>

        <?php
            endif;
        ?>
        <?php

            $CLS_COL_R = 'section-img-columns_col w_7';
            $img_R_count = 0;

            $IMGS = get_field('col_right_img', $FEAT_PRODUCT_ID);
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
                    foreach( $IMGS as $img ) :
                        $image_ID = $img['col_right_img_item'];
                        $img_src = wp_get_attachment_image_url( $image_ID, 'medium' );
                        $img_srcset = wp_get_attachment_image_srcset( $image_ID, 'full' );
                ?>
                        <img id="main-variant-image" class="proj-list--item_img lazyload" data-srcset="<?php echo esc_attr( $img_srcset ); ?>" data-src="<?php echo esc_url( $img_src ); ?>" data-sizes="auto" alt="">
                <?php 
                    endforeach;
                ?>
            </div>

        <?php
            endif;
        ?>
        </div>
        <!-- END IMG COLUMNS -->
   
</div>