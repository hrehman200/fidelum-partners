
<?php get_header(); ?>

<div class="container">
	<div class="row">
		
	
		
		<div class="fl-content col-md-8 main-article-container">
                   
			<?php if(have_posts()) : while(have_posts()) : the_post(); ?>
                    
                    
                    
				<?php
                                
                                
                                
                                if (has_category( 'case-study', $post )) {
                                    
                                    get_template_part('content', 'casestudy'); 
                                }
                                else {
                                    get_template_part('content', 'single'); 
                                }
                                
                                
                                

                                
                                ?>
			<?php endwhile; endif; ?>
                    
                    
		</div>
            
            <?php
            
            get_sidebar('resources');
            
//           
            
            ?>
           
		<?php //  ?>
		
	</div>
</div>

<?php get_footer(); ?>
