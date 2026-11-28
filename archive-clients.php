<?php get_header(); ?>

<div class="fl-archive container">
	<div class="row">
		
		
		
		<div class="fl-content col-md-12" itemscope="itemscope" itemtype="http://schema.org/Blog">

			<?php //FLTheme::archive_page_header(); ?>
                    <h1 style="margin-top:0px;margin-bottom:30px;">Our Clients</h1>
			<div class="row">
			<?php if(have_posts()) : ?>
			
				<?php while(have_posts()) : the_post(); ?>
					<?php get_template_part('content', 'clients'); ?>
				<?php endwhile; ?>
				

                            
				
			<?php else : ?>
		
				<?php get_template_part('content', 'no-results'); ?>
		
			<?php endif; ?>
			
		</div>
		
		
                    </div> <!--.row-->
		
	</div>
</div>

<?php get_footer(); ?>