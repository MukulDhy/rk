<!-- Footer
		============================================= -->
		<footer id="footer" class="dark">

			<div class="container">

				<!-- Footer Widgets
				============================================= -->
				<div class="footer-widgets-wrap ">

					<div class="col_two_third"style="margin-bottom:10px;">

						<div class="col_one_third">

							<div class="widget clearfix">
<?php
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	$image = wp_get_attachment_image_src( $custom_logo_id , 'full' );
?>
								<a href="#"><img src="<?php echo bloginfo('template_url'); ?>/images/logo-white.png" alt="" class="footer-logo"></a>

								<p><a href="who-we-are">Rakheja Enterprises LLP feel pleasure to introduce ourselves as a Manufacture and Exporter of Babies, Children, Junior and Ladies Garments.</a></p>

								<div style="background: url('images/world-map.png') no-repeat center center; background-size: 100%;">
									
									<abbr title="Email Address"><strong>Email:</strong></abbr> <a target="_blank" href="mailto:info@rakhejaenterprises.com">info@rakhejaenterprises.com</a>
								</div>

							</div>

						</div>

						<div class="col_one_third">

							<div class="widget widget_links clearfix">

								<h4>Links</h4>
<?php
	echo wp_nav_menu( array( 
			'theme_location' => 'footer-menu',
			'container'  => 'ul',
			'menu_class' => 'footer-ul',
			'echo'=>false
		) );
?>

							</div>

						</div>
						<div class="col_one_third col_last">

							<div class="widget clearfix">
								<h4>Address</h4>

								<div id="post-list-footer">
									<div class="spost clearfix">
										<div class="entry-c">
											<div class="entry-title">
												<h4>
												<address>
													<strong>Headoffice:</strong>
													<p>Plot no. 74, Udyog Vihar, Phase-IV, Gurgaon<br><a target="_blank" href="tel:001244994700">00124 - 4994700</a></p>
													<p>Plot no. 120, Udyog Vihar, Phase-I, Gurgaon<br><a target="_blank" href="tel:01244384701">0124 - 4384701</a></p>
													<p>Plot no. 16, Sec-5, IMT Manesar<br><a target="_blank" href="tel:01244341700">0124 - 4341700</a></p>
												</address></h4>
											</div>
											
										</div>
									</div>

									

									
								</div>
							</div>

						</div>


					

					</div>

					<div class="col_one_third col_last">

						<div class="widget clearfix" style="margin-bottom: -20px;">

							<div class="row">

								

								

							</div>

						</div>

						<div class="widget clearfix" style="margin-bottom: -20px;">

							<div class="row">

								<div class="col-md-6 clearfix bottommargin-sm">
									<a href="https://www.facebook.com/Rakhejaenterprisesllp-2348213945437922/?modal=admin_todo_tour" class="social-icon si-dark si-colored si-facebook nobottommargin" target="_blank" style="margin-right: 10px;display:inline !important">
										<i class="fa fa-facebook fa-2x"></i>
										<i class="fa fa-facebook fa-2x"></i>
									</a>
								</div>
								<!--
								<div class="col-md-6 clearfix">
									<a href="#" class="social-icon si-dark si-colored si-rss nobottommargin" style="margin-right: 10px;display:inline !important">
										<i class="icon-rss"></i>
										<i class="icon-rss"></i>
									</a>
									<a href="#"><small style="display: block; margin-top: 3px;"><strong>Subscribe</strong><br>to RSS Feeds</small></a>
								</div>
								-->

							</div>

						</div>

					</div>

				</div><!-- .footer-widgets-wrap end -->

			</div>

			<!-- Copyrights
			============================================= -->
			<div id="copyrights">

				<div class="container clearfix">

					<div class="col_half">
						Copyrights &copy; 2019 All Rights Reserved by Rakheja Enterprises LLP. 
						<br>
						Managed By 
						<a href="https://www.seotug.in/" target="_blank"><img src="https://www.seotug.in/images/logo.png" height="30"></a><br>
						<div class="copyright-links"><a href="#">Terms of Use</a> / <a href="#">Privacy Policy</a></div>
					</div>

				</div>

			</div><!-- #copyrights end -->

		</footer><!-- #footer end -->
			
	<!-- Go To Top
	============================================= -->
	<div id="gotoTop" class="icon-angle-up"></div>

	<?php wp_footer(); ?>

</body>
</html>