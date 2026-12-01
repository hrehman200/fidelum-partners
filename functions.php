<?php

// Defines
define( 'FL_CHILD_THEME_DIR', get_stylesheet_directory() );
define( 'FL_CHILD_THEME_URL', get_stylesheet_directory_uri() );

// Classes
require_once 'classes/class-fl-child-theme.php';

// Actions
add_action( 'fl_head', 'FLChildTheme::stylesheet' );

add_action( 'fl_head', 'add_additional_og_images' );

function add_additional_og_images() {
  if( get_field('share_image') ) { ?>
   <meta property="og:image" content="<?php the_field('share_image'); ?>">
   <meta property="og:image:secure_url" content="<?php the_field('share_image'); ?>">
   
   <?php
  }
}


//top bar
 add_action( 'fl_top_bar_col1_open', 'my_custom_topbar', 2 );
 function my_custom_topbar() {
do_action('before_topbar');
 echo "<div id='language'>".do_shortcode('[google-translator]')."</div>";
 echo "<div id='social-icons'><span><a style='font-size:14px;font-weight:500;' href='https://fidelum.com/candidates/'>Candidates</a>"
 . "<a style='margin-left:20px' href='https://www.linkedin.com/company/fidelum-partners/' target='_blank'><i class='fab fa-linkedin-in'></i></a>"
         . "</div>"; 
 echo "<div id='top-search'>".do_shortcode('[bb_search]')."</div>"; 
 
 }
 
 //search short code
 function bb_search_shortcode() {
  ob_start();
  FLTheme::nav_search();
  return ob_get_clean();
}
add_shortcode( 'bb_search','bb_search_shortcode' );


 
 	// Custom Post Types
	register_post_type( 'profile',
	array(
	'labels' => array(
		'name' => __( 'Profiles' ),
		'singular_name' => __( 'Profile' ),
		'add_new' => __('Add New', 'profile'),
		'add_new_item' => __('Add New Profile'),
		'edit_item' => __('Edit Profile'),
		'new_item' => __('New Profile'),
		'all_items' => __('All Profiles'),
		'view_item' => __('View Profile'),
		'search_items' => __('Search Profiles'),
		'not_found' =>  __('No profiles found'),
		'not_found_in_trash' => __('No profiles found in Trash')
		),
		'menu_position' => 20,
		'public'=>true,
		'has_archive' => true,
		'query_var' => false,
		'exclude_from_search' => true
		)
	);
 









//youtube shortcode
function youtube_shortcode( $atts , $content = null ) {
	return '<div class="videoWrapper">'.$content.'</div>';
}
add_shortcode( 'youtube', 'youtube_shortcode' );

function image_func( $atts ) {
	$atts = shortcode_atts(
		array(
			'image_url' => 'add image url here',
			 'credit' => '',
			
			'caption' => ''
			
		), $atts, 'image' );

	
return  '<img src="' . $atts['image_url'] . '" alt="' . $atts['caption'] . '"/>' . '<p style="text-align:center; font-size:14px; line-height:1.2;">'.$atts['caption'].' - '.$atts['credit'].'</p><p style="clear:both;"></p>';
}
add_shortcode( 'image', 'image_func' );

function wpdocs_comment_form_defaults( $defaults ) {
  $defaults['label_submit'] = __( 'Post Comment' );
  return $defaults;
}
add_filter( 'comment_form_defaults', 'wpdocs_comment_form_defaults' );

function custom_remove_form_default_fields( $fields ) {
    // Unset website and email fields
    unset( $fields['email'] );
    unset( $fields['url'] );

    return $fields;
}
add_filter( 'comment_form_default_fields', 'custom_remove_form_default_fields' );



// Front end only, don't hack on the settings page
if ( ! is_admin() ) {
    // Hook in early to modify the menu
    // This is before the CSS "selected" classes are calculated
    add_filter( 'wp_get_nav_menu_items', 'replace_placeholder_nav_menu_item_with_latest_post', 10, 3 );
}

// Replaces a custom URL placeholder with the URL to the latest post
function replace_placeholder_nav_menu_item_with_latest_post( $items, $menu, $args ) {

        $key = 'http://#latestpost:';

    // Loop through the menu items looking for placeholder(s)
    foreach ( $items as $item ) {
 
        // Is this the placeholder we're looking for?
        if ( 0 === strpos( $item->url, $key ) )
        {
 
        $catname = substr( $item->url, strlen($key) );
        // Get the latest post
        $latestpost = get_posts( array(
            'posts_per_page' => 1,
                'category_name' => $catname
        ) );

        if ( empty( $latestpost ) )
            continue;

        // Replace the placeholder with the real URL
        $item->url = get_permalink( $latestpost[0]->ID );
        }
    }

    // Return the modified (or maybe unmodified) menu items array
    return $items;
}

/* Register template redirect action callback */
add_action('template_redirect', 'meks_remove_wp_archives');
 
/* Remove archives */
function meks_remove_wp_archives(){
  //If we are on category or tag or date or author archive
  if( is_category() || is_tag() || is_date() || is_author() ) {
    global $wp_query;
    $wp_query->set_404(); //set to 404 not found page
  }
}

function max_title_length( $title ) { 
        $max = 44;
    if( strlen( $title ) > $max ) {
        return substr( $title, 0, $max ). " &hellip;";
    } else {
        return $title;
    }
}

function max_title_length2( $title ) { 
        $max = 64;
    if( strlen( $title ) > $max ) {
        return substr( $title, 0, $max ). " &hellip;";
    } else {
        return $title;
    }
}

