<?php
	/* Template Name: Gallery */
	get_header(); 
?>
        <!-- Page Title
        ============================================= -->
        <section id="page-title">

            <div class="container clearfix">
				<h1><?php the_title(); ?></h1>
<!--
			<span>Showcase of Our Beautiful Gallery in Various Columns</span>
-->            
                <?php get_breadcrumb(); ?>
            </div>

        </section><!-- #page-title end -->

        <!-- Content
        ============================================= -->
        <section id="content">

            <div class="content-wrap">

                <div class="container clearfix">

                    
                    <div class="col_full clearfix">

<?php
	echo$contents=apply_filters('the_content',$post->post_content);
	/*
	preg_match_all("/src=\"(.*?)\"|src='(.*?)'/im",$contents,$match);
	if(isset($match[1])){
?>			
                        <!--<div class="masonry-thumbs col-4" data-big="3" data-lightbox="gallery">
                        -->
						<div style="display:flex;width:100%;flex-wrap:wrap;">
<?php
		foreach($match[1] as $img){
?>			
							<img src="<?php echo $img; ?>" alt="" style="flex:1 1 auto;margin:3px;min-width:200px;display:flex;">
<?php
		}
?>
                        </div>
<?php
	}
	*/
?>

                    </div>

                </div>

            </div>

        </section><!-- #content end -->		
<?php get_footer(); ?>