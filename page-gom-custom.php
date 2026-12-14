<?php
/**
 * Template Name: PAGE CUSTOM GOM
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

		

			<?php the_content(); ?>

	
		
	<?php endwhile; endif; ?>


	<?php get_footer(); ?>