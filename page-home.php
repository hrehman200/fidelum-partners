<?php /* Template Name: Home */ ?>
<?php get_header(); ?>

<div class="container home-featured" style="position:relative;padding:0;">
    <div class="row table-row">
        
            
            <?php
            $args = array('post_type' => 'featured_content', 'orderby'=>'rand', 'posts_per_page' => 1);
            $loop = new WP_Query($args);
            while ($loop->have_posts()) : $loop->the_post();
                ?>
            
            
            <?php
                endwhile;
                ?>
        <div class="col-md-9" style="background-image:url('<?php the_post_thumbnail_url('full') ?>')">
            <div class="featured-content-wrap">
            
           
                <div class="featured-text">
                <a href="<?php the_field('link_to_content'); ?>"> <h2><?php the_title(); ?> </a><a class="btn" href="<?php the_field('link_to_content'); ?>"> <?php the_field('button_text'); ?> <i class="fa fa-chevron-right"></i></a></h2>
                
                
            </div>
                
<!--                    <div class="featured-img-wrap">
                        <a href="<?php //the_field('link_to_content'); ?>"> <img src="<?php //the_post_thumbnail_url('full') ?>" /></a>
                    </div>-->
            
                   
             
      
        </div>          
            


        
    </div>
    <div class="col-md-3 col-sm-2" id="">
                    <div >
                        <?php if (is_active_sidebar('home_1')) : ?>
                            <div id="loyalty-insights" class="widget-area" role="complementary">
                                <?php dynamic_sidebar('home_1'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php if (is_active_sidebar('home_2')) : ?>
                            <div id="resources" class="widget-area" role="complementary">
                                <?php dynamic_sidebar('home_2'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php if (is_active_sidebar('home_3')) : ?>
                            <div id="featured-news" class="widget-area" role="complementary">
                                <?php dynamic_sidebar('home_3'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
        
        </div>

</div>

<div class="fl-content-full container">

    <div class="row">
        <div class="fl-content col-md-12">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <?php get_template_part('content', 'page'); ?>
                <?php endwhile;
            endif; ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>