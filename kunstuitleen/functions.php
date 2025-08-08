<?php

add_filter('rest_post_cache', '__return_false');

add_filter('rest_collectie_query', function ($args, $request) {
    if (!empty($request['meta_key']) && !empty($request['meta_value'])) {
        $args['meta_query'] = [
            [
                'key'   => sanitize_text_field($request['meta_key']),
                'value' => sanitize_text_field($request['meta_value']),
                'compare' => '='
            ]
        ];
    }
    return $args;
}, 10, 2);

register_post_type('collectie', [
    'label' => 'collectie',
    'public' => true,
    'show_in_rest' => true,
    'supports' => ['title', 'editor', 'custom-fields'],
    'taxonomies' => ['techniek'], // lowercase here too
]);

register_taxonomy('techniek', ['collectie'], [
    'label' => 'Techniek',
    'public' => true,
    'show_in_rest' => true, // IMPORTANT
    'hierarchical' => false,
    'rewrite' => ['slug' => 'techniek'],
]);


add_action('rest_after_insert_collectie', function ($post, $request, $creating) {
    if (isset($request['techniek']) && is_array($request['techniek'])) {
        wp_set_object_terms($post->ID, $request['techniek'], 'techniek');
    }
}, 10, 3);

register_taxonomy('stijl', ['collectie'], [
    'label' => 'Stijl',
    'public' => true,
    'show_in_rest' => true, // IMPORTANT
    'hierarchical' => false,
    'rewrite' => ['slug' => 'stijl'],
]);


add_action('rest_after_insert_collectie', function ($post, $request, $creating) {
    if (isset($request['stijl']) && is_array($request['stijl'])) {
        wp_set_object_terms($post->ID, $request['stijl'], 'stijl');
    }
}, 10, 3);




add_action('rest_api_init', function () {
    register_rest_field('collectie', 'techniek_terms', [
        'get_callback' => function ($post_arr) {
            $terms = get_the_terms($post_arr['id'], 'techniek');
            if (is_wp_error($terms) || empty($terms)) return [];
            return array_map(function ($term) {
                return [
                    'id' => $term->term_id,
                    'name' => $term->name,
                    'slug' => $term->slug,
                ];
            }, $terms);
        },
        'schema' => null,
    ]);
});


register_taxonomy('stijlen', ['collectie'], [
    'label' => 'Stijlen',
    'public' => true,
    'show_in_rest' => true, // Important!
    'hierarchical' => false,
]);


/*function allow_public_post_update() {
    register_rest_route('wp/v2', '/public-update/(?P<id>\d+)', array(
        'methods' => 'POST',
        'callback' => 'public_update_post',
        'permission_callback' => '__return_true', // 🚨 Allows public access
    ));
}
add_action('rest_api_init', 'allow_public_post_update');*/
/*add_action('rest_api_init', function() {
    register_post_meta('collectie', 'art_schap', [
        'type'         => 'string',  // Change type based on your data type (string, boolean, array, etc.)
        'single'       => true,      // True if it holds a single value, false for multiple values
        'show_in_rest' => true,      // Important! This makes the meta available in REST API
    ]);
});*/

/*add_action( 'rest_api_init', function(){

    register_meta(
        'collectie',
        'art_schap',
        array(
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
        )
    );
    } );*/



function register_custom_post_type_collectie() {
    register_post_type('collectie', [
        'label' => 'Collectie',
        'public' => true,
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'custom-fields'],
    ]);
}
add_action('init', 'register_custom_post_type_collectie');

add_action('init', function() {
    register_post_meta('collectie', 'art_schap', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
        'auth_callback' => function() {
            return current_user_can('edit_posts');
        }
    ]);
});

