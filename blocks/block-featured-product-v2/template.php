<?php
/**
 * Block Name: template
 *
 * This is the template that displays the featured news block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
    $HAS_LINK = get_field('has_link');
    $LOOP_VIDEO = get_field('video_loop');
    $DATA_THEME = get_field('data_theme_switch');
    $FEAT_PRODUCT_ID = get_field('feat_prod_id');
    $FEAT_PRODUCT_INSTANCE = wc_get_product($FEAT_PRODUCT_ID);
    $FEAT_PRODUCT_TITLE = get_the_title($FEAT_PRODUCT_ID);
    $FEAT_PRODUCT_LINK = $FEAT_PRODUCT_INSTANCE->get_permalink();

    $IS_CLIPPATH = get_field('is_clippath');

    $CLS_W = 'section section-content scroll-trigger full-width featured-product--v2';

    $RAND_INDEX = 0;

    if($IS_CLIPPATH) :
        $CLS_W .= ' ';
        $CLS_W .= 'scroll-trigger--clip_path';
    endif;

    $video_count = 0;

    $VIDEOS = get_field('gom_video');
    if (is_array($VIDEOS)) :
      $video_count = count($VIDEOS);
    endif;

    if($video_count > 1) :
        $CLS_W .= ' ';
        $CLS_W .= 'random-shuffle';
        $RAND_INDEX = rand(0, count($VIDEOS) - 1);
    endif;

 
    foreach( $VIDEOS as $key=>$video ) :
        if($key === $RAND_INDEX) :
            $VIDEOSRC = $video['videoname'];
            $VIDEOSRC_PORTRAIT = $video['videoname_portrait'];
            $image_ID = $video['videoposter_id'];
        endif;
    endforeach;

    $VIDEOPOSTER = wp_get_attachment_image_url( $image_ID, 'full' );


    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;

    // Support custom id values.
    $block_id = '';
    if ( ! empty( $block['anchor'] ) ) :
        $block_id = esc_attr( $block['anchor'] );
    endif;

    if( $VIDEOS ) :
    
?>
<div
    data-anim="video"
    data-theme="<?php echo $DATA_THEME; ?>"
    <?php
    echo wp_kses_data(
        get_block_wrapper_attributes(
            array(
                'id'    => $block_id,
                'class' => esc_attr( $classes ),
            )
        )
    );
    ?>
>
        <?php
            $VIDEO_MARKUP = '';
            if($LOOP_VIDEO) :
                $VIDEO_MARKUP .= '<video lazyload playsinline autoplay muted loop poster="';
            else :
                $VIDEO_MARKUP .= '<video lazyload playsinline autoplay muted poster="';
            endif;
            $VIDEO_MARKUP .= esc_html($VIDEOPOSTER);
            $VIDEO_MARKUP .= '" id="';
            $VIDEO_MARKUP .= $block_id;
            $VIDEO_MARKUP .= '" class="playing web-video lazyload autoplay-anim inline-video" ';
            if($VIDEOSRC_PORTRAIT) :
                $VIDEO_MARKUP .= ' data-videosrc_portrait="';
                $VIDEO_MARKUP .= str_replace('.mp4', '', $VIDEOSRC_PORTRAIT['url']);
                $VIDEO_MARKUP .= '" ';
            endif;
            $VIDEO_MARKUP .= ' data-videosrc="';
            $VIDEO_MARKUP .= str_replace('.mp4', '', $VIDEOSRC['url']);
            $VIDEO_MARKUP .= '"> </video>';

            echo $VIDEO_MARKUP;
        ?>

        <!-- .featured-product--ovrlay_content -->
        <div class="featured-product--ovrlay_content narrow">
            
            <InnerBlocks/>

            <div class="featured-product--ovrlay_btn-container">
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
        </div>
    </div>

<?php
    endif;
?>