add_action( 'pre_get_posts', 'my_change_sort_order'); 
    function my_change_sort_order($query){
        if(is_post_type_archive('clients')):
         //If you wanted it for the archive of a custom post type use: is_post_type_archive( $post_type )
           //Set the order ASC or DESC
           $query->set( 'order', 'ASC' );
           //Set the orderby
           $query->set( 'orderby', 'title' );
        endif;    
    };

//    add custom post types to main query
function custom_post_type_cat_filter($query) {
  if ( !is_admin() && $query->is_main_query() ) {
    if ($query->is_category()) {
      $query->set( 'post_type', array( 'post', 'insights' ) );
    }
  }
}

add_action('pre_get_posts','custom_post_type_cat_filter');
/**
 * Register homepage widgets
 *
 */
function arphabet_widgets_init() {

	register_sidebar( array(
		'name'          => 'Home 1',
		'id'            => 'home_1',
		'before_widget' => '<div>',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );
        register_sidebar( array(
		'name'          => 'Home 2',
		'id'            => 'home_2',
		'before_widget' => '<div>',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );
         register_sidebar( array(
		'name'          => 'Home 3',
		'id'            => 'home_3',
		'before_widget' => '<div>',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );

}
add_action( 'widgets_init', 'arphabet_widgets_init' );


add_action( 'amp_init', 'xyz_amp_add_review_cpt' );
function xyz_amp_add_review_cpt() {
    add_post_type_support( 'insights', AMP_QUERY_VAR );
    add_post_type_support( 'whitepapers', AMP_QUERY_VAR );
    add_post_type_support( 'service', AMP_QUERY_VAR );
    add_post_type_support( 'clients', AMP_QUERY_VAR );
}

add_filter( 'amp_post_template_file', 'xyz_amp_set_custom_tax_meta_template', 10, 3 );

function xyz_amp_set_custom_tax_meta_template( $file, $type, $post ) {
    if ( 'meta-taxonomy' === $type ) {
        $file = '';
    }
    return $file;
}

/**
 * Register AMP Menu
 *
 */
function ea_register_amp_menu() {
  register_nav_menu( 'amp-header', 'AMP Header' );
}
add_action( 'after_setup_theme', 'ea_register_amp_menu' );
/**
 * Load header file from our theme
 *
 */
function ea_amp_header( $file, $type, $post ) {
  if( 'header-bar' == $type ) {
    $file = get_stylesheet_directory() . '/amp-templates/header-bar.php';
  }
  return $file;
}
add_filter( 'amp_post_template_file', 'ea_amp_header', 10, 3 );
/**
 * Header CSS 
 *
 */
function ea_amp_header_css() {
  // only CSS here please...
  ?>

.amp-wp-article-featured-image {
    display: none;
}
  .amp-wp-title-bar {
    background: #0f8674;
    height: 68px;
  }

  .amp-wp-title-bar a {
    color: #fff;
    text-decoration: none;
  }

  .amp-wp-title-bar a.logo {
    height: 68px;
    line-height: 68px;
  }

  .amp-wp-title-bar .nav-header {
    float: right;
    width: auto;
  }

  .amp-wp-title-bar .nav-header .mobile-open,
  .amp-wp-title-bar .nav-header .mobile-close {
    display: none;
  }

  .amp-wp-title-bar .nav-header ul {
    margin: 0;
    padding: 0;
  }

  .amp-wp-title-bar .nav-header li {
    display: block;
    list-style-type: none;
    float: left;
  }

  .amp-wp-title-bar .nav-header a {
    display: block;
    padding: 20px;
    font-family: sans-serif;
  }

  @media only screen and (max-width: 767px) {

    .amp-wp-title-bar {
      height: auto;
    }

    .amp-wp-title-bar .nav-header {
      float: none;
      overflow: hidden;
      width: 100%;
    }

    .amp-wp-title-bar .nav-header ul {
      height: 0;
    }

    .amp-wp-title-bar .nav-header:hover ul {
      height: auto;
    }

    .amp-wp-title-bar .nav-header .mobile-open {
      position: absolute;
      top: 0;
      right: 0;
      display: block;
      color: #fff;
      font-size: 18px;
      padding: 20px;
      cursor: pointer;
    }

    .amp-wp-title-bar .nav-header li {
      float: none;
    }

    .amp-wp-title-bar .nav-header a {
      padding: 10px 16px;
      text-align: center;
    }

  }


  <?php
}
add_action( 'amp_post_template_css', 'ea_amp_header_css' );



add_action( 'amp_post_template_footer', 'xyz_amp_add_footer' );

function xyz_amp_add_footer( $amp_template ) {
//   echo '<div class="copyright" style="padding:10px;text-align:center">
//            Copyright @ 2020 Fidelum Partners. All Rights Reserved.
//            </div>';
   
    echo '<div class="copyright">
            Copyright @ 2020 Fidelum Partners. All Rights Reserved.
            </div>';
    
}

add_filter( 'amp_post_template_analytics', 'xyz_amp_add_custom_analytics' );
function xyz_amp_add_custom_analytics( $analytics ) {
    if ( ! is_array( $analytics ) ) {
        $analytics = array();
    }

    // https://developers.google.com/analytics/devguides/collection/amp-analytics/
    $analytics['xyz-googleanalytics'] = array(
        'type' => 'googleanalytics',
        'attributes' => array(
            // 'data-credentials' => 'include',
        ),
        'config_data' => array(
            'vars' => array(
                'account' => "UA-43759752-1"
            ),
            'triggers' => array(
                'trackPageview' => array(
                    'on' => 'visible',
                    'request' => 'pageview',
                ),
            ),
        ),
    );

    

    return $analytics;
}

add_action( 'pre_amp_render_post', 'xyz_amp_add_custom_actions' );
function xyz_amp_add_custom_actions() {
    add_filter( 'the_content', 'xyz_amp_add_featured_image' );
}

function xyz_amp_add_featured_image( $content ) {
    if ( has_post_thumbnail() ) {
        // Just add the raw <img /> tag; our sanitizer will take care of it later.
        $image = sprintf( '<p class="xyz-featured-image">%s</p>', get_the_post_thumbnail() );
        $content = $image . $content;
    }
    return $content;
}

/**
 * Enqueue scripts and styles.
 */
function start_scripts() {
	
// 	 wp_enqueue_style( 'slick-styles', get_stylesheet_directory_uri() . '/css/slick-theme.css' );
//     	wp_enqueue_style( 'slick-css', get_stylesheet_directory_uri() . '/css/slick.css' );
//         wp_enqueue_script( 'slick-script', get_stylesheet_directory_uri() . '/js/slick.min.js', array(), '1.0.0', true );
//         wp_enqueue_script( 'custom-scripts', get_stylesheet_directory_uri() . '/js/scripts.js', array('jquery'), '', true );
        
        
}
add_action( 'wp_enqueue_scripts', 'start_scripts' );


//contact 7 forms report downloads after submitted
add_action( 'wp_footer', 'ccf7reportdownloads' );
 
function ccf7reportdownloads() {
?>
<script type="text/javascript">
document.addEventListener( 'wpcf7mailsent', function( event ) {
    if ( '3175' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=3167';
    	}
	}, false );
	
document.addEventListener( 'wpcf7mailsent', function( event ) {
    if ( '6473' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=6385';
    	}
	}, false );

document.addEventListener( 'wpcf7mailsent', function( event ) {
	if ( '2232' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2229';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2239' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2238';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2237' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2235';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2242' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2240';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2166' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2161';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2245' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2243';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2221' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2255';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2175' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2172';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2227' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2253';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2187' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2181';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2248' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2246';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2251' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2249';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2205' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2193';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '1322' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=1637';
    	}
	}, false );

 document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '4463' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=4457';
    	}
	}, false );
 
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2217' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2213';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '1004' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=190';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '1003' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/wp-content/uploads/2013/08/BuildingCustomerLoyaltyintheDigitalAge1.pdf';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '192' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=321';
    	}
	}, false );
