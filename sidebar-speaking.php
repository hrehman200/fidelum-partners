
             <div class="col-md-4 custom-sidebar-container services fl-content">
                 <div class="sidebar-btns" id="speaking-more-info">
                     <div class="btn col-md-12">
                         <a href="/speaking-testimonials/">
                            Speaking Testimonials
                         </a>
                     </div>
                     <div class="btn col-md-12">
                         <a href="/speaking-engagements#previous-speaking">
                         Previous Events
                         </a>
                     </div>
                     <div style="clear: both"></div>
                 </div>
                 
    
    <div id="upcoming-speaking-engagements" class="custom-sidebar services-speaking">
                   <h3>Upcoming Events</h3>
                  
                   
                   
                   <ul>

						<?php
                                                $i=0;
                                                while(has_sub_field('upcoming_speaking_engagements')): 
                                                $i++;
                                                if( $i > 2 ) { break; } 
                                                ?>
							<li><?php the_sub_field('speaking_engagement'); ?></li>

						<?php endwhile; ?>

						</ul>
                   
<div class="view-all-btn" style="clear:both">
                        <a href="/speaking-engagements#upcoming-speaking" >View All Events <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
                    </div>
    </div>

<div id="speaking-press-kit" class="custom-sidebar services-speaking">
                   <h3>Book a Speaker</h3>
                  
                   <a href="mailto:Speaking@Fidelum.com">Speaking@Fidelum.com</a><br>
<br>
<a target="_blank" href="/wp-content/uploads/2019/07/2019-HUMAN-Brand-Speaking-Training-Press-Kit.pdf">Speaking Press Kit</a><br>
<div class="view-all-btn" style="clear:both;margin-top:15px;">
                        <a target="_blank" href="/contact-us" >Contact Us <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
                    </div>
                </div>
             </div>
                
                
          