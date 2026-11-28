<?php /* Template Name: Sitemap */ ?>
<?php get_header(); ?>


    
  
 <script>   
jQuery(document).ready(function ($) {
    var casestudies = "<ul class='submenu'><?php
                  

                  $catquery = new WP_Query( 'cat=25&posts_per_page=-1' );
                  while($catquery->have_posts()) : $catquery->the_post();
                    

                       echo "<li><a href='";
                       echo the_permalink();
                       echo "'>";
                       echo the_title();
                       echo "</a></li>";

                        
                        endwhile;
                        
                        ?></ul>"
 
    $(".casestudy-menu").append(casestudies);
    
    
    var whitepapers = "<ul class='submenu'><?php
                  

                  $args = array('post_type' => 'whitepapers', 'posts_per_page' => '-1');
                    $loop = new WP_Query($args);
                    while ($loop->have_posts()) : $loop->the_post();
                    

                       echo "<li><a href='";
                       echo the_permalink();
                       echo "'>";
                       echo the_title();
                       echo "</a></li>";

                        
                        endwhile;
                        
                        ?></ul>"
 
    $(".whitepapers-menu").append(whitepapers);
    
    var research = "<ul class='submenu'><?php
                  
$catquery = new WP_Query( 'cat=28&posts_per_page=-1' );
                  while($catquery->have_posts()) : $catquery->the_post();
                    

                       echo "<li><a href='";
                       echo the_permalink();
                       echo "'>";
                       echo the_title();
                       echo "</a></li>";

                        
                        endwhile;
                        
                        ?></ul>"
 
    $(".research-menu").append(research);
    
        var videos = "<ul class='submenu'><?php
                  
$catquery = new WP_Query( 'cat=26&posts_per_page=-1' );
                  while($catquery->have_posts()) : $catquery->the_post();
                    

                       echo "<li><a href='";
                       echo the_permalink();
                       echo "'>";
                       echo the_title();
                       echo "</a></li>";

                        
                        endwhile;
                        
                        ?></ul>"
 
    $(".video-menu").append(videos);
    
var insights = "<ul class='submenu'><?php
                  
$args = array('post_type' => 'newsletter', 'posts_per_page' => '-1');
                    $loop = new WP_Query($args);
                    while ($loop->have_posts()) : $loop->the_post();
                    

                       echo "<li><a href='";
                       echo the_permalink();
                       echo "'>";
                       echo the_title();
                       echo "</a></li>";

                        
                        endwhile;
                        
                        ?></ul>"
 
    $(".insights-menu").append(insights);
    
    
    var news = "<ul class='submenu'><?php
                  
$catquery = new WP_Query( 'cat=24&posts_per_page=-1' );
                  while($catquery->have_posts()) : $catquery->the_post();
                    

                       echo "<li><a href='";
                       echo the_permalink();
                       echo "'>";
                       echo the_title();
                       echo "</a></li>";

                        
                        endwhile;
                        
                        ?></ul>"
 
    $(".news-menu").append(news);
    
    
});
    </script>

<div class="fl-content-full container">
	<div class="row">
		<div class="fl-content col-md-12">
			<?php if(have_posts()) : while(have_posts()) : the_post(); ?>
				<?php get_template_part('content', 'page'); ?>
			<?php endwhile; endif; ?>
		</div>
	</div>
</div>

<?php get_footer(); ?>