document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '2212' == event.detail.contactFormId ) {
        location = 'https://fidelum.com/report-download/?postid=2211';
    	}
	}, false );

 document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '4099' == event.detail.contactFormId ) {
        window.open('https://fidelum.com/wp-content/uploads/2019/09/Final-Fidelum-CX-Adoption-Research-Report.pdf');
    	}
	}, false );
 
  document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '4299' == event.detail.contactFormId ) {
        window.open('https://fidelum.com/wp-content/uploads/2020/02/3.13.20-Selected-Findings-AI-Readiness-Research-Report.pdf');
    	}
	}, false );
  
    document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '4814' == event.detail.contactFormId ) {
        window.open('https://fidelum.com/wp-content/uploads/2021/12/Social-Perception-of-Brands-Warmth-Competence-Define-Brands-Companies.pdf');
    	}
	}, false );
    
        document.addEventListener( 'wpcf7mailsent', function( event ) {	
	if ( '4885' == event.detail.contactFormId ) {
        window.open('https://fidelum.com/wp-content/uploads/2022/01/Fardapaper-Building-a-human-brand-Brand-anthropomorphism-unravelled.pdf');
    	}
	}, false );
	
</script>
<?php
}




/**
 * Shared org tab bar used on Group landing + Partners pages.
 * Group: Group → Partners → Health
 * Partners: Group → Partners → Health → Human Brand
 */
function fidelum_org_tabs_active() {
	if (function_exists('fidelum_is_partners_host') && fidelum_is_partners_host()) {
		return 'partners';
	}
	$host = isset($_SERVER['HTTP_HOST']) ? strtolower(wp_unslash($_SERVER['HTTP_HOST'])) : '';
	$host = preg_replace('/:\d+$/', '', $host);
	if (strpos($host, 'fidelumhealth') !== false) {
		return 'health';
	}
	return 'group';
}

function fidelum_render_org_tabs() {
	$active = fidelum_org_tabs_active();
	$show_human_brand = ($active === 'partners');
	$group_url = 'https://fidelum.com/';
	// Always use the public Partners domain in production so the tab never
	// points at fidelum.com (Group) via stale BB header markup / home_url.
	$partners_url = (function_exists('fidelum_is_local_env') && fidelum_is_local_env() && function_exists('fidelum_partners_home_url'))
		? fidelum_partners_home_url()
		: 'https://fidelumpartners.com/';
	$health_url = 'https://fidelumhealth.com/';
	$human_url = 'https://thehumanbrand.com/';
	$g_cls = 'tabbed-btn fidelumgroup tabbed-link-tracking' . ($active === 'group' ? ' active' : '');
	$p_cls = 'tabbed-btn fidelumpartners tabbed-link-tracking' . ($active === 'partners' ? ' active' : '');
	$h_cls = 'tabbed-btn fidelumhealth tabbed-link-tracking' . ($active === 'health' ? ' active' : '');
	$b_cls = 'tabbed-btn humanbrand tabbed-link-tracking';
	$g_cur = $active === 'group' ? ' aria-current="page"' : '';
	$p_cur = $active === 'partners' ? ' aria-current="page"' : '';
	$h_cur = $active === 'health' ? ' aria-current="page"' : '';
	$tabs = '<a href="' . esc_url($group_url) . '" class="' . esc_attr($g_cls) . '"' . $g_cur . '></a>'
		. '<a href="' . esc_url($partners_url) . '" class="' . esc_attr($p_cls) . '"' . $p_cur . '></a>'
		. '<a href="' . esc_url($health_url) . '" class="' . esc_attr($h_cls) . '" data-vars-ga-category="FH-Click-Trigger"' . $h_cur . '></a>';
	if ($show_human_brand) {
		$tabs .= '<a href="' . esc_url($human_url) . '" class="' . esc_attr($b_cls) . '" data-vars-ga-category="HB-Click-Trigger"></a>';
	}
	// Compact markup avoids wpautop inserting <br> between tabs.
	echo '<div id="tabbed-navigation"><div class="container"><div class="tab-menu">'
		. $tabs
		. '</div><div class="contact-information"><p>Call us, we can help: <a href="tel:+16109944000">610-994-4000</a><span class="bullet-point-sep"></span><a target="_blank" rel="noopener noreferrer" href="https://www.linkedin.com/company/fidelum-partners/"><i class="fa-brands fa-linkedin fp-social-icons"></i></a></p></div></div></div>';
}

