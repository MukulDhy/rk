<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<base href="<?php echo site_url(); ?>/">
	<title><?php wp_title(); ?></title>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
	<style>
		html{
			margin-top:0px !important;
		}
	</style>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<!-- Document Wrapper
	============================================= -->
	<div id="wrapper" class="clearfix">



		<!-- Header
		============================================= -->
		<header id="header" class="transparent-header full-header" data-sticky-class="not-dark">

			<div id="header-wrap" style="display:flex;">

				<div class="container clearfix" style="display:flex;flex-wrap:wrap">

					<div id="primary-menu-trigger"><i class="icon-reorder"></i></div>

					<!-- Logo
					============================================= -->
					<div id="logo" style="display:flex;align-items:center;">
<?php
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	$image = wp_get_attachment_image_src( $custom_logo_id , 'full' );
?>						
						<a href="<?php echo site_url(); ?>" class="standard-logo" data-dark-logo="<?php echo $image[0]; ?>"><img src="<?php echo $image[0]; ?>" alt="Rakheja Logo"></a>
						<a href="<?php echo site_url(); ?>" class="retina-logo" data-dark-logo="<?php echo bloginfo('template_url'); ?>/images/logo-white.png"><img src="<?php echo bloginfo('template_url'); ?>/images/logo-white.png" alt="Rakheja Logo"></a>
					</div><!-- #logo end -->

					<!-- Primary Navigation
					============================================= -->
					<nav id="primary-menu" class="dark">
<?php
	echo str_ireplace('<li class="','<li class="mega-menu ',
		wp_nav_menu( array( 
			'theme_location' => 'header-menu',
			'container'  => 'ul',
			'menu_class' => '',
			'echo'=>false
		) )
	);
// current	
?>


						<!-- Top Search
						============================================= -->
						<div id="top-search">
							<!--
							<a href="#" id="top-search-trigger"><i class="icon-search3"></i><i class="icon-line-cross"></i></a>
							<form action="search.html" method="get">
								<input type="text" name="q" class="form-control" value="" placeholder="Type &amp; Hit Enter..">
							</form>
							-->
						</div><!-- #top-search end -->

					</nav><!-- #primary-menu end -->

				</div>

			</div>

		</header><!-- #header end -->