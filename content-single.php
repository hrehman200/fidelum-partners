<?php

$show_thumbs = FLTheme::get_setting('fl-posts-show-thumbs');

?>
<article <?php post_class( 'fl-post' ); ?> id="fl-post-<?php the_ID(); ?>" itemscope itemtype="http://schema.org/BlogPosting">

	<?php
        
        
        if(has_post_thumbnail() && !empty($show_thumbs)) : ?>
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
        <?php //FLTheme::post_top_meta(); ?>
        <div class="fl-post-meta fl-post-meta-top">
            <div class="col-md-6" style="padding:0">
            
              <span class="fl-post-author">By <a href="<?php the_author_url(); ?>"><span><?php echo get_the_author(); ?></span></a>
            </span>
				<?php
				$post_date = get_the_date('Y-m-d', get_the_ID());
        		$one_year_ago = date('Y-m-d', strtotime('-1 year'));
				
				if (strtotime($post_date) >= strtotime($one_year_ago)) :
				?>
            		<span class="fl-sep"> | </span><span class="fl-post-date"><?php the_date(); ?></span>
				<?php endif; ?>
			<?php $opts = get_field('show_page_view_counter'); ?>
			<?php if( $opts && in_array('Yes', $opts )): ?>
				
			<div id="page-views"> Page Views: <?php echo do_shortcode( '[post_view]' ) ?></div>
			<?php endif; ?>
		
                </div>
                
                <div class="col-md-6" style="padding:0">
            <span class="share-btns">
               <?php echo do_shortcode('[ssba]'); ?>
               
            </span>  
            
            <div style="clear:both;height:20px;" id="views-print">
                
                <span style="float:right;"><?php if(function_exists('pf_show_link')){echo pf_show_link();} ?></span>
            </div>
            <div style="clear:both;margin-bottom:10px;"></div>
            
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


	<?php comments_template(); ?>

</article>
<!-- .fl-post -->