add_action('init', function() {
    register_post_meta('collectie', 'art_schap', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});
add_action('init', function() {
    register_post_meta('collectie', 'art_inventnr', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});
add_action('init', function() {
    register_post_meta('collectie', 'art_inkoopdat', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});
add_action('init', function() {
    register_post_meta('collectie', 'art_afmeting', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});
add_action('init', function() {
    register_post_meta('collectie', 'art_lijstafmeting', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});
add_action('init', function() {
    register_post_meta('collectie', 'art_prijs', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});
add_action('init', function() {
    register_post_meta('collectie', 'art_kunstenaar_name', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});
add_action('init', function() {
    register_post_meta('collectie', 'art_image', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});
add_action('init', function() {
    register_post_meta('collectie', 'art_techniek_full', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});
add_action('init', function() {
    register_post_meta('collectie', 'art_maandprijs', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});
add_action('init', function() {
    register_post_meta('collectie', 'art_consignatie', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ]);
});

add_filter('rest_collection_query', function ($args, $request) {
    if (!empty($request['meta_key']) && !empty($request['meta_value'])) {
        $args['meta_query'] = [
            [
                'key'   => sanitize_text_field($request['meta_key']),
                'value' => sanitize_text_field($request['meta_value']),
                'compare' => '='
            ]
        ];
    }
    return $args;
}, 10, 2);

/*register_post_meta('collectie', 'art_schap', array(
        'show_in_rest' => true, // ✅ Allows API access
        'single'       => true,
        'type'         => 'string',
    ));*/

/*function register_art_schap_meta() {
    register_post_meta('collectie', 'art_schap', array(
        'show_in_rest' => true, // ✅ Allows API access
        'single'       => true,
        'type'         => 'string',
    ));
}
add_action('init', 'register_art_schap_meta');*/


add_action('rest_api_init', function() {
    register_rest_route('custom/v1', '/debug-meta/(?P<id>\d+)', array(
        'methods'  => 'GET',
        'callback' => function($request) {
            $post_id = $request['id'];
            return get_post_meta($post_id);
        },
        'permission_callback' => '__return_true',
    ));
});

function allow_application_passwords_for_custom_role() {
    $role = get_role( 'Administrator' ); // Change to your role
    if ( $role ) {
        $role->add_cap( 'edit_posts' ); // Allow API authentication
    }
}
add_action( 'init', 'allow_application_passwords_for_custom_role' );

add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/wp-version/', array(
        'methods'  => 'GET',
        'callback' => function () {
            global $wp_version;
            return array('wordpress_version' => $wp_version);
        }
    ));
});
add_filter( 'wp_is_application_passwords_available', '__return_true' );


function update_art_schap_publicly( WP_REST_Request $request ) {
    $post_id = $request['id'];
    $art_schap_value = $request['art_schap'];

    // Security check: Allow updates only for "collectie" post type
    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'collectie') {
        return new WP_Error('invalid_post', 'Invalid post ID or not allowed', ['status' => 403]);
    }

    // Update the meta field
    update_post_meta($post_id, 'art_schap', $art_schap_value);

    return rest_ensure_response([
        'message' => 'Meta field updated successfully',
        'post_id' => $post_id,
        'art_schap' => $art_schap_value
    ]);
}

// Register the public API endpoint
function register_public_api_endpoint() {
    register_rest_route('custom/v1', '/update-art-schap/', array(
        'methods'  => 'POST',
        'callback' => 'update_art_schap_publicly',
        'args'     => array(
            'id'        => array('required' => true, 'validate_callback' => 'is_numeric'),
            'art_schap' => array('required' => true),
        ),
        'permission_callback' => '__return_true',  // 🔥 Allow public access
    ));
}
add_action('rest_api_init', 'register_public_api_endpoint');

function debug_meta_handler( WP_REST_Request $request ) {
    $post_id = $request['id'];
    $meta_value = $request['art_schap'];

    if ( empty($post_id) || !is_numeric($post_id) ) {
        return new WP_Error('invalid_post', 'Invalid Post ID', ['status' => 400]);
    }

    update_post_meta($post_id, 'art_schap', sanitize_text_field($meta_value));

    return rest_ensure_response([
        'message' => 'Meta updated successfully',
        'post_id' => $post_id,
        'art_schap' => $meta_value
    ]);
}

function register_custom_debug_meta() {
    register_rest_route('custom/v1', '/debug-meta/(?P<id>\d+)', [
        'methods'  => ['GET', 'POST'],  // ✅ Must include 'POST'
        'callback' => 'debug_meta_handler',
        'args'     => [
            'id' => ['required' => true, 'validate_callback' => 'is_numeric'],
            'art_schap' => ['sanitize_callback' => 'sanitize_text_field'],
        ],
        'permission_callback' => '__return_true', // 🔥 Public access (if needed)
    ]);
}

add_action('rest_api_init', 'register_custom_debug_meta');










function public_update_post($request) {
    $post_id = $request['id'];
    $title = sanitize_text_field($request['title']);

    // Update the post
    wp_update_post(array(
        'ID'    => $post_id,
        'post_title' => $title,
    ));

    return new WP_REST_Response(array(
        'message' => 'Post updated successfully',
    ), 200);
}

    define('KUNSTUITLEEN_PATH', get_stylesheet_directory_uri());
    add_action( 'after_setup_theme', 'gotopeople_setup' );

    if ( ! function_exists( 'gotopeople_setup' ) ):
    	function gotopeople_setup() {
    		register_nav_menus( array(
        		    'primary' => __( 'Werk Menu', 'gotopeople' ),
        		    'primary-thuis' => __( 'Thuis Menu', 'gotopeople' ),
        		    'landingspage' => __( 'Landingspage Menu', 'gotopeople' ),
        		    'werk-voorselectie' => __( 'Werk: Voorselectie', 'gotopeople' )
                )
            );
    		add_theme_support( 'post-thumbnails' );
    	}
    endif;

    // Shiny Editor style
    add_editor_style('css/editor-style.css');

    // HEADER
    $args = array(
    	'width'         => 1920,
    	'height'        => 1500,
    	'default-image' => get_template_directory_uri() . '/static/images/portal-header.png',
    );
    add_theme_support( 'custom-header', $args );

    // Custom Image Sizes
    add_image_size( 'responsive_full', 1170, 9999, false);
    add_image_size( 'responsive', 768, 9999, false );
    add_image_size( 'square', 768, 768, true ); // Cropped
    add_image_size( 'page_header', 1420, 130, true ); // Cropped
    add_image_size( 'referentie', 465, 275, true ); // Cropped
    add_image_size( 'referentie_author', 125, 125, true ); // Cropped
    add_image_size( 'one_column_image', 1170, 350, true ); // Cropped
    add_image_size( 'home_header', 1420, 560, true ); // Cropped
    add_image_size( 'black_column_image', 750, 463, true ); // Cropped
    add_image_size( 'black_column_image_2nd', 555, 360, true ); // Cropped



    add_image_size( 'portal', 768, 450, true ); // Cropped


/* ACF Theme options */
require_once('inc/functions/acf-theme-options.php');

/* Theme actions */
require_once('inc/functions/actions.php');

/* Theme filters */
require_once('inc/functions/filters.php');

/* Custom Post Types */
require_once('inc/functions/post-types.php');

/* Custom Taxonomies */
require_once('inc/functions/taxonomies.php');

/* Shortcodes */
require_once('inc/functions/shortcodes.php');

/* FORMIDABLE ( PLUGIN ) */
require_once('inc/functions/formidable.php');

/* AJAX */
require_once('inc/functions/ajax/blog.php');
require_once('inc/functions/ajax/collectie.php');
require_once('inc/functions/ajax/kunstenaars.php');

// Scripts in footer
add_action( 'wp_enqueue_scripts', 'theme_name_scripts' );
    function theme_name_scripts() {

        // Vars
        $cookieWebVariant   = get_web_variant();
        $version            = '3.1.2';

        /*
         * Styles
         */

        wp_enqueue_style( 'google-font-cinzel', 'https://fonts.googleapis.com/css?family=Cinzel:400,700', array(), '1.0.0', 'all' );
        wp_enqueue_style( 'font-mrjonesbook', get_template_directory_uri() . '/static/fonts/mrjonesbook.css', array(), '1.0.0', 'all' );

        if( is_page_template( 'page-templates/page-home.php' ) || is_page_template( 'page-templates-thuis/page-home-thuis.php' ) ){
            wp_enqueue_style( 'slick', get_template_directory_uri() . '/static/css/slick.css', array(), '1.3.11', 'all' );
        }

        if( is_page_template( 'page-templates-thuis/page-collectie-thuis.php' ) || is_page_template( 'page-templates/page-collectie.php' ) || is_page_template( 'page-templates/page-favorieten.php' ) || is_singular('kunstenaar') || is_page_template( 'page-templates/page-collectie-voorselectie.php' ) ){
            wp_enqueue_style( 'chosen', get_template_directory_uri() . '/static/css/chosen.min.css', array(), '1.3.11', 'all' );
        }



		wp_enqueue_style( 'nivo-lightbox', get_template_directory_uri() . '/static/nivo-lightbox/nivo-lightbox.css', array(), '1.1.0', 'all' );
		wp_enqueue_style( 'nivo-lightbox-theme', get_template_directory_uri() . '/static/nivo-lightbox/themes/default/default.css', array(), '1.1.0', 'all' );


		wp_enqueue_style( 'bootstrap', 'https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css', array(), '3.2.0', 'all' );
		wp_enqueue_style( 'font-awesome', 'https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css', array(), '4.5.0', 'all' );

		wp_enqueue_style( 'custom-forms', get_template_directory_uri() . '/static/css/forms.css', array(), $version, 'all' );
		wp_enqueue_style( 'custom-nav', get_template_directory_uri() . '/static/css/nav.css', array(), $version, 'all' );

		wp_enqueue_style( 'custom-style', get_stylesheet_uri(), array(), $version, 'all' );

		wp_enqueue_style( 'custom-theme', get_template_directory_uri() . '/static/css/' . $cookieWebVariant . '.css', array(), $version, 'all' );
        $wp_get_current_user = '';
        $wp_get_current_user = wp_get_current_user();
        if( is_user_logged_in() && in_array( 'company', $wp_get_current_user->roles ) ) :
            wp_enqueue_style( 'collectie-art-favorite', get_template_directory_uri() . '/static/css/collectie-art-favorite.css', array(), $version, 'all' );
        endif;


        /*
         * Scripts
         */

    	wp_dequeue_script('jquery');
    	wp_enqueue_script('jqueryscript', get_template_directory_uri() . '/static/js/jquery-2.2.1.min.js', array(), '2.2.1', true );


    	wp_enqueue_script('jscookie', get_template_directory_uri() . '/static/js/js.cookie.js', array('jquery'), '2.0.0', true );

    	wp_enqueue_script('flexnav', get_template_directory_uri() . '/static/js/jquery.flexnav.min.js', array('jquery'), '1.0.0', true );

    	wp_enqueue_script( 'nivolightbox', get_template_directory_uri() . '/static/nivo-lightbox/nivo-lightbox.min.js', array('jquery'), '1.0.0', true );
    	//wp_enqueue_script( 'lazyload', get_template_directory_uri() . '/js/jquery.lazyload.min.js', array(), '1.0.0', true );

    	if( is_page_template( 'page-templates/page-home.php' ) || is_page_template( 'page-templates-thuis/page-home-thuis.php' ) ){

        	wp_enqueue_script('modernizr-video', get_template_directory_uri() . '/static/js/modernizr-video.js', array('jquery'), '1.0.0', true );
    	    //wp_enqueue_script( 'jquerymigrate', '//code.jquery.com/jquery-migrate-1.2.1.min.js', array(), '1.0.0', true );
    	    wp_enqueue_script( 'slick', '//cdn.jsdelivr.net/jquery.slick/1.3.11/slick.min.js', array('jquery'), '1.3.11', true );
    	}


    	if( is_page_template( 'page-templates-thuis/page-collectie-thuis.php' ) || is_page_template( 'page-templates/page-collectie.php' ) || is_page_template( 'page-templates/page-favorieten.php' ) || is_singular('kunstenaar') || is_page_template( 'page-templates/page-collectie-voorselectie.php' ) ){
    	    wp_enqueue_script('masonry', get_template_directory_uri() . '/static/js/masonry.min.js', array('jquery'), '2.0.0', true );
    	    wp_enqueue_script('chosenJS', get_template_directory_uri() . '/static/js/chosen.min.js', array('jquery'), '1.5.1', true );
        }

    	if( is_singular( 'collectie') ||
            is_singular( 'preselect_collection') ||
            is_singular('kunstenaar') ||
            is_page_template( 'page-templates-thuis/page-collectie-thuis.php' ) ||
            is_page_template( 'page-templates/page-collectie.php' ) ||
            is_page_template( 'page-templates/page-favorieten.php' ) ||
            is_page_template( 'page-templates/page-favorieten-bevestigen.php' ) ||
            is_page_template( 'page-templates/page-collectie-voorselectie.php' ) ||
            is_page_template( 'page-templates/page-favorieten-voorselectie.php' )
        ){
    	    wp_enqueue_script('jqueryui', get_template_directory_uri() . '/static/js/jquery-ui.js', array('jquery'), '2.1.1', true );
    	    wp_enqueue_script('collectiejs', get_template_directory_uri() . '/static/js/collectie.js', array('jquery'), $version, true );
            wp_localize_script( 'collectiejs', 'collectie_public_ajax_object', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    	}

    	if( is_home() ){
    	    wp_enqueue_script('ajaxblogitems', get_template_directory_uri() . '/static/js/blog-items.js', array('jquery'), $version, true );
    	}

    	if( basename( get_page_template() ) == 'page-contact.php' ){
        	wp_enqueue_script( 'googlemapsjs', 'https://maps.googleapis.com/maps/api/js?v=3.exp&sensor=false&key=AIzaSyAMyHd4kZV4LdPSFLrOHb1ma9yT9pSCQPs', array('jquery'), '1.0.0', true );
        	wp_enqueue_script('googlemaps', get_template_directory_uri() . '/static/js/googlemaps.js', array('jquery'), $version, true );
        }

        if( is_page_template( 'page-templates/page-kunstenaars.php' ) ){
    	    wp_enqueue_script('kunstenaarsjs', get_template_directory_uri() . '/static/js/kunstenaar.js', array('jquery'), $version, true );
        }

    	if( is_page_template( 'page-templates/page-collectie-voorselectie.php' ) ):
            wp_enqueue_script('countdownjs', get_template_directory_uri() . '/static/js/jquery.countdown.min.js', array('jquery'), '2.2.0', true );
            wp_enqueue_script('preselectionjs', get_template_directory_uri() . '/static/js/voorselectie.js', array('jquery'), $version, true );
    	endif;

    	wp_enqueue_script('ownscripts', get_template_directory_uri() . '/static/js/scripts.js', array('jquery'), $version, true );
    	//wp_enqueue_script('bootstrapscripts', get_template_directory_uri() . '/js/bootstrap.min.js', array(), '1.0.0', true );
    	wp_enqueue_script('bootstrap-js', 'https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/js/bootstrap.min.js', array('jquery'), '1.1', true );


        /*
         * PHP vars to JS
         */

    	$js_favorieten = get_favorieten();
    	$js_favorieten_refresh = false;

        if( !empty($js_favorieten) ){
            foreach( $js_favorieten as $key => $favoriet ){
                if ( FALSE === get_post_status( $favoriet ) ) {
                    unset($js_favorieten[$key]);
                    $js_favorieten_refresh = true;
                }
            }
        }

    	wp_localize_script(
    		'ownscripts',
    		'myLocalized',
    		array(
        		'ajaxurl'   => admin_url( 'admin-ajax.php' ),
    			'inc'       => trailingslashit( get_template_directory_uri() ) . 'inc/',
    			'images'    => trailingslashit( get_template_directory_uri() ) . 'static/images/',
    			'settings'  => [
        			'webVariant'    => get_web_variant(),
        			'landingspage'  => is_landingspage(),
        			'preselect'     => ( get_preselect_client() ? get_preselect_client() : false ),
        			'favorieten'    => [
            			'list'      => $js_favorieten,
            			'refresh'   => $js_favorieten_refresh,
        			]
    			]
            )
    	);

    }

// 	add_action('init', 'get_function');
// 	function get_function() {
// 		 var_dump(get_template_directory_uri());
// 	}
if (!function_exists('kstage_favorieten_collectie')) {
    function kstage_favorieten_collectie($postsPerPage = '',$favorieten){
        $posts_per_page =  !empty($postsPerPage) ? $postsPerPage : -1;
        if (!empty($favorieten)) :
            $favorieten = $favorieten;
        endif;
        $the_query = new WP_Query(
                        array(
                         'post_type' => 'collectie',
                         'orderby' => 'date',
                         'post__in' => $favorieten,
                         'order' => 'DESC',
                         'posts_per_page' => $posts_per_page
                        )
                    );
        if ( $the_query->have_posts() ) {
            while ( $the_query->have_posts() ) { $the_query->the_post();
                $cols = 'col-xs-12 col-sm-4 col-md-15 col-lg-15';
                   include( locate_template( 'inc/art-favorite.php', false, false ));

            } /* endwhile */
             wp_reset_postdata();
        }/* endif */

    }
}

/* Start collectie page */
if (!function_exists('kstage_kstage_favorieten_collectie_ajax')) {
    function kstage_kstage_favorieten_collectie_ajax(){
        $favorieten = get_favorieten();
        $_POST['favorite_text'];
        if ($_POST['favorite_text'] == 'VOEGTOE') {
            if (!empty( $favorieten )) {
               array_push($favorieten, $_POST['favorite_id']);
            }else{
                $favorieten = array($_POST['favorite_id']);
            }
        }
        else{
            $pos = array_search($_POST['favorite_id'], $favorieten);
            unset($favorieten[$pos]);

        }
        if (!empty($favorieten)) {

            $output = kstage_favorieten_collectie($postsPerPage = '',$favorieten);
        }
        else{
           $output = 'error';
        }
        wp_die();
    }
    add_action('wp_ajax_nopriv_kstage_kstage_favorieten_collectie_ajax', 'kstage_kstage_favorieten_collectie_ajax');
    add_action('wp_ajax_kstage_kstage_favorieten_collectie_ajax', 'kstage_kstage_favorieten_collectie_ajax');
}

    function kstage_favorieten_collectie_jquery(){
        ?>
<script>
function favrate_collectiee(e) {

 var favorite_id = jQuery(e).attr('id');
 var data_drag = jQuery(e).attr('data_drag');
 if (data_drag == '1') {
  jQuery(e).html('<span>VOEG TOE</span>');
 }
 jQuery(e).attr('data_drag', '0');
 var favorite_text = '';
 if (jQuery(e).text() == 'VERWIJDER') {
  var favorite_text = 'VERWIJDER';
  jQuery(this).removeClass('active favorite-remove');
  jQuery(this).html('<span>VOEG TOE</span>');
 } else {
  var favorite_text = 'VOEGTOE';
  jQuery(this).addClass('active favorite-remove');
  jQuery(this).html('<span>VERWIJDER</span>');
 }
 jQuery.ajax({
  url: "<?php echo admin_url( 'admin-ajax.php' );?>",
  data: {
   action: 'kstage_kstage_favorieten_collectie_ajax',
   favorite_id: favorite_id,
   favorite_text: favorite_text,
  },
  type: 'POST',
  success: function(response) {
   if (response != 'error') {
    jQuery('#favrate_collectie').html('');
    jQuery('#favrate_collectie').html(response);
    jQuery('#favrate_collectie .favorite').addClass('active favorite-remove');
    jQuery('#favrate_collectie .favorite').html('<span>VERWIJDER</span>');
    //favorietenCookie();
    /*jQuery('.favorite.active.favorite-remove').on('click', function(){
        jQuery(this).removeClass('active favorite-remove');
        var clickedID = jQuery(this).attr('id');
        var get_ID = $('#'+clickedID).closest('article').attr('id');
        $('.favorite-remove-'+get_ID).remove();
    });*/
   } else {

   }
  }
 });

}
</script>
<?php

    }
    add_action('wp_footer', 'kstage_favorieten_collectie_jquery', 999);
/*End collectie page  */