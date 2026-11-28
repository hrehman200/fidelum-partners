<?php

$show_thumbs = FLTheme::get_setting('fl-posts-show-thumbs');

?>
<article <?php post_class( 'fl-post' ); ?> id="fl-post-<?php the_ID(); ?>" itemscope itemtype="http://schema.org/BlogPosting">

	<?php if(has_post_thumbnail() && !empty($show_thumbs)) : ?>
		<?php if($show_thumbs == 'above-title') : ?>
		<div class="fl-post-thumb">
			<?php the_post_thumbnail('large', array('itemprop' => 'image')); ?>
		</div>
		<?php endif; ?>
	<?php endif; ?>

    <header class="fl-post-header">
        <h1 class="fl-post-title" itemprop="headline">
            <?php the_title(); ?>
            <?php edit_post_link(_x('Edit', 'Edit post link text.', 'fl-automator')); ?>
        </h1>
       
       

    </header><!-- .fl-post-header -->

	<?php if(has_post_thumbnail() && !empty($show_thumbs)) : ?>
		
		<div class="fl-post-thumb">
			<?php $post_id = get_the_ID();

			if ($post_id != 5617) {
				the_post_thumbnail('large');
			}
			?>
                   
         
		</div>
		

	<?php endif; ?>

	<div class="fl-post-content clearfix" itemprop="text">
            <div class="row">
                <div class="<?php if (is_page(5617)) { echo "col-md-12"; } else { echo "col-md-8"; } ?>" style="padding-left:0;">
                    
                
            
		<?php

		the_content();

		wp_link_pages( array(
			'before'         => '<div class="fl-post-page-nav">' . _x( 'Pages:', 'Text before page links on paginated post.', 'fl-automator' ),
			'after'          => '</div>',
			'next_or_number' => 'number'
		) );

		?>
                    </div> <!--   .col-md-9-->
                    
                        <?php                         if(is_single( 'public-speaking' ) ) {
                        get_sidebar('speaking');
                        }
                        else {
                            get_sidebar('services');
                        }
                        ?>
                      
                  
                 
              </div> <!--  .row-->
	</div><!-- .fl-post-content -->

	<?php if(has_post_thumbnail() && $show_thumbs == 'beside') : ?>
		</div>
                  	
	</div>
	<?php endif; ?>


</article>
<!-- .fl-post -->