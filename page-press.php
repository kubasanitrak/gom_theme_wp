<?php
/**
 * Template Name: PAGE PRESS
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

get_header(); 
?>

<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/lite-light.min.css?v06-08-2026.1" />


<!-- PAGE CONTENT -->

	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>


		<div class="section section-content section-content--claim narrow">

					<div class="article-grid">
						<?php the_content(); ?>
					</div>

		</div>	
		
	<?php endwhile; endif; ?>

	<script type="module">
	    import { init } from '<?php echo get_template_directory_uri(); ?>/assets/js/lite-light.min.js';
	    	init({
			    imageSelector: '.lightbox',     // CSS selector for images
			    imageUrlAttribute: 'data-gallery',      // Attribute with full-size URL
			    swipeThreshold: 75,                     // Swipe distance to navigate
			    fadeAnimationDuration: 200              // Animation duration (ms)
			});
	</script>
	
	<?php get_footer(); ?>