/**
 * Partners still uses a Beaver Builder header HTML module with the OLD tab strip:
 * Partners → http://fidelum.com/ (now Group), Health, Human Brand — no Group tab.
 * Swap that block for the shared org tab bar on the Partners host.
 */
function fidelum_partners_replace_legacy_tabs($html) {
	if (!is_string($html) || $html === '' || strpos($html, 'id="tabbed-navigation"') === false) {
		return $html;
	}
	if (!function_exists('fidelum_is_partners_host') || !fidelum_is_partners_host()) {
		return $html;
	}
	// Group landing already prints the correct bar via page-group-landing.php.
	if (is_page_template('page-group-landing.php')) {
		return $html;
	}

	ob_start();
	fidelum_render_org_tabs();
	$replacement = ob_get_clean();

	$replaced = preg_replace(
		'#<div id="tabbed-navigation">[\s\S]*?</style>\s*</div>#',
		$replacement,
		$html,
		1,
		$count
	);
	if (!$count || !is_string($replaced)) {
		return $html;
	}

	// Header logo still linked to www.fidelum.com in BB — keep it on Partners.
	$partners_home = 'https://fidelumpartners.com/';
	$replaced = preg_replace(
		'#href="https?://(?:www\.)?fidelum\.com/?"(\s[^>]*>\s*<img[^>]*(?:fidelum-partners-logo|alt="Fidelum Partners"))#i',
		'href="' . esc_url($partners_home) . '"$1',
		$replaced
	);

	return is_string($replaced) ? $replaced : $html;
}

add_action('template_redirect', function () {
	if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return;
	}
	if (!function_exists('fidelum_is_partners_host') || !fidelum_is_partners_host()) {
		return;
	}
	ob_start('fidelum_partners_replace_legacy_tabs');
}, 0);

function fl_tabbed_section_styles() {
	$tab_uploads = trailingslashit( content_url( 'uploads/2023/11' ) );
	$group_dsk = esc_url( $tab_uploads . 'group-dsk.svg?v=14' );
	$group_dsk_hover = esc_url( $tab_uploads . 'group-dsk-hover.svg?v=14' );
	$group_mob = esc_url( $tab_uploads . 'group-mob.svg?v=14' );
	$group_mob_hover = esc_url( $tab_uploads . 'group-mob-hover.svg?v=14' );
?>
<style>
/* Tabbed Navigation topbar — Group / Partners / Health */
#tabbed-navigation {
	background-color: #E6E6E6;
	padding-top: 0.25rem;
	z-index: 999;
}

#tabbed-navigation .container {
	display: flex;
	flex-wrap: wrap;
	align-items: flex-end;
}

#tabbed-navigation .container .tab-menu {
	display: flex;
}

#tabbed-navigation .container .tab-menu .tabbed-btn {
	display: block;
	text-decoration: none;
	cursor: pointer;
	background-size: contain;
	background-repeat: no-repeat;
	background-position: center bottom;
}

/** FIDELUM GROUP */
#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumgroup {
	width: 185px;
	height: 36px;
	background-image: url('<?php echo $group_dsk; ?>');
}
#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumgroup:hover,
#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumgroup.active {
	background-image: url('<?php echo $group_dsk_hover; ?>');
}
@media screen and (max-width: 768px) {
	#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumgroup {
		width: 140px;
		height: 30px;
		background-image: url('<?php echo $group_mob; ?>');
	}
	#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumgroup:hover,
	#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumgroup.active {
		background-image: url('<?php echo $group_mob_hover; ?>');
	}
}

/** FIDELUM PARTNERS */
#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumpartners {
	width: 181px;
	height: 36px;
	background-image: url('https://fidelum.com/wp-content/uploads/2023/11/partners-dsk.svg');
}
#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumpartners:hover,
#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumpartners.active {
	background-image: url('https://fidelum.com/wp-content/uploads/2023/11/partners-dsk-hover.svg');
}
@media screen and (max-width: 768px) {
	#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumpartners {
		width: 127px;
		height: 30px;
		background-image: url('https://fidelum.com/wp-content/uploads/2023/11/partners-mob.svg');
	}
	#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumpartners:hover,
	#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumpartners.active {
		background-image: url('https://fidelum.com/wp-content/uploads/2023/11/partners-mob-hover.svg');
	}
}

