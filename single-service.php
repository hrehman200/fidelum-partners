<?php get_header(); ?>

<div class="container">
	<div class="row">
		
		
		
		<div class="fl-content main-article-container">
                   
			<?php if(have_posts()) : while(have_posts()) : the_post(); ?>
				<?php
                                get_template_part('content', 'service'); 

                                
                                ?>
			<?php endwhile; endif; ?>
                    
                    
		</div>
            
          
		
	</div>
</div>

<?php get_footer(); ?>