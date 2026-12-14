<?php
/**
 * Template Name: PAGE
 *
 * If the user has selected a static page for their homepage, this is what will
 * appear.
 * Learn more: https://codex.wordpress.org/Template_Hierarchy
 *
 * @package WordPress
 * @subpackage gom_theme_wp
 * @since 1.0
 * * @version 1.0
 */

get_header(); ?>


<!-- PAGE CONTENT -->

	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

		<?php
			$CLS = 'section section-content section-content--claim narrow';
			
			if( is_checkout() || is_cart() ) :
				$CLS .= ' min-H_80';
			endif;
		?>

		<?php if(!is_front_page()) : ?>
			<div class="<?php echo $CLS; ?>">
		<?php endif; ?>
		
			<?php the_content(); ?>

		<?php if(!is_front_page()) : ?>
			</div><!-- END SECTION CONTENT -->
		<?php endif; ?>
		
	<?php endwhile; endif; ?>


	<?php get_footer(); ?>