/** FIDELUM HEALTH */
#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumhealth {
	width: 163px;
	height: 36px;
	background-image: url('https://fidelum.com/wp-content/uploads/2023/11/health-dsk.svg');
}
#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumhealth:hover,
#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumhealth.active {
	background-image: url('https://fidelum.com/wp-content/uploads/2023/11/health-dsk-hover.svg');
}
@media screen and (max-width: 768px) {
	#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumhealth {
		width: 113px;
		height: 30px;
		background-image: url('https://fidelum.com/wp-content/uploads/2023/11/health-mob.svg');
	}
	#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumhealth:hover,
	#tabbed-navigation .container .tab-menu .tabbed-btn.fidelumhealth.active {
		background-image: url('https://fidelum.com/wp-content/uploads/2023/11/health-mob-hover.svg');
	}
}

/** HUMAN BRAND (Partners pages only) */
#tabbed-navigation .container .tab-menu .tabbed-btn.humanbrand {
	width: 183px;
	height: 36px;
	background-image: url('https://fidelum.com/wp-content/uploads/2023/11/human-dsk.svg');
}
#tabbed-navigation .container .tab-menu .tabbed-btn.humanbrand:hover,
#tabbed-navigation .container .tab-menu .tabbed-btn.humanbrand.active {
	background-image: url('https://fidelum.com/wp-content/uploads/2023/11/human-dsk-hover.svg');
}
@media screen and (max-width: 768px) {
	#tabbed-navigation .container .tab-menu .tabbed-btn.humanbrand {
		width: 128px;
		height: 30px;
		background-image: url('https://fidelum.com/wp-content/uploads/2023/11/human-mob.svg');
	}
	#tabbed-navigation .container .tab-menu .tabbed-btn.humanbrand:hover,
	#tabbed-navigation .container .tab-menu .tabbed-btn.humanbrand.active {
		background-image: url('https://fidelum.com/wp-content/uploads/2023/11/human-mob-hover.svg');
	}
}

#tabbed-navigation .container .tab-menu .tabbed-btn,
#tabbed-navigation .container .contact-information p,
#tabbed-navigation .container .contact-information p a {
	font-size: 14px;
	font-weight: 400;
	font-family: "Helvetica", sans-serif;
}

#tabbed-navigation .container .contact-information {
	margin-left: auto;
}

#tabbed-navigation .container .contact-information p {
	color: #333333;
	padding: 0.5rem 0;
	margin: 0;
}

#tabbed-navigation .container .contact-information p a {
	color: #333333;
	cursor: pointer;
}

#tabbed-navigation .container .contact-information p .bullet-point-sep {
	background-color: #333333;
	display: inline-block;
	width: 4px;
	height: 4px;
	border-radius: 100px;
	margin: 0.25rem 1rem;
}

@media screen and (max-width: 768px) {
	#tabbed-navigation .container {
		justify-content: center;
		padding: 0;
		min-width: 100%;
	}
	#tabbed-navigation .container .tab-menu,
	#tabbed-navigation .container .contact-information {
		width: 100%;
	}
	#tabbed-navigation .container .tab-menu {
		order: 1;
		display: flex;
		justify-content: center;
	}
	#tabbed-navigation .container .contact-information {
		margin: auto;
		order: 2;
		background-color: white;
	}
	#tabbed-navigation .container .contact-information p {
		text-align: center;
		border-top: 1px solid #D3D3D3;
		border-bottom: 1px solid #D3D3D3;
	}
}

.tabbed-fixed {
	position: fixed;
	top: 0;
	width: 100%;
	z-index: 1000;
}
.gradient-bg {
	background: transparent;
}
.fp-social-icons {
	font-size: 20px;
	display: inline-block;
	margin-left: 5px;
}
.fp-social-icons:hover {
	color: #085B4D;
}
</style>
<?php
}
add_action( 'wp_head', 'fl_tabbed_section_styles' );

/**
 * Keep sibling Fidelum brand domains in the same tab
 * (overrides "Open external links in a new window" plugin).
 */
function fidelum_sibling_domains_same_tab() {
	?>
<script>
(function () {
	var siblings = ['fidelum.com', 'fidelumpartners.com', 'fidelumhealth.com', 'thehumanbrand.com'];
	function isSibling(href) {
		try {
			var host = (new URL(href, window.location.href)).hostname.replace(/^www\./, '');
			return siblings.some(function (d) { return host === d || host.endsWith('.' + d); });
		} catch (e) { return false; }
	}
	function scrub(root) {
		(root || document).querySelectorAll('a[href]').forEach(function (a) {
			if (!isSibling(a.href)) return;
			a.removeAttribute('target');
			var oc = a.getAttribute('onclick') || '';
			if (/window\.open/i.test(oc)) {
				a.removeAttribute('onclick');
			}
		});
	}
	scrub(document);
	document.addEventListener('DOMContentLoaded', function () { scrub(document); });
	window.addEventListener('load', function () { scrub(document); });
	setTimeout(function () { scrub(document); }, 500);
})();
</script>
	<?php
}
add_action( 'wp_footer', 'fidelum_sibling_domains_same_tab', 99 );

function enqueue_slick_scripts() {
    wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
    wp_enqueue_style('slick-theme-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css');
    wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '', true);
}
add_action('wp_enqueue_scripts', 'enqueue_slick_scripts');

