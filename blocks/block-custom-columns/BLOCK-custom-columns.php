<?php
/**
 * Block Name: BLOCK-custom-columns-container
 * Project Info Block Template.
 * 
 * @param   array $block The block settings and attributes.
 */

    // Create class attribute allowing for custom "className" values.
    $CLS_W = 'section section-columns-grid scroll-trigger scroll-trigger--caption_container';
    
    
    $SECTION_W = get_field('section_width');

    if($SECTION_W) :
        $CLS_W .= ' ';
        $CLS_W .= $SECTION_W;
    endif;

    
    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;

?>
    
<div class="<?php echo esc_attr($classes); ?>">
        <InnerBlocks/>
</div>
   <!-- 
   narrow : Užší
   full-width : Plná šíře
   section-columns-grid 
   -->