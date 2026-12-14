<?php
/**
 * Block Name: BLOCK-press-grid
 *
 * This is the template that displays the featured news block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
    $IS_FACULTIES_GRID = get_field('is_doublesize_grid');
    $ALIGN_TYPE = get_field('align_type');
    $GRID_CLS = "press-grid";

    if($IS_FACULTIES_GRID) :
        $GRID_CLS .= " ";
        $GRID_CLS .= "doublesize-grid";
    endif;
    // Create class attribute allowing for custom "className" values.
    $CLS_W = 'inner-content full_width';

    if($ALIGN_TYPE) :
        $GRID_CLS .= ' ';
        $GRID_CLS .= 'align-'; // team, design, lecture
        $GRID_CLS .= $ALIGN_TYPE;
    endif;
    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;
?>


<div class="<?php echo esc_attr( $classes ); ?>">
<div class="<?php echo $GRID_CLS; ?>">

<?php
/* REPEATER RELATED CODE */
if( have_rows('press_row') ):
    while ( have_rows('press_row') ) :
        the_row();
            $IS_LOGO = get_sub_field('is_logo');

            $IS_TEXTLINK = (!$IS_LOGO) ? true : false;

            $LOGO_IMG_OBJ = get_sub_field('logo_img');

            $GRID_ITEM_CLS = "press-grid--item";

            if(!empty($LOGO_IMG_OBJ)) :
                $LOGO_IMG_URL = $LOGO_IMG_OBJ['url'];

                $size = 'large';
                $thumb = $LOGO_IMG_OBJ['sizes'][ $size ];
                $img_W = $LOGO_IMG_OBJ['sizes'][ $size . '-width' ];
                $img_H = $LOGO_IMG_OBJ['sizes'][ $size . '-height' ];

                $ratio = $img_W / $img_H;
            endif;

            if ( $ratio && ($img_W / $img_H) > 2.4) :
                $GRID_ITEM_CLS .= " ";
                $GRID_ITEM_CLS .= "double-width";
            endif;

            $PRESS_LINK = get_sub_field('press_link');
            $PARTNER_TITLE = get_sub_field('partner_title');


            if ($IS_TEXTLINK) :
                $GRID_ITEM_CLS .= " ";
                $GRID_ITEM_CLS .= "press-grid--item---text_link";
            endif;
            ?>
            <div class="<?php echo $GRID_ITEM_CLS; ?>" style="--width: <?php echo $img_W; ?>; --height: <?php echo $img_H;?>;">
                <?php
                if ($IS_TEXTLINK) :
                ?>
                    <a class="minor" target="_blank" href="<?php echo $PRESS_LINK; ?>" target="_blank"><?php echo $PARTNER_TITLE; ?></a>
                <?php
                else :
                ?>
                <a href="<?php echo $PRESS_LINK; ?>" target="_self">
                    <img class="press-grid--item_img" src="<?php echo $LOGO_IMG_URL; ?>" title="<?php echo $PARTNER_TITLE; ?>" alt="<?php echo $PARTNER_TITLE; ?>" width="<?php echo $img_W; ?>" height="<?php echo $img_H;?>"/>
                </a>
                <?php
                endif;
                ?>
            </div>
<?php   
    endwhile;
endif;
?>

</div><!-- END GRID -->
</div><!-- END INNER CONTENT -->





