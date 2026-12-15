<?php
/**
 * Displays top navigation
 *
 * @package WordPress
 * @subpackage gom_theme_wp
 * @since 1.0
 * * @version 1.0
 */

$LOGO_C = 'light';
if(get_field('logo_mode')) :
	$LOGO_C = get_field('logo_mode');
endif;
?>

<div class="header" data-theme="logo-<?php echo $LOGO_C; ?>">
	<div class="hotspot site-url-btn"><a class="abs-link" href="<?php echo get_site_url(); ?>">&nbsp;</a></div>
	<!-- <div class="hotspot menu-toggle-btn"> -->
		<input type="checkbox" id="menuBtnID" class="nav-switch">
		<!-- <input type="checkbox" id="menuBtnID" class="nav-switch" checked> -->
		<label for="menuBtnID" class="hotspot menu-toggle-btn"> <span class="hamburger-icon"></span> </label>
	<!-- </div> -->
	
	<div class="menu">
		<div class="menu-row menu-row--dynamic menu-row--ecommerce">
				<?php wp_nav_menu( array(
	                'theme_location' => 'lang-switch',
	                'container' => '',
	                'menu_class' => 'lang-switch',
	            ) ); ?>
			<!-- <ul id="lang_switch_ID" class="lang-switch">
				<li class="lang-switch--item current"><a class="prevent-default" href="#">cz</a></li>
				<li class="lang-switch--item"><a class="prevent-default" href="#">en</a></li>
			</ul> -->
			<div class="cart-container">
				<a class="abs-link" href="<?php echo wc_get_cart_url(); ?>"></a>
			</div>
		</div>
		<div class="menu-row menu-row--dynamic menu-row--menu">
			<?php wp_nav_menu( array(
                'theme_location' => 'main-menu',
                'container' => '',
                'menu_class' => 'main-nav',
            ) ); ?>
		</div>
		<div class="menu-row menu-row--static">
			<?php
				// Product pages have their own H1 (product name); elsewhere the brand is the H1.
				$SITE_TITLE_TAG = is_singular( 'product' ) ? 'p' : 'h1';
			?>
			<<?php echo $SITE_TITLE_TAG; ?> class="site-title caps">Gom Perfumes</<?php echo $SITE_TITLE_TAG; ?>>
			<div class="logo-container">
				<div class="logo svg-container" style="--aspect-ratio:1/2;">
					<svg xmlns="http://www.w3.org/2000/svg" id="gom-icon" viewBox="0 0 500 1000">
						<path class="gom-logo-part gom-logo-part_bottom" d="M498.546 216.154C503.105 261.189 496.713 310.282 482.59 346.657C474.761 366.749 463.066 385.11 453.899 404.609C431.253 452.861 399.143 479.832 359.204 514.772C338.243 533.083 312.624 541.545 285.37 544.861C278.978 545.653 272.189 544.366 265.747 543.129C222.934 534.914 179.872 525.016 139.883 507.249C108.417 493.244 54.1071 466.322 43.3542 430.343C38.2007 413.022 43.4533 392.83 43.2551 374.915C43.0073 353.734 40.2819 332.8 43.6515 311.717C53.8594 247.431 108.12 195.616 159.853 160.379C192.954 137.862 231.308 118.709 269.513 103.368C304.547 89.3127 353.505 62.5885 392.107 71.942C431.303 81.4439 463.76 113.661 481.004 148.997C490.469 168.347 496.168 191.656 498.645 216.104L498.546 216.154Z"/>
						<path class="gom-logo-part gom-logo-part_top" d="M1.59311 849.967C-4.93689 802.763 9.6072 753.479 27.0205 710.337C39.9321 678.241 51.1618 635.742 81.9814 616.128C101.769 603.547 123.833 605.429 145.847 601.566C171.225 597.108 194.921 585.765 219.656 578.83C247.161 571.104 275.754 571.351 303.606 565.407C327.697 560.256 348.128 548.022 370.736 538.908C436.283 512.409 471.407 547.626 458.149 616.128C446.722 675.12 415.061 718.559 386.022 769.329C359.407 815.889 321.86 853.434 275.457 880.181C242.758 899.003 206.892 909.405 169.939 916.042C136.695 921.986 90.3418 936.003 57.3455 927.137C30.8297 920.005 12.2786 894.793 5.25387 868.244C3.67084 862.201 2.48357 856.158 1.59311 850.066V849.967Z"/>
					</svg>
				</div> <!-- END DIV CLASS HEADER -->
			</div>
			<p class="site-title close-label caps" aria-hidden="true"><?php echo ( function_exists( 'gom_seo_lang' ) && 'en' === gom_seo_lang() ) ? 'Close' : 'Zavřít'; ?></p>
		</div>
	</div>
</div>			