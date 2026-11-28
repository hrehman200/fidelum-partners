<?php
$show_thumbs = FLTheme::get_setting('fl-posts-show-thumbs');
?>
<style>
	.testimonial-container,
	.testimonial-container p {
		font-weight: 400 !important
	}
	
	@media screen and (max-width: 992px) {
		#fl-post-1426 div.client-img-container {
			display: flex;
    		justify-content: center;
			
		}
		
		#fl-post-1426 div.client-img-container img {
			width: 400px;
			height: auto;
			padding-bottom: 1rem;
			
		}
	}
</style>
<article <?php post_class('fl-post'); ?> id="fl-post-<?php the_ID(); ?>" itemscope itemtype="http://schema.org/BlogPosting">

    <div class="row">

        <div class="col-md-12 col-sm-12" style="margin-left:0;margin-right:0;padding-left:0;padding-right:0">        


            <div class="fl-post-content clearfix" itemprop="text">
                <h1 class="fl-heading" style="margin-top:0;">
		<span class="fl-heading-text"><?php the_title(); ?></span>
	</h1>
                <div class="fl-row-content fl-row-fixed-width fl-node-content">
                    <?php
                    $args = array('post_type' => 'clients', 'cat' => 36, 'posts_per_page' => -1, 'orderby'=>'title', 'order' => 'ASC');
                    $loop = new WP_Query($args);
                    while ($loop->have_posts()) : $loop->the_post();
                        ?>

                        <div class="client-testimonial row">
                          
                            
                          <div class="client-img-container col-md-2 col-sm-12 mx-auto">
                                
                                <?php the_post_thumbnail('large', array('itemprop' => 'image')); ?>
                            </div>
                            
                            <div class="testimonial-container col-md-10">
                                
                                
                                <?php the_content(); ?>
								<?php if( the_field('testimonial_name') ) : ?>
									<p><?php the_field('testimonial_name'); ?></p>
                                <?php endif; ?>
                                


                            </div>
                        </div>
                        <?php
                    endwhile;
                    ?>

                </div>
            </div><!-- .fl-post-content -->





            </article>
            <!-- .fl-post -->