function about_slider() {

    $args = array(  
        'post_type' => 'aboutslides',
        'post_status' => 'publish',
        'posts_per_page' => -1, 
        'orderby' => 'date',
        'order'   => 'ASC',
        
    );

    $loop = new WP_Query( $args ); 
        
    while ( $loop->have_posts() ) : $loop->the_post(); 
        
        $slideimg = "<img src='" . get_the_post_thumbnail_url() . "' />";
        $slidetitle = "<h3>" . get_the_title() . "</h3>";
        $slidetext = "<p class='slide-content' style='margin-top:30px'>" . get_the_content() . "</p>";
        $title = "<p>" . get_field( "about_slide_title" ) . "</p>";
		$arrowPrev = '<span class="slick-prev slick-arrow"></span>';
		$arrowNext = '<span class="slick-next slick-arrow"></span>';
		$arrows = "<div class='mobile-arrows'></div>";
      




        $slidecontent .= '<div><div>' . '<div class="left">' . $slideimg . '</div>' . '<div class="right right-content-box">' . $arrows . '<span style="font-size:16px">OUR TEAM</span>' . $slidetitle . $title . $slidetext . '</div></div></div>';
    endwhile;



    wp_reset_postdata(); 


    $slides = '<div class="about-slider slider-wrapper about-slider">' . $slidecontent . '</div>';

    return $slides;



}

add_shortcode('about_slider', 'about_slider');

function impact_slider() {

    $args = array(  
        'post_type' => 'impactstories',
        'post_status' => 'publish',
        'posts_per_page' => -1, 
        'orderby' => 'date',
        'order'   => 'ASC',
        
    );

    $loop = new WP_Query( $args ); 
        
    while ( $loop->have_posts() ) : $loop->the_post(); 
        
        $slideimg = "<img src='" . get_the_post_thumbnail_url() . "' />";
        $slidetitle = "<h3>" . get_the_title() . "</h3>";
        $slidetext = "<p class='slide-content' style='margin-top:30px'>" . get_the_content() . "</p>";
      	$impact_btn = esc_url('https://fidelum.com/insights/life-lessons-christmas-miracle/');




        $slidecontent .= '<div><div>' . '<div class="left">' . $slideimg . '</div>' . '<div class="right">' . $slidetitle . $title . $slidetext . '<a href="' . $impact_btn . '"><button class="slider-learn-more">View Full Story</button></a>' . '</div></div></div>';
    endwhile;



    wp_reset_postdata(); 


    $slides = '<div class="about-slider slider-wrapper impact-slider">' . $slidecontent . '</div>';

    return $slides;



}

add_shortcode('impact_slider', 'impact_slider');


function testimonial_slider() {

    $args = array(  
        'post_type' => 'clients',
        'post_status' => 'publish',
        'posts_per_page' => -1, 
        'orderby' => 'date',
        'order'   => 'DESC',
		'tax_query'      => array(
            array(
                'taxonomy' => 'category',
                'field'    => 'slug',
                'terms'    => array('featured-testimonial'),  // Categories to include
                'operator' => 'IN',
            ),
        ),
        
    );

    $loop = new WP_Query( $args ); 
        
    while ( $loop->have_posts() ) : $loop->the_post(); 
        
        $slideimg = "<img style='object-fit: contain;' src='" . get_the_post_thumbnail_url() . "' />";
        $slidetitle = "<h3>" . get_the_title() . "</h3>";
        $slidetext = "<p class='slide-content' style='margin-top:30px'>" . get_the_content() . "</p>";
		$testimonial_name = '<p style="font-style: italic;"> -' . get_field( 'testimonial_name' ) . '</p>';
      




        $slidecontent .= '<div><div>' . '<div class="left">' . $slideimg . '</div>' . '<div class="right">' . $slidetext . $testimonial_name . '<a href="' . get_the_permalink() . '"><button class="slider-learn-more">Learn More</button></a></div></div></div>';
    endwhile;



    wp_reset_postdata(); 


    $slides = '<div class="about-slider slider-wrapper testimonial-slider">' . $slidecontent . '</div>';

    return $slides;



}

add_shortcode('testimonial_slider', 'testimonial_slider');


function success_slider() {

    $args = array(  
        'post_type' => 'success_stories',
        'post_status' => 'publish',
        'posts_per_page' => -1, 
        'orderby' => 'date',
        'order'   => 'ASC',
        
    );

    $loop = new WP_Query( $args ); 
        
    while ( $loop->have_posts() ) : $loop->the_post(); 
        
        $slideimg = "<img src='" . get_the_post_thumbnail_url() . "' />";
        $slidetitle = "<h3 style='font-size: 30px; color: #085b4d;'>" . get_the_title() . "</h3>";
        $slidetext = "<p class='slide-content' style='margin-top:30px'>" . get_the_content() . "</p>";
		$success_btn = get_permalink();
      




        $slidecontent .= '<div><div>' . '<div class="left">' . $slideimg . '</div>' . '<div class="right">' . $slidetitle . $slidetext . '<a href="' . $success_btn . '"><button class="slider-learn-more">Learn More</button></a></div></div></div>';
    endwhile;



    wp_reset_postdata(); 


    $slides = '<div class="about-slider slider-wrapper success-slider">' . $slidecontent . '</div>';

    return $slides;



}

add_shortcode('success_slider', 'success_slider');


/**
 * Evidence Slider
 */

function evidence_slider() {

    $args = array(  
        'post_type' => 'evidence_slides',
        'post_status' => 'publish',
        'posts_per_page' => -1, 
        'orderby' => 'date',
        'order'   => 'ASC',
        
    );

    $loop = new WP_Query( $args ); 
        
    while ( $loop->have_posts() ) : $loop->the_post(); 
        
        $slideimg = "<img style='object-fit: contain;' src='" . get_the_post_thumbnail_url() . "' />";
        $slidetitle = "<h3>" . get_the_title() . "</h3>";
        $slidetext = "<p class='slide-content' style='margin-top:30px'>" . get_the_content() . "</p>";
		$evidence_btn = esc_url( get_field('evidence_learn_more_url') );
      



		if ($evidence_slide) {
			$slidecontent .= '<div><div>' . '<div class="left">' . $slideimg . '</div>' . '<div class="right">' . $slidetitle . $slidetext . '<a href="' . $evidence_btn . '"><button class="slider-learn-more">Learn More</button></a></div></div></div>';
		} else {
			$slidecontent .= '<div><div>' . '<div class="left">' . $slideimg . '</div>' . '<div class="right">' . $slidetitle . $slidetext . '</div></div></div>';
		}
        
    endwhile;



    wp_reset_postdata(); 


    $slides = '<div class="about-slider slider-wrapper evidence-slider">' . $slidecontent . '</div>';

    return $slides;



}

