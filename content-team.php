<?php
$show_thumbs = FLTheme::get_setting('fl-posts-show-thumbs');
?>
<article <?php post_class('fl-post'); ?> id="fl-post-<?php the_ID(); ?>" itemscope itemtype="http://schema.org/BlogPosting">

    <div class="row">

        <div class="col-md-12 col-sm-12">        


            <div class="fl-post-content clearfix" itemprop="text">
                <?php
                the_content();



                wp_link_pages(array(
                    'before' => '<div class="fl-post-page-nav">' . _x('Pages:', 'Text before page links on paginated post.', 'fl-automator'),
                    'after' => '</div>',
                    'next_or_number' => 'number'
                ));
                ?>
                <div class="fl-row-content fl-row-fixed-width fl-node-content team-container">
                    <div class="profile-container">
                    <?php
                    $args = array('post_type' => 'profile', 'posts_per_page' => -1);
                    //, 'orderby' => 'title', 'order' => 'ASC'
                    $loop = new WP_Query($args);
                    while ($loop->have_posts()) : $loop->the_post();
                        ?>

                        <div class="profile-image">
                            <?php //the_post_thumbnail('thumbnail');  ?>
                            <a href="<?php the_permalink(); ?>">
                            <div class="profile-img-container">
                                <img src="<?php the_field('profile_image'); ?>" alt="profile">
                            </div>
                            </a>
                            <div class="team-desc">
                                <a href="<?php the_permalink(); ?>">
                                <h3 class="fl-callout-title partner-name"><?php the_title(); ?>	</h3>
                                <p class="partner-title"><?php the_field('title'); ?></p>
                                </a>
                                <div id="profile-icons">
                                    <a href="<?php the_permalink(); ?>">About 
                                        <?php
                                        
                                        $text = get_the_title();
                                        
                                        if ($text == 'Mary Beth Kelm') {
                                            echo 'Mary Beth';
                                        } 
                                        else
                                            {
                                            $text2 = explode(' ', $text);
                                        echo $text2[0];
                                        }
                                        
                                        ?>
                                        <i class="fa fa-chevron-right" aria-hidden="true"></i>
                                    </a>
                                </div>


                            </div>
                        </div>
                        <?php
                    endwhile;
                    ?>
                        <div style="clear:both"></div>
                </div>
                    </div>
            </div><!-- .fl-post-content -->





            </article>
            <!-- .fl-post -->