<?php



?>
<div class="col-md-4 custom-sidebar-container fl-content">
                <div id="latest-insights" class="custom-sidebar">
                    <h3>Latest Loyalty Insights</h3>
                    
                  <?php
                    $args = array('post_type' => 'newsletter', 'posts_per_page' => 6);
                    $loop = new WP_Query($args);
                    while ($loop->have_posts()) : $loop->the_post();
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
                    <div class="view-all-btn" style="clear:both">
                        <a href="/success_stories_articles" >View All Loyalty Insights <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
                    </div>
                </div>
                
                <div id="videos" class="custom-sidebar">
                    <h3>Recommended Videos</h3>
                    <?php
                  
                    
                    $catquery = new WP_Query( 'cat=26&posts_per_page=6' );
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
                    <div class="view-all-btn" style="clear:both">
                        <a href="https://fidelum.com/videos/" >View All Video Resources <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
                    </div>
                </div>
    
    <div id="news" class="custom-sidebar">
                   <h3>In the News</h3>
                   <?php
                  $catquery = new WP_Query( 'cat=24&posts_per_page=6' );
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
                    <div class="view-all-btn" style="clear:both">
                        <a href="https://fidelum.com/news" >View All News <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
                    </div>
                </div>
                
                
            </div>