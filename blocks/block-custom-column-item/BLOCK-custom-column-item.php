<?php
/**
 * Block Name: BLOCK-custom-column-item
 * Project Info Block Template.
 * 
 * @param   array $block The block settings and attributes.
 */

    // Create class attribute allowing for custom "className" values.
    $CLS_W = 'section-columns-grid--item';
    
    $COLUMN_COUNT = get_field('column_count');
    $IS_PADD_LEFT = get_field('column_padd_left');
    $IS_PADD_RIGHT = get_field('column_padd_right');

    if($COLUMN_COUNT) :
        $CLS_W .= ' ';
        $CLS_W .= 'colspan-' . strval($COLUMN_COUNT);
    endif;

    if($IS_PADD_LEFT) :
        $CLS_W .= ' ';
        $CLS_W .= 'padded_left';
    endif;

    if($IS_PADD_RIGHT) :
        $CLS_W .= ' ';
        $CLS_W .= 'padded_right';
    endif;

   
    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;

?>
    
<div class="<?php echo esc_attr($classes); ?>" >    
        <InnerBlocks/>
</div>


<?php 
// column 
// - padded from left ? - number
// - padded from right ? - number (maw for landscape layouts)
 ?>