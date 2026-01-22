<?php
	/* Template Name: Simple Page */
	get_header(); 
?>
<!-- Page Title
		============================================= -->
		<section id="page-title">

			<div class="container clearfix">
				<h1><?php the_title(); ?></h1>
				<span>Our Latest News</span>
                <?php get_breadcrumb(); ?>
			</div>

		</section><!-- #page-title end -->

		<!-- Content
		============================================= -->
		<section id="content">

			<div class="content-wrap">

				<div class="container clearfix">

					<!-- Post Content
					============================================= -->
					<div class="postcntent nobottommargin clearfix">

						<!-- Posts
						============================================= -->
						<div id="posts">

							<div class="entry clearfix">
							<?php if (has_post_thumbnail( $post->ID ) ){ ?>
							<?php $image = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'single-post-thumbnail' ); ?>
								<div class="entry-image">
									<a href="<?php echo get_page_link(); ?>" data-lightbox="image"><img class="image_fade" src="<?php echo $image[0]; ?>" style="max-width:600px;max-height:600px;margin:auto;" alt=""></a>
								</div>
							<?php }; ?>
								<div class="entry-title">
									<h2><a href="<?php echo get_page_link(); ?>"><?php the_title(); ?></a></h2>
								</div>
								<div class="entry-content">
									<p><?php echo the_content(); ?></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		
<?php get_footer(); ?>