<?php get_header(); ?>

<div class="fl-archive container">
	<div class="row">
		
		
		
		<div class="fl-content <?php FLTheme::content_class(); ?>" itemscope="itemscope" itemtype="http://schema.org/Blog">

			<?php FLTheme::archive_page_header(); ?>
			
			<?php if(have_posts()) : ?>
			
				<?php while(have_posts()) : the_post(); ?>
					<?php get_template_part('content', get_post_format()); ?>
				<?php endwhile; ?>
				
				<?php FLTheme::archive_nav(); ?>
				
			<?php else : ?>
		
				<?php get_template_part('content', 'no-results'); ?>
		
			<?php endif; ?>
			
		</div>
		
		<?php get_sidebar('default'); ?>
		
	</div>
</div>

<?php get_footer(); ?>