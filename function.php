<?php

//-------Custom Js file----------------
function mycustomscript_enqueue() {
wp_enqueue_script('gsapjs', '//cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', ['jquery'], '3.12.5', true);
wp_enqueue_script('gsapscrolltriggerjs', '//cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', ['jquery'], '3.12.5', true);
wp_enqueue_script('lenisjs', '//cdn.jsdelivr.net/gh/studio-freight/lenis@1.0.23/bundled/lenis.min.js', ['jquery'], '1.0.23', true);

//wp_enqueue_style( 'owl-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css',[], '2.3.4');
//wp_enqueue_style( 'owl-theme-default', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.css', ['owl-carousel'],'2.3.4' );
//wp_enqueue_script('owl-carousel',    'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js',   array( 'jquery' ), '', true  );


wp_enqueue_script( 'custom-scripts', get_stylesheet_directory_uri() . '/script.js'.'?var='.rand(1, 10), array( 'jquery' ), '', true);
wp_enqueue_style('hello-elementor-child-style',	get_stylesheet_directory_uri() . '/style.css',	['hello-elementor-theme-style',], rand(1, 10));
wp_enqueue_style( 'custom-style', get_stylesheet_directory_uri() . '/style2.css', '1.0.0');

}
add_action( 'wp_enqueue_scripts', 'mycustomscript_enqueue' );
//-----------------------


//Below codes helps to create a dynamic copyrights line footer
function year_shortcode() {
$year = date('Y');
return $year;
}
add_shortcode('year', 'year_shortcode');

function site_title_shortcode() {
$site_title = get_bloginfo( 'name' );
$site_url = site_url();
$title_url = '<a href="'.$site_url.'" style="font-size: 15px; color: #fff;">'.$site_title.'</a>';
return $title_url;
}
add_shortcode('site_title', 'site_title_shortcode');
//-----------------------------------

// Show \ Hide page title (default: show)
add_filter( 'hello_elementor_page_title', '__return_false' );



//** ------- this place is code-house for your reference.
//** ------- Do not just copy paste, understand, modify as per your requirement & contribute if possible
//** ------- Happy coding

// wp security measures **** DO NOT REMOVE ANYTHING BELOW ***** //
remove_action('wp_head', 'wp_generator');

//Know more about this "xmlrpc_enabled" https://www.hostinger.in/tutorials/xmlrpc-wordpress
add_filter( 'xmlrpc_enabled', '__return_false' );
// wp security measures **** DO NOT REMOVE ANYTHING ABOVE ***** //



//---------enable support for svg-----------//
function cc_mime_types($mimes) {
$mimes['svg'] = 'image/svg+xml';
return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');
/*-------------------------------------------*/ 

// Disable rest API access for unauthorized user
add_action('rest_api_init', function() {
if (!is_user_logged_in() || !current_user_can('administrator')) {
wp_die('Forbidden', '403 Forbidden', array('response' => 403));
}
}, 10);
/*----------------------------------------------------*/

function custom_hello_elementor_viewport_content() {
return 'width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no';
}
add_filter( 'hello_elementor_viewport_content', 'custom_hello_elementor_viewport_content' );



function remove_auto_sizes_css_fix($add_auto_sizes) {return false;}
add_filter('wp_img_tag_add_auto_sizes', 'remove_auto_sizes_css_fix');

//** -------
//** -------
//** -------
//** -------
