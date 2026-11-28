<?php

$show_thumbs = FLTheme::get_setting('fl-posts-show-thumbs');

?>
<article <?php post_class( 'fl-post' ); ?> id="fl-post-<?php the_ID(); ?>" itemscope itemtype="http://schema.org/BlogPosting">

	

    <header class="fl-post-header">
        <h1 class="fl-post-title" itemprop="headline">
            <?php the_title(); ?>
            <?php edit_post_link(_x('Edit', 'Edit post link text.', 'fl-automator')); ?>
        </h1>
        <?php //FLTheme::post_top_meta(); ?>
        <div class="fl-post-meta fl-post-meta-top">
            
            <span style="display:inline-block">
                <?php if( get_field('case_study_pdf') ): ?>
                <div class="fl-button-wrap fl-button-width-auto fl-button-right fl-button-has-icon">
                    <a href="<?php the_field('case_study_pdf'); ?>" target="_blank" class="fl-button" role="button">
                        <span class="fl-button-text">Download PDF</span>
                        <i class="fl-button-icon fl-button-icon-after fa fa fa-angle-right"></i>
                    </a>
                </div>
                <?php endif; ?>
            </span>
            <span style="display:inline-block;float:right;">
                <?php echo do_shortcode('[ssba]'); ?>
                
                <div style="clear:both;height:40px;" id="views-print">
                
                <span style="float:right;"><?php if(function_exists('pf_show_link')){echo pf_show_link();} ?></span>
            </div>

            </span>
            
            </div>

    </header><!-- .fl-post-header -->

	<?php if(has_post_thumbnail() && !empty($show_thumbs)) : ?>
		
		<div class="fl-post-thumb">
			<?php the_post_thumbnail('large'); ?>
                   
                      
                       
                    <?php  if ( get_post_meta( $post->ID, 'featured_image_caption', true ) ) { ?>
                    <p style="float:left;max-width:50%; text-align: left;">
                       <?php echo get_post_meta( get_the_ID(), 'featured_image_caption', true ); ?>
                         </p>
                    <?php   } 
                    
                    ?>
                      
                       
                       
                    <?php   if ( get_post_meta( $post->ID, 'featured_image_link', true ) ) {?>
                      <p style="float:right; max-width:50%;">
		 Image Credit: <a target="_blank" href="<?php echo get_post_meta( get_the_ID(), 'featured_image_link', true ); ?>"><?php echo get_post_meta( get_the_ID(), 'featured_image_credit', true ); ?></a></p>
			
                       <?php   } ?>
                       <p style="clear:both;line-height: .2;"></p> 
		</div>
		<?php endif; ?>


	<div class="fl-post-content clearfix" itemprop="text">
		<?php

		the_content();

		wp_link_pages( array(
			'before'         => '<div class="fl-post-page-nav">' . _x( 'Pages:', 'Text before page links on paginated post.', 'fl-automator' ),
			'after'          => '</div>',
			'next_or_number' => 'number'
		) );

		?>
	</div><!-- .fl-post-content -->

	<?php if(has_post_thumbnail() && $show_thumbs == 'beside') : ?>
		</div>
                  	
	</div>
	<?php endif; ?>

	<?php //FLTheme::post_bottom_meta(); ?>
	<?php //FLTheme::post_navigation(); ?>
	<?php comments_template(); ?>

</article>
<!-- .fl-post -->