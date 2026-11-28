<?php /* Template Name: Report Thank You */ ?>
<?php get_header(); ?>

<?php 
	$url = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]" ;
	$parts = parse_url($url);
	parse_str($parts['query'], $query);
	$mypostid = $query['postid'];


	$ty_title = get_field('thank_you_page_title') ?: 'Thank You!';
$ty_content = get_field('thank_you_page_content') ?: 'You can download the study with the link below. An email has been sent to you as well with a link to the report for future reference.';
$ty_button = get_field('thank_you_page_button') ?: 'Download Report';

?>

<div class="fl-content-full container">
	<div class="row">
		<div class="fl-content col-md-8">
			
                    <article>
                        <h3 class="fl-heading">
                            <span class="fl-heading-text"><?php echo esc_html($ty_title); ?></span>
                        </h3>

                        <p><?php echo esc_html($ty_content); ?></p>

                        <div class="fl-module fl-module-button fl-node-5830ebc9c5ae4" data-node="5830ebc9c5ae4" data-animation-delay="0.0">
                            <div class="fl-module-content fl-node-content">
                                <div class="fl-button-wrap fl-button-width-auto fl-button-left fl-button-has-icon report-download">
                                    <a href="<?php the_field('whitepaper_pdf', $mypostid ); ?>" target="_blank" class="fl-button" role="button">
                                        <span class="fl-button-text"><?php echo esc_html($ty_button); ?></span>
                                        <i class="fl-button-icon fl-button-icon-after fa fa fa-angle-right"></i>
                                    </a>
                                </div>	</div>
                        </div>

                    </article>
		</div>
            
            <div class="fl-content col-md-4">
                <img src="<?php the_field('whitepaper_image', $mypostid ); ?>" />
            </div>
	</div>
</div>

<?php get_footer(); ?>