<?php

/**
 * Add theme support
 */

add_theme_support( 'post-thumbnails' ); 
add_theme_support( 'menu' ); 

/**
 * Adding excerpt more
 */

function new_excerpt_more( $more ) {
    return '';
}
add_filter('excerpt_more', 'new_excerpt_more');


// Changing excerpt length

function new_excerpt_length($length) {
return 10;
}
add_filter('excerpt_length', 'new_excerpt_length');


/**
 * Adding svg extension
 */

function my_myme_types($mime_types){
    $mime_types['svg'] = 'image/svg+xml'; //Adding svg extension
    $mime_types['psd'] = 'image/vnd.adobe.photoshop'; //Adding photoshop files
    return $mime_types;
}
add_filter('upload_mimes', 'my_myme_types', 1, 1);


/**
 * Add option page in theme ACF
 */

if( function_exists('acf_add_options_page') ) {
    
    acf_add_options_page(array(
        'page_title'    => 'Footer',
        'menu_title'    => 'Footer editor',
        'menu_slug'     => 'footer',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));

    acf_add_options_page(array(
        'page_title'    => 'Header',
        'menu_title'    => 'Header editor',
        'menu_slug'     => 'header',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));

     acf_add_options_page(array(
        'page_title'    => '404',
        'menu_title'    => '404 editor',
        'menu_slug'     => '404',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));

}




/**
 * Register nav menu
 */

function register_my_menus() {
  register_nav_menus(
    array(
        'primary-menu' => __( 'Main menu' ),
        'mobile-menu' => __( 'Mobile menu' ),
        'footer-menu-1' => __( 'Footer Menu 1' ),
        'footer-menu-2' => __( 'Footer Menu 2' ),
        'footer-menu-3' => __( 'Footer Menu 3' ),
        'footer-menu-4' => __( 'Footer Menu 4' ),    
        'footer-menu-5' => __( 'Footer Menu 5' ),
        'footer-menu-6' => __( 'Footer Menu 6' ),
        'footer-menu-7' => __( 'Footer Menu 7' )
         )
  );
}
add_action( 'init', 'register_my_menus' );



/**
 * Proper way to enqueue scripts and styles
 */

function style_int_scripts() {
    
    wp_enqueue_style( 'vendors', get_template_directory_uri() . '/css/vendors.min.css');
    wp_enqueue_style( 'style', get_template_directory_uri() . '/css/style.css');
    wp_enqueue_style( 'responsive', get_template_directory_uri() . '/css/responsive.css');
    wp_enqueue_style( 'icon', get_template_directory_uri() . '/css/icon.min.css');
    wp_enqueue_style( 'data', get_template_directory_uri() . '/demos/data-analysis/data-analysis.css');
}
add_action( 'wp_enqueue_scripts', 'style_int_scripts' );

/**
 * Proper way to enqueue scripts and styles
 */

function script_int_scripts() {
    
    wp_deregister_script('jquery');
    wp_enqueue_script( 'jquery-js', get_template_directory_uri() . '/js/jquery.js', array(), '', true );
    wp_enqueue_script( 'vendors-js', get_template_directory_uri() . '/js/vendors.min.js', array('jquery-js'), '', true );
    wp_enqueue_script( 'main', get_template_directory_uri() . '/js/main.js', array('jquery-js'), '', true );
    wp_enqueue_script( 'cookie', get_template_directory_uri() . '/js/cookies.js', array('jquery-js'), '', true ); 
    
}
add_action( 'wp_enqueue_scripts', 'script_int_scripts' );


function create_widget($name, $id, $description ) {

    register_sidebar(
        array(
            'name' => __($name),
            'id' => $id,
            'description' => __($description),
            'before_widget' => '<div class="widget">',
            'after_widget' => '</div>',
            'before_title' => '<h4>',
            'after_title' => '</h4>'
            )
);

}
create_widget('Blog', 'blog', 'Display in blog page');

function add_menuclass($ulclass) {
   return preg_replace('/<a /', '<a class="nav-link"', $ulclass);
}
add_filter('wp_nav_menu','add_menuclass');

/**
 * Add pagination
 */


function wp_bs_pagination($pages = '', $range = 4) 
{  
     $showitems = ($range * 2) + 1;  
     global $paged;
     if(empty($paged)) $paged = 1;
     if($pages == '')
     {
      global $query; 
      $pages = $query->max_num_pages;
         if(!$pages)
         {
             $pages = 1;
         }
     }   
     if(1 != $pages)
     {
        echo '<div class="text-center">'; 
      
        echo '<nav><ul class="pagination"><li class="disabled hidden-xs"><span><span aria-hidden="true">Page '.$paged.' / '.$pages.'</span></span></li>';
         if($paged > 2 && $paged > $range+1 && $showitems < $pages) echo "<li><a href='".get_pagenum_link(1)."' aria-label='First'>&laquo;<span class='hidden-xs'> </span></a></li>";
         if($paged > 1 && $showitems < $pages) echo "<li><a href='".get_pagenum_link($paged - 1)."' aria-label='Previous '>&lsaquo;<span class='hidden-xs'> </span></a></li>";
         for ($i=1; $i <= $pages; $i++)
         {
             if (1 != $pages &&( !($i >= $paged+$range+1 || $i <= $paged-$range-1) || $pages <= $showitems ))
             {
                 echo ($paged == $i)? "<li class=\"active\"><span class=\"pag-span\">".$i." <span class=\"sr-only\"></span></span></li>":"<li><a href='".get_pagenum_link($i)."'>".$i."</a></li>";
             }
         }
         if ($paged < $pages && $showitems < $pages) echo "<li><a href=\"".get_pagenum_link($paged + 1)."\"  aria-label='Next'><span class='hidden-xs'> </span>&rsaquo;</a></li>";  
         if ($paged < $pages-1 &&  $paged+$range-1 < $pages && $showitems < $pages) echo "<li><a href='".get_pagenum_link($pages)."' aria-label='Last'><span class='hidden-xs'> </span>&raquo;</a></li>";
         echo "</ul></nav>";
         echo "</div>";
     }
}


/*
class Themeslug_Page_Navigation_Walker extends Walker_Nav_Menu {
    function display_element( $element, &$children_elements, $max_depth, $depth=0, $args, &$output ) {
        $id_field = $this->db_fields['id'];
        if ( !empty( $children_elements[ $element->$id_field ] ) ) {
            $element->classes[] = 'menu-item-has-children';
        }
        Walker_Nav_Menu::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
    }
}
*/