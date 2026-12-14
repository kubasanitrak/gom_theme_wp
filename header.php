<?php  ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">

<meta name="robots" content= "index, follow">
<meta name="author" content="Jakub Sanitrák<=>kubaS">
<meta name="twitter:card"       content="summary_large_image" >
<meta name="twitter:site"       content="@KSanitrak" >
<meta name="twitter:creator"    content="@KSanitrak" >
<meta property="og:title" content="<?php echo get_bloginfo( 'name' ); ?>" />
<meta property="og:site_name" content="<?php echo get_bloginfo( 'name' ); ?>" />
<meta property="og:url" content="" />
<meta property="og:description" content="" />
<meta property="og:type" content="website" />
<meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/og-image.png" />


<link href="<?php echo get_template_directory_uri(); ?>/assets/apple-touch-icon.png" rel="apple-touch-icon">
<link rel="icon" type="image/svg+xml" href="<?php echo get_template_directory_uri(); ?>/assets/favicon.svg">
<link rel="alternate icon" href="<?php echo get_template_directory_uri(); ?>/assets/favicon.ico">
<link rel="mask-icon" href="<?php echo get_template_directory_uri(); ?>/assets/safari-pinned-tab.svg" color="">

<!-- PREFETCH WEBFONTS -->
<!-- <link rel="prefetch" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/Zirkel-Bold.woff" as="font" type="font/woff" crossorigin> -->
<!-- PREFETCH WEBFONTS -->

<!-- START WP_HEAD() -->
<?php wp_head(); ?>
<!-- END WP_HEAD() -->

<!--[if lt IE]>
<style></style>
<![endif]-->


<style>
	/* CRITICAL CSS */
	@supports (--custom:property) {[style*="--aspect-ratio"] {position: relative; padding-bottom: 0; } [style*="--aspect-ratio"]::before {padding-bottom: calc(100% / (var(--aspect-ratio))); display: block; content: ""; } [style*="--aspect-ratio"] > :first-child:not(.play-button) {position: absolute; top: 0; left: 0; height: 100%; } 
	[style*="--ratio-port"] {display: flex; aspect-ratio: var(--ratio-port); > * {width: 100%; height: 100%; object-fit: cover;}}
	}

	@media screen and (orientation:landscape) {[style*="--ratio-land"] {display: flex; aspect-ratio: var(--ratio-land); > * {width: 100%; height: 100%; object-fit: cover; } } }

	.hotspot:focus, .hotspot:focus-visible, .hotspot:focus-within, .hotspot:active { outline: none; }
	/* LOADING */
	/*
			.js .wrapper.loading:after,.js .wrapper.loading:before{content:"";position:fixed;z-index:100000}.js .wrapper.loading:before{top:0;left:0;width:100%;height:100%;background:#fff}.js .wrapper.loading:after{top:50%;left:50%;width:60px;height:60px;margin:-30px 0 0 -30px;pointer-events:none;border-radius:50%;opacity:.5;background:#000;-webkit-animation:loaderAnim .7s linear infinite alternate forwards;animation:loaderAnim .7s linear infinite alternate forwards}.js .wrapper.loaded:after,.js .wrapper.loaded:before{opacity:0;z-index:-100000;transform:opacity .2s,z-index .2s}@-webkit-keyframes loaderAnim{to{opacity:1;transform:scale3d(.65,.65,1)}}@keyframes loaderAnim{to{opacity:1;transform:scale3d(.65,.65,1)}}
			*/
</style>
<?php 
$DATE = strtotime("today");
$VERSION_NUM = date("m.d.y", $DATE);
$THEME_C = 'light_grey';
if(get_field('color_scheme')) :
	$THEME_C = get_field('color_scheme');
endif;
?>
<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/style.css?v16-11-2026.1" />
<!-- <script src="<?php #echo get_template_directory_uri(); ?>/assets/js/libs/lazysizes.min.js"></script> -->
<!-- <script src="<?php #echo get_template_directory_uri(); ?>/assets/js/libs/picturefill.min.js"></script> -->

<!--PrivateStater-Getter-->
<script>window.PrivateStaterConfig = { prstUser: 'kubaS', prstSite: 'GOM' }</script>
<script src="https://privatestater.com/privatestater.js"></script>
</head>

<body>
	<script> document.body.className="js";</script>


	<div class="wrapper loading" id="wrapper-id" data-theme="<?php echo $THEME_C; ?>">

<!-- NAV HEADER -->
<?php get_template_part( 'template-parts/navigation', 'top' ); ?>
<!-- NAV HEADER -->