add_shortcode('evidence_slider', 'evidence_slider');


/**
 * HOMEPAGE TESTIMONIAL SLIDER
 */

function homepage_testimonial_slider() {

    $args = array(  
        'post_type' => 'clients',
        'post_status' => 'publish',
        'posts_per_page' => -1, 
        'orderby' => 'date',
        'order'   => 'DESC',
		'tax_query'      => array(
            array(
                'taxonomy' => 'category',
                'field'    => 'slug',
                'terms'    => array('homepage-testimonials'),  // Categories to include
                'operator' => 'IN',
            ),
        ),
        
    );

    $loop = new WP_Query( $args ); 
        
    while ( $loop->have_posts() ) : $loop->the_post(); 
        
        $slideimg = "<img style='object-fit: contain;' src='" . get_the_post_thumbnail_url() . "' />";
        $slidetitle = "<h3>" . get_the_title() . "</h3>";
        $slidetext = "<p class='slide-content' style='margin-top:30px'>" . get_the_content() . "</p>";
		$testimonial_name = '<p style="font-style: italic;"> -' . get_field( 'testimonial_name' ) . '</p>';
      




        $slidecontent .= '<div><div>' . '<div class="left">' . $slideimg . '</div>' . '<div class="right">' . $slidetext . $testimonial_name . '<a href="' . get_home_url() . '/testimonials' . '"><button class="slider-learn-more">Learn More</button></a></div></div></div>';
    endwhile;



    wp_reset_postdata(); 


    $slides = '<div class="about-slider slider-wrapper homepage-slider">' . $slidecontent . '</div>';

    return $slides;



}

add_shortcode('homepage_slider', 'homepage_testimonial_slider');

/**
 * Remove date shown if post is older than one year.
 */
function custom_modify_post_content($content) {
    if (is_single()) {
        $post_date = get_the_date('Y-m-d', get_the_ID());
        $one_year_ago = date('Y-m-d', strtotime('-1 year'));

        // Check if the post date is older than one year
        if (strtotime($post_date) >= strtotime($one_year_ago)) {
            // Display the post date
            $content .= '<div class="post-date">' . get_the_date() . '</div>';
        }
    }

    return $content;
}

add_filter('the_content', 'custom_modify_post_content');

/**
 * Fidelum Group / Partners domain routing.
 *
 * Production:
 * - fidelum.com → Group landing as homepage
 * - fidelumpartners.com → current Partners homepage
 * - Other fidelum.com/* URLs stay on this WordPress site unchanged
 *
 * Local preview:
 * - localhost / fidelum.local → Group landing
 * - ?fg_partners=1 or fidelumpartners.local → Partners homepage
 */
function fidelum_request_host() {
	$host = isset($_SERVER['HTTP_HOST']) ? strtolower(wp_unslash($_SERVER['HTTP_HOST'])) : '';
	return preg_replace('/:\d+$/', '', $host);
}

function fidelum_is_local_env() {
	$host = fidelum_request_host();
	$port = isset($_SERVER['SERVER_PORT']) ? (int) $_SERVER['SERVER_PORT'] : 0;
	return $host === 'localhost'
		|| $host === '127.0.0.1'
		|| substr($host, -6) === '.local'
		|| $port === 10008;
}

function fidelum_is_partners_host() {
	$host = fidelum_request_host();
	if (isset($_GET['fg_partners']) && $_GET['fg_partners'] === '1') {
		return true;
	}
	return $host === 'fidelumpartners.com'
		|| $host === 'www.fidelumpartners.com'
		|| $host === 'fidelumpartners.local'
		|| $host === 'www.fidelumpartners.local';
}

function fidelum_is_group_host() {
	if (fidelum_is_partners_host()) {
		return false;
	}
	if (isset($_GET['fg_preview']) && $_GET['fg_preview'] === '1') {
		return true;
	}
	$host = fidelum_request_host();
	if ($host === 'localhost' || $host === '127.0.0.1') {
		return true;
	}
	return $host === 'fidelum.com'
		|| $host === 'www.fidelum.com'
		|| $host === 'fidelum.local'
		|| $host === 'www.fidelum.local';
}

function fidelum_group_landing_page_id() {
	$page = get_page_by_path('fidelum-group');
	return $page ? (int) $page->ID : 0;
}

/**
 * Absolute Partners homepage URL for links from the Group landing.
 */
function fidelum_partners_home_url() {
	if (fidelum_is_partners_host() && empty($_GET['fg_partners'])) {
		return home_url('/');
	}
	if (fidelum_is_local_env()) {
		$host = fidelum_request_host();
		if ($host === 'fidelumpartners.local' || $host === 'www.fidelumpartners.local') {
			return (is_ssl() ? 'https://' : 'http://') . $host . '/';
		}
		// Local single-host preview of Partners.
		return home_url('/?fg_partners=1');
	}
	return 'https://fidelumpartners.com/';
}

/**
 * When browsing on the Partners domain, treat that host as WP "home"
 * so menus/canonicals stay on fidelumpartners.com for this request.
 */
