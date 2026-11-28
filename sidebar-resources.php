<?php



?>


<div class="col-md-4 custom-sidebar-container fl-content">
    
    <?php
    if (is_singular('insights')) { ?>
    
        <div id="latest-insights" class="custom-sidebar">
                    <h3>Latest Loyalty Insights</h3>
                    <?php add_filter( 'the_title', 'max_title_length2'); ?>
                  <?php
                    $args = array('post_type' => 'insights', 'posts_per_page' => 6);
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
                    <div class="view-all-btn" style="clear:both">
                        <a href="/success_stories_articles" >View All Loyalty Insights <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
                    </div>
                </div>
   <?php }
    ?>
    
    
    
    <?php
    if (is_singular('insights') || has_category( 'in-the-news', $post ))  { ?>
        <div id="news" class="custom-sidebar">
                   <h3>In the News</h3>
                   <?php add_filter( 'the_title', 'max_title_length'); ?>
                   <?php
                  $catquery = new WP_Query( 'cat=24&posts_per_page=6' );
                  while($catquery->have_posts()) : $catquery->the_post();
                    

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
                   <?php remove_filter( 'the_title', 'max_title_length'); ?>
                   <?php remove_filter( 'the_title', 'max_title_length2'); ?>
                    <div class="view-all-btn" style="clear:both">
                        <a href="http://fidelum.flywheelsites.com/news" >View All News <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
                    </div>
                </div>
   <?php }
    ?>
    
    
     <?php
    if (is_singular('insights') || has_category( 'recommended-videos', $post )) { ?>
        <div id="videos" class="custom-sidebar">
                    <h3>Recommended Videos</h3>
                    <?php
                  
                    
                    $catquery = new WP_Query( 'cat=26&posts_per_page=6' );
                  while($catquery->have_posts()) : $catquery->the_post();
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
                    <div class="view-all-btn" style="clear:both">
                        <a href="http://fidelum.flywheelsites.com/videos/" >View All Video Resources <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
                    </div>
                </div>
   <?php }
    ?>
                
                
                
     <?php
    if (has_category( 'case-study', $post )) { ?>
    <div id="case-study" class="custom-sidebar">
                   <h3>More Case Studies</h3>
                   
                   <?php
                   
                  $catquery = new WP_Query( 'cat=25&posts_per_page=-1' );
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

<div style="clear: both"></div>
                </div>
    
    <?php }
    ?>
    
    
    
    
       <?php
    if (is_singular('whitepapers')) { ?>
    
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
<!--                    <div class="view-all-btn" style="clear:both">
                        <a href="/success_stories_articles" >View All Loyalty Insights <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
                    </div>-->
<div style="clear: both"></div>
                </div>
          <?php }
    ?>     
    
    
    
          <?php
    if (has_category( 'research-report', $post )) { ?>
    
   <div id="research-report" class="custom-sidebar">
                   <h3>More Research Reports</h3>
                   <?php
                  $catquery = new WP_Query( 'cat=28&posts_per_page=-1' );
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

<div style="clear: both"></div>
                </div>
        <?php }
    ?> 
                
            </div>