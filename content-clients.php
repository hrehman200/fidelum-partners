
    
    
        
   
<div class="col-sm-3">
<article <?php post_class( 'fl-post' ); ?> id="fl-post-<?php the_ID(); ?>" itemscope="itemscope" itemtype="http://schema.org/CreativeWork">
    
	<?php if ( FLTheme::show_post_header() ) : ?>
	
        
	<?php endif; ?>
    
		<?php if( get_field('text_field') ): ?>
				<a href="<?php the_permalink($post->ID); ?>" alt="<?php the_title(); ?>">
		<?php endif; ?>
		
		<div class="fl-post-thumb">
			<?php
			$opts = get_field('has_testimonial');
			?>
			<?php if( $opts && in_array('Yes', $opts )): ?>
				<a href="<?php the_permalink($post->ID); ?>">
			<?php endif; ?>
				<?php the_post_thumbnail('large', array('itemprop' => 'image')); ?>
			<?php if( $opts && in_array('Yes', $opts )): ?>
				</a>
			<?php endif; ?>
		</div>
		
	

	<div class="fl-post-content clearfix" itemprop="text">
		<?php
			//the_content();

			wp_link_pages( array(
				'before'         => '<div class="fl-post-page-nav">' . _x( 'Pages:', 'Text before page links on paginated post.', 'fl-automator' ),
				'after'          => '</div>',
				'next_or_number' => 'number'
			) );
		?>
	</div><!-- .fl-post-content -->

	
</article>
<!-- .fl-post -->

</div> <!--.col-md-3-->