add_filter('pre_option_home', function ($value) {
	if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return $value;
	}
	if (!fidelum_is_partners_host() || (isset($_GET['fg_partners']) && $_GET['fg_partners'] === '1')) {
		return $value;
	}
	$scheme = is_ssl() ? 'https://' : 'http://';
	return $scheme . fidelum_request_host();
});

/**
 * Stop WordPress from forcing Partners-domain requests back to fidelum.com.
 */
add_filter('redirect_canonical', function ($redirect_url, $requested_url) {
	if (!fidelum_is_partners_host()) {
		return $redirect_url;
	}
	if (empty($redirect_url) || empty($requested_url)) {
		return $redirect_url;
	}
	$req_host = wp_parse_url($requested_url, PHP_URL_HOST);
	$red_host = wp_parse_url($redirect_url, PHP_URL_HOST);
	if ($req_host && $red_host && strtolower($req_host) !== strtolower($red_host)) {
		return false;
	}
	return $redirect_url;
}, 10, 2);

/**
 * Yoast still emits fidelum.com canonicals; rewrite them on the Partners host.
 */
function fidelum_partners_rewrite_public_url($url) {
	if (!fidelum_is_partners_host() || empty($url) || !is_string($url)) {
		return $url;
	}
	$host = fidelum_request_host();
	$scheme = is_ssl() ? 'https' : 'http';
	return preg_replace('#^https?://(?:www\.)?fidelum\.com#i', $scheme . '://' . $host, $url);
}
add_filter('wpseo_canonical', 'fidelum_partners_rewrite_public_url');
add_filter('wpseo_opengraph_url', 'fidelum_partners_rewrite_public_url');
add_filter('wpseo_schema_graph', function ($graph) {
	if (!fidelum_is_partners_host() || !is_array($graph)) {
		return $graph;
	}
	$encoded = wp_json_encode($graph);
	if (!$encoded) {
		return $graph;
	}
	$host = fidelum_request_host();
	$scheme = is_ssl() ? 'https' : 'http';
	$encoded = preg_replace('#https?://(?:www\.)?fidelum\.com#i', $scheme . '://' . $host, $encoded);
	$decoded = json_decode($encoded, true);
	return is_array($decoded) ? $decoded : $graph;
});

add_filter('pre_option_page_on_front', function ($value) {
	if (is_admin()) {
		return $value;
	}
	if (fidelum_is_partners_host()) {
		return $value; // keep Partners homepage (current page_on_front)
	}
	if (fidelum_is_group_host()) {
		$group_id = fidelum_group_landing_page_id();
		if ($group_id) {
			return (string) $group_id;
		}
	}
	return $value;
});

add_filter('template_include', function ($template) {
	if (is_page_template('page-group-landing.php')) {
		return get_stylesheet_directory() . '/page-group-landing.php';
	}
	// Partners contact: Calendly booking layout (same flow as Fidelum Health /contact/).
	if (is_page('contact-us') || is_page_template('page-contact-us.php')) {
		$contact = get_stylesheet_directory() . '/page-contact-us.php';
		if (file_exists($contact)) {
			return $contact;
		}
	}
	return $template;
}, 99);

add_action('wp_enqueue_scripts', function () {
	if (!is_page_template('page-group-landing.php') && !(is_front_page() && function_exists('fidelum_is_group_host') && fidelum_is_group_host())) {
		return;
	}
	// Keep Group landing self-contained; dequeue heavy theme chrome where safe.
	$dequeue_styles = array(
		'fl-automator-skin',
		'fl-child-theme',
		'fl-theme-builder',
		'jquery-magnificpopup',
		'font-awesome',
		'font-awesome-5',
		'foundation-icons',
	);
	foreach ($dequeue_styles as $handle) {
		wp_dequeue_style($handle);
		wp_deregister_style($handle);
	}
}, 100);

add_action('wp_print_scripts', function () {
	$is_group_landing = is_page_template('page-group-landing.php')
		|| (is_front_page() && function_exists('fidelum_is_group_host') && fidelum_is_group_host() && empty($_GET['fg_partners']));
	/*
	 * CF7 reCAPTCHA site key is registered for fidelum.com, not fidelumpartners.com.
	 * Loading it on Partners shows "ERROR for site owner: Invalid domain for site key".
	 * Contact-us uses Calendly (no CF7 form), so dequeue there / on Partners host.
	 */
	$is_partners_host = function_exists('fidelum_is_partners_host') && fidelum_is_partners_host();
	$is_partners_contact = is_page('contact-us') || is_page_template('page-contact-us.php');

	if (!$is_group_landing && !$is_partners_host && !$is_partners_contact) {
		return;
	}
	wp_dequeue_script('google-recaptcha');
	wp_dequeue_script('wpcf7-recaptcha');
	wp_dequeue_script('google-invisible-recaptcha');
}, 100);

add_filter('document_title_parts', function ($parts) {
	if (is_page_template('page-group-landing.php') || (is_front_page() && function_exists('fidelum_is_group_host') && fidelum_is_group_host() && empty($_GET['fg_partners']))) {
		return array('title' => 'Fidelum Group');
	}
	return $parts;
});

add_filter('pre_get_document_title', function ($title) {
	if (is_page_template('page-group-landing.php') || (is_front_page() && function_exists('fidelum_is_group_host') && fidelum_is_group_host() && empty($_GET['fg_partners']))) {
		return 'Fidelum Group';
	}
	return $title;
});

//Reply-To: speaking@fidelum.com
//Bcc: chris@fidelum.com
//on_sent_ok: "window.open('http://fidelum.com/report-download/?postid=3167');"