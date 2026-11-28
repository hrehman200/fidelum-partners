

             
    
<div class="col-md-4 custom-sidebar-container services fl-content">
             
 
    <div id="services-cases" class="custom-sidebar">
                   <h3>Case Studies</h3>
                   
                   
                   
                   <?php
                   $category = get_the_category();
                    $firstCategory = $category[0]->term_id; 
                   
                       
                      $args = array(
                      	'post_type' => array('whitepapers', 'post'), 						 
						'cat' => $firstCategory,
						'posts_per_page' => '-1'
						);
						
							$catquery = new WP_Query( $args );
                  
				   	//$catquery = new WP_Query( 'cat='.$firstCategory.'&posts_per_page=-1' );
				  
                  
                  
                  while($catquery->have_posts()) : $catquery->the_post();
                    

                        ?>

                    <div class="articles" >
                        <a href="<?php the_permalink(); ?>">
                            
                            <div class="img-container"> <img src="<?php the_post_thumbnail_url('large') ?>"/> </div>
                            <h4><?php the_title(); ?></h4>
                        </a>
                    </div>
                            
                            <?php
                        endwhile;
                        
                        ?>

<div style="clear: both;"></div>
                </div>
</div>
                
                
          