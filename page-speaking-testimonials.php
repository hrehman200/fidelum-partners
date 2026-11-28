<?php /* Template Name: Speaking Testimonials */ ?>
<?php get_header(); ?>



<div class="fl-content-full container">
	<div class="row">
		<div class="fl-content col-md-12">
			<?php if(have_posts()) : while(have_posts()) : the_post(); ?>
				<?php //get_template_part('content', 'page'); ?>
			<?php endwhile; endif; ?>
                    <h1 class="fl-post-title" itemprop="headline"><?php the_title(); ?></h1>
                    <?php while(has_sub_field('speaking_testimonials', 25)): ?>
                    <div class="client-testimonial row">
                           
                            
                          <div class="client-img-container col-md-2">
                                
                               <img src="<?php the_sub_field('logo', 25); ?>" />
                            </div>
                            
                            <div class="testimonial-container col-md-10">
                                
                                
                                
                                
                                <div class="testimonial-source">
                                    <p>
                                        <?php the_sub_field('testimonial', 25); ?>
                                    </p>  
                                    <p>
                                        <?php the_sub_field('source', 25); ?>
                                        </p> 
                                    </div>


                            </div>
                        
                        </div>
                    <?php endwhile; ?>
                    
                    
		</div>
	</div>
</div>

<?php get_footer(); ?>