<?php /* Template Name: Tiffany Lane Project */ ?>
<?php get_header(); ?>



<div class="container">
	<div class="row">
		<div class="fl-content col-md-8">
			<?php if(have_posts()) : while(have_posts()) : the_post(); ?>
				<?php get_template_part('content', 'book'); ?>
			<?php endwhile; endif; ?>
		</div>
            
            <?php   get_sidebar('tiffany'); ?>
            
	</div>
</div>

<?php get_footer(); ?>