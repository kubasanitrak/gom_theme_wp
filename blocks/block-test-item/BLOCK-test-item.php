<?php
/**
 * Block Name: BLOCK-test-item
 * Project Info Block Template.
 * 
 * @param   array $block The block settings and attributes.
 */

    // Create class attribute allowing for custom "className" values.
    $CLS_W = 'testing';
    
    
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