<?php
/**
 * Block Name: template
 *
 * This is the template that displays the featured news block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
/*

has portrait variant
    nice to have - necháme na později
    má portrait variantu?
    pokud jo, ukaž další set  - video src

*/    

    $IS_CLIPPATH = get_field('is_clippath');

    $CLS_W = 'section section-content scroll-trigger full-width inline-video--container';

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
            $image_ID = $video['videoposter_id'];
        endif;
    endforeach;

    $VIDEOPOSTER = wp_get_attachment_image_url( $image_ID, 'full' );


    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;

    if( $VIDEOS ) :
    
?>
<!-- 
<div class="section section-full-width section--hero fixed toned">
    <video lazyload playsinline autoplay muted loop poster="<?php echo esc_attr( $VIDEOPOSTER_SRC ); ?>" id="bgvidID" class="playing web-video lazyload autoplay-anim inline-video" data-videosrc_portrait="MYLIFT-loop_SQ25sec" data-videosrc="video/MYLIFT-loop_HD25sec"> </video>
</div> 
-->

<div class="<?php echo esc_attr( $classes ); ?>" >
        <?php 

            $VIDEO_MARKUP = '';
            $VIDEO_MARKUP .= '<video lazyload playsinline autoplay muted loop poster="';
            $VIDEO_MARKUP .= esc_html($VIDEOPOSTER);
            $VIDEO_MARKUP .= '" id="bgvidID" class="playing web-video lazyload autoplay-anim inline-video" ';
            // $VIDEO_MARKUP .= 'data-videosrc_portrait="'
            // $VIDEO_MARKUP .= 
            // $VIDEO_MARKUP .= '"';
            $VIDEO_MARKUP .= ' data-videosrc="';
            $VIDEO_MARKUP .= str_replace('.mp4', '', $VIDEOSRC['url']);
            $VIDEO_MARKUP .= '"> </video>';
        
            echo $VIDEO_MARKUP;
        ?>
    </div>

<?php
    endif;
?>