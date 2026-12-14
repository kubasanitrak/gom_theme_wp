<?php
/**
 * Block Name: BLOCK-product-list
 *
 * This is the template that displays perfumes block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php

// Create class attribute allowing for custom "className" values.
    $CLS_W = 'section full-width section-content section-content--nav scroll-trigger';
    $TXT_LIST_ONLY = get_field('text_links_only');
    $HEADLINE = get_field('section_headline');
    $SHOP_ALL_BTN = get_field('has_shop_all_btn');
    $SHOP_ALL_LINK = get_field('shop_all_url');

    if(!$TXT_LIST_ONLY) :
        $CLS_W .= ' ';
        $CLS_W .= 'scroll-trigger--grid_container';
    else :
        $CLS_W .= ' ';
        $CLS_W .= 'scroll-trigger--nav_container landscape-only';
    endif;
    // Create class attribute allowing for custom "className" values.
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;


    // Check if an anchor ID is set, otherwise generate a unique ID
    $block_id = $block['id'];
    if ( ! empty( $block['anchor'] ) ) {
        $block_id = esc_attr( $block['anchor'] );
    }
?>

<?php
$argType = get_field( 'loop_argument_type' );
/*/
$term = get_field('category_to_list');
$CAT_NAME = esc_html( $term->name );
$CAT_NAME = strtolower($CAT_NAME);
/*/
$term = get_field('category_to_list');

if (is_array($term)) {
    // multiple or array format
    foreach ($term as $t) {
        $CAT_NAME = esc_html(is_object($t) ? $t->name : ($t['name'] ?? ''));
    }
} elseif (is_object($term)) {
    $CAT_NAME = esc_html($term->name);
}
$CAT_NAME = strtolower($CAT_NAME);
//*/

if( $argType == "count" ) :
  $args = array(
    // AN ARRAY OF CATEGORY IDS A POST SHOULD HAVE.
    // 'category__and' => $CAT_IDS, // array(5,1))) 
    // OR DISPLAY POSTS THAT HAVE ALL OF CATEGORY VALUES AT THE SAME TIME
    'category_name' => strval($CAT_NAME),
    'post_type' => 'product',
    'order' => 'ASC',
    'posts_per_page' => get_field( 'product_count' )
  );
else:
  $todisplay = get_field( 'select_products' );
  $args = array( 
    'post_type' => 'product',
    'post__in' => $todisplay,
    'order' => 'ASC',
  );
endif;

$the_query = new WP_Query( $args );

if ( $the_query->have_posts() ) : 
    ?>

<div id="<?php echo esc_attr( $block_id ) ?>" class="<?php echo esc_attr( $classes ); ?>" >

    <?php 
        if($HEADLINE) :
    ?>
        <h2 class="caps taC mar-block-S-2 mar-block-E-2"><?php echo $HEADLINE; ?></h2>
    <?php
        endif;
    ?>
    <?php 
        if(!$TXT_LIST_ONLY) :
    ?>
        <ul class="product-grid-nav list-none">
    <?php 
        else :
    ?>
        <ul class="main-nav product-list-nav list-none">
    <?php
        endif;
    ?>
                
<?php 
    while ( $the_query->have_posts() ) : $the_query->the_post();
?>
        <?php
            $PRODUCT_ID = get_the_ID();
            $PRODUCT_TITLE = get_the_title();
        ?>
            
                   
            <?php 
                if(!$TXT_LIST_ONLY) :
            ?>
                    <li class="product-grid-nav--item caps scroll-trigger scroll-trigger--grid_item">
                        <div class="product-grid-nav--item_img_container" style="--ratio-land:30/45; --ratio-port: 3/4;">
                            
                            <?php
                                #$image_ID = $row['header_img_item'];
                                #$img_src = wp_get_attachment_image_url( $image_ID, 'medium' );
                                #$img_srcset = wp_get_attachment_image_srcset( $image_ID, 'full' );
                            ?>
                                <!-- <img class="proj-list--item_img lazyload" data-srcset="<?php #echo esc_attr( $img_srcset ); ?>" data-src="<?php #echo esc_url( $img_src ); ?>" data-sizes="auto" alt=""> -->
                            <?php the_post_thumbnail( 'full', ['class' => 'lazyload', 'title' => $PRODUCT_TITLE, 'alt' => $PRODUCT_TITLE ] ); ?>
                        </div>
                        <h3 class="product-grid-nav--item_label"><?php echo $PRODUCT_TITLE; ?></h3>
                        <a class="abs-link" href="<?php the_permalink(); ?>">&nbsp;</a>
                    </li>
            <?php 
                else :
            ?>
                    <li class="main-nav--item product-list-nav--item caps"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
            <?php
                endif;
            ?>

<?php
    endwhile;
?>
    </ul>

    <?php 
        if($SHOP_ALL_BTN) :
    ?>
        <div class="wp-block-buttons is-content-justification-center is-layout-flex wp-block-buttons-is-layout-flex mar-block-S-2 shop-all-btn-container">
            <div class="wp-block-button is-style-outline">
                <a href="<?php echo esc_url($SHOP_ALL_LINK); ?>" class="wp-block-button__link wp-element-button caps"><?php echo __('Shop All', 'gom_theme_wp'); ?></a>
            </div>
        </div>
    <?php
        endif;
    ?>
</div>


<?php else: __( 'Sorry, there are no posts to display', 'gom_theme_wp' ); ?>
<?php endif;  ?>