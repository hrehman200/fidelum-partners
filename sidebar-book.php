<script>
    jQuery(document).ready(function ($) {
    $('.btn').click(function(){
    console.log($(this).attr("class"));
    $mybtn = "#"+($(this).attr("id")) + " .book-submenu";
    $($mybtn).toggle();
});



});
    </script>
<div class="col-md-4 custom-sidebar-container fl-content">
    
    <div id="book" class="sidebar-btns">
        <div id="authors" class="btn col-md-12">
            <a href="/about-the-authors/" class="main-btn">
                About the Authors
            </a>
            
        </div>
        
        <div id="endorsements" class="btn col-md-12">
            <a href="/book-endorsements/" class="main-btn">
                Endorsements
            </a>
            
        </div>
        <div id="read-book" class="btn col-md-12">
            <a class="main-btn">
                Read the Book Now
            </a>
            <ul class="book-submenu">
                
                <li><a href="http://thehumanbrand.com/assets/uploads/second/TheHumanBrand_SampleChapter.pdf" target="_blank">Download PDF</a></li>
                <li><a href="/wp-content/uploads/2013/09/9781622312979_001_Human_Brand.mp3" target="_blank">Listen to Audio</a></li>
            </ul>
        </div>
        <div id="order-book" class="btn col-md-12">
            <a class="main-btn order">
                Order the Book
            </a>
            <ul class="book-submenu">
                <li><a href="http://www.barnesandnoble.com/w/the-human-brand-chris-malone/1115237033?ean=9781118611319" target="_blank">Barnes & Noble</a></li>
                <li><a href="https://www.amazon.com/The-Human-Brand-Products-Companies/dp/1118611314/ref=sr_1_1?ie=UTF8&qid=1375218288&sr=8-1&keywords=the+human+brand" target="_blank">Amazon</a></li>
                <li><a href="https://800ceoread.com/products/human-brand-susan-t-fiske-chris-malone-english" target="_blank">800-CEO-Read</a></li>
                <li><a href="http://www.booksamillion.com/p/Human-Brand/Chris-Malone/9781118611319?id=5728749033368" target="_blank">Books-A-Million</a></li>
                <li><a href="http://www.indiebound.org/book/9781118611319" target="_blank">IndieBound</a></li>
                <li><a href="http://www.wiley.com/WileyCDA/WileyTitle/productCd-1118611314.html" target="_blank">Wiley</a></li>
            </ul>
        </div>

         <div id="authors" class="btn col-md-12">
            <a href="/read-human-brand/" class="main-btn">
                Why Read the book?
            </a>
            
        </div>       
        
        <div id="reviews" class="btn col-md-12">
            <a class="main-btn order">
                Book Reviews
            </a>
            <ul class="book-submenu">
                <?php
                  $catquery = new WP_Query( 'cat=7&posts_per_page=-1' );
                  while($catquery->have_posts()) : $catquery->the_post();
                    
                   
                        ?>
                    
                <li>
                    <a href="<?php the_permalink(); ?>"><?php
                    $text = get_the_title();
                    $text2 = explode(',', $text);
                    echo $text2[0];
                    ?></a>
                </li>
                <?php
                        endwhile;
                        ?>
            </ul>
        </div> 
                 
<div style="clear: both"></div>
    </div>
             
<!--    
    <div id="book-reviews" class="custom-sidebar">
                   <h3>Book Reviews</h3>
                   <?php
//                  $catquery = new WP_Query( 'cat=7&posts_per_page=-1' );
//                  while($catquery->have_posts()) : $catquery->the_post();
//                    
                   
                        ?>

                    <div class="articles" >
                        <a href="<?php //the_permalink(); ?>">
                            
                            <img src="<?php //the_post_thumbnail_url('large') ?>"/>
                           
                        </a>
                    </div>
                            
                            <?php
                       // endwhile;
                        ?>
                 
<div style="clear: both"></div>
    </div>-->
                