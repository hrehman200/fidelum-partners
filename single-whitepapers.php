<?php get_header(); ?>

<div class="container">
	<div class="row">
		
		<?php //FLTheme::sidebar('left'); ?>
		
		<div class="fl-content col-md-8 main-article-container">
                   
			<?php if(have_posts()) : while(have_posts()) : the_post(); ?>
                    
                    
                    
				<?php
                                
                               get_template_part('content', 'casestudy'); 
                                
                                

                                
                                ?>
			<?php endwhile; endif; ?>
                    
                    
		</div>
            
            
           
			<div class="col-md-4 custom-sidebar-container fl-content">
			
			 <div id="whitepapers-academic" class="custom-sidebar">
                    <h3>White Papers & Academic Studies</h3>
                    
                  <?php
                    $args = array('post_type' => 'whitepapers', 'posts_per_page' => '-1');
                    $loop = new WP_Query($args);
                    while ($loop->have_posts()) : $loop->the_post();
                        ?>

                    <div class="articles" >
                        <a href="<?php the_permalink(); ?>">
                            <div class="img-container">
                                <img src="<?php the_post_thumbnail_url('large') ?>"/>
                            </div>
                            
                            <h4><?php the_title(); ?></h4>
                        </a>
                    </div>
                            
                            <?php
                        endwhile;
                        ?>

<div style="clear: both"></div>
                </div>
           
		</div>
		
	</div>
</div>

<?php get_footer(); ?>