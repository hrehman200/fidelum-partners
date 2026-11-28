<?php /* Template Name: Speaking Info */ ?>
<?php get_header(); ?>



<div class="fl-content-full container">
	<div class="row">
		<div class="fl-content col-md-12">
			<?php if(have_posts()) : while(have_posts()) : the_post(); ?>
				<?php //get_template_part('content', 'page'); ?>
			<?php endwhile; endif; ?>
                    <h1 class="fl-post-title" itemprop="headline"><?php the_title(); ?></h1>
                    <div id="upcoming-speaking">
                        <h3>Upcoming Speaking Engagements</h3>
                        <p>
                       Chris will be speaking to a wide variety of audiences over the coming months. Take a look to see where and when he may be appearing at a venue near you.
                   </p>
                        <ul>
                        <?php while(has_sub_field('upcoming_speaking_engagements', 25)): ?>

							<li><?php the_sub_field('speaking_engagement', 25); ?></li>

						<?php endwhile; ?>
                                                        </ul>
                    </div>
                    
                    <div id="previous-speaking">
                        <h3>Previous Speaking Engagements</h3>
                        <p>Chris has enlightened and entertained audiences of all sizes in the past few years. Here is just a sampling of the events he's spoken at.</p>
                        <ul>
                            
                        
                        <?php while(has_sub_field('previous_speaking_engagements', 25)): ?>

							<li><?php the_sub_field('speaking_engagement', 25); ?></li>

						<?php endwhile; ?>
                                                        </ul>
                    </div>
                    
                 
		</div>
	</div>
</div>

<?php get_footer(); ?>