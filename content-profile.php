<?php
$show_thumbs = FLTheme::get_setting('fl-posts-show-thumbs');
?>
<article <?php post_class('fl-post'); ?> id="fl-post-<?php the_ID(); ?>" itemscope itemtype="http://schema.org/BlogPosting">






    <div class="row">
        <div class="col-md-3 col-sm-4">
            <div class="profile-image">
<?php //the_post_thumbnail('thumbnail');  ?>
                <img src="<?php the_field('profile_image'); ?>" alt="profile">
                <div class="team-desc">
                    <h3 class="fl-callout-title partner-name"><?php the_title(); ?>	</h3>
                    <p class="partner-title"><?php the_field('title'); ?></p>
                    <div id="profile-icons">

<?php if (get_field('linkedin_link')): ?>
                            <a class="social-icon" href="<?php the_field('linkedin_link'); ?>" target="_blank"><i class="fab fa-linkedin"></i></a>
                        <?php endif; ?>
                        <?php if (get_field('twitter_link')): ?>
                            <a class="social-icon" href="<?php the_field('twitter_link'); ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php if (get_field('email')): ?>
                            <a class="social-icon" href="mailto:<?php the_field('email'); ?>" target="_blank"><i class="fa fa-envelope"></i></i></a>
                        <?php endif; ?>
                    </div>


                </div>
            </div>

        </div>
        <div class="col-md-9 col-sm-8">        


            <div class="fl-post-content clearfix" itemprop="text">
<?php
the_content();

wp_link_pages(array(
    'before' => '<div class="fl-post-page-nav">' . _x('Pages:', 'Text before page links on paginated post.', 'fl-automator'),
    'after' => '</div>',
    'next_or_number' => 'number'
));
?>
            </div><!-- .fl-post-content -->





            </article>
            <!-- .fl-post -->