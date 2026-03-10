<?php
/**
 * Theme functions for Para Custom
 * Optimized for performance and high-quality rendering.
 */

if ( ! function_exists( 'para_setup' ) ) :
  function para_setup() {
    // High-quality title tag support
    add_theme_support( 'title-tag' );
    
    // Enable Featured Images
    add_theme_support( 'post-thumbnails' );
    
    // Clean Navigation Menu Registration
    register_nav_menus( array(
      'primary' => __( 'Primary Menu', 'para-custom' ),
    ) );
  }
endif;
add_action( 'after_setup_theme', 'para_setup' );

/**
 * Enqueue Para Assets: Fonts, CSS, and JS
 */
// function para_enqueue_assets() {
//   // Para Fonts: Sophisticated Serif & Modern Sans-Serif
//   wp_enqueue_style( 'para-fonts', '<link href="https://fonts.googleapis.com/css2?family=Italiana&family=Lobster&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">', array(), null );
  
//   // Responsive Main Stylesheet with versioning based on file time for cache-busting
//   $css_file = get_template_directory() . '/assets/css/main.css';
//   wp_enqueue_style( 'para-main', get_template_directory_uri() . '/assets/css/main.css', array(), file_exists($css_file) ? filemtime($css_file) : '1.0.0' );

//   // Optimized JavaScript
//   $js_file = get_template_directory() . '/assets/js/main.js';
//   wp_enqueue_script( 'para-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), file_exists($js_file) ? filemtime($js_file) : '1.0.0', true );
// }

function para_enqueue_assets() {
  // Para Fonts: Span (Adobe Typekit) & Poppins (Google Fonts)
  // We use the Typekit URL for Span and the Google URL for Poppins/Lobster
  wp_enqueue_style( 
    'para-fonts-adobe', 
    'https://use.typekit.net/af/0be0f9/00000000000000007e1c1b30/l?primer=7cdcb44be4a7db8877ffa5c0007b8dd865b3bbc383831fe2ea177f62257a9191&fvd=i2&v=3', 
    array(), 
    null 
  );

  wp_enqueue_style( 
    'para-fonts-google', 
    'https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap', 
    array(), 
    null 
  );
  
  // Main Stylesheet - depends on both font sets
  $css_file = get_template_directory() . '/assets/css/main.css';
  wp_enqueue_style( 
    'para-main', 
    get_template_directory_uri() . '/assets/css/main.css', 
    array('para-fonts-adobe', 'para-fonts-google'), 
    file_exists($css_file) ? filemtime($css_file) : '1.0.0' 
  );
// Swiper CSS
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0');

    // Swiper JS
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.0', true);
  // JavaScript
  $js_file = get_template_directory() . '/assets/js/main.js';
  wp_enqueue_script( 'para-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), file_exists($js_file) ? filemtime($js_file) : '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'para_enqueue_assets' );

add_action( 'wp_enqueue_scripts', 'para_enqueue_assets' );

/**
 * High-Quality Image Sizes for the Para Layout
 */
add_action( 'after_setup_theme', function(){
  // Hero: Tall and sharp for the split-screen layout
  add_image_size( 'para-hero', 1200, 1600, true );
  
  // Overlap Large: Background base image
  add_image_size( 'para-overlap-large', 1400, 900, true );
  
  // Overlap Small: The detailed floating image
  add_image_size( 'para-overlap-small', 600, 800, true );
  
  // Grid: For the 4-column services
  add_image_size( 'para-grid', 600, 600, true );
} );
function para_theme_setup() {
    add_theme_support( 'custom-logo', array(
        'height'      => 250,
        'width'       => 150,
        'flex-width'  => true,
        'flex-height' => true,
    ) );
}
add_action( 'after_setup_theme', 'para_theme_setup' );

// Team Post Type
/**
 * Register Team Custom Post Type
 */
function para_register_team_cpt() {
    $labels = array(
        'name'               => 'Team',
        'singular_name'      => 'Member',
        'add_new_item'       => 'Add New Member',
        'edit_item'          => 'Edit Member',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => false,
        'menu_icon'          => 'dashicons-businessperson',
        'supports'           => array( 'title', 'editor', 'thumbnail' ), // Title=Name, Editor=Description, Thumbnail=Image
    );

    register_post_type( 'team', $args );
}
add_action( 'init', 'para_register_team_cpt' );

/**
 * Add Custom Meta Boxes for Designation and Social Links
 */
function para_add_team_meta_boxes() {
    add_meta_box( 'team_details', 'Member Details', 'para_team_meta_callback', 'team', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'para_add_team_meta_boxes' );

function para_team_meta_callback( $post ) {
    $designation = get_post_meta( $post->ID, '_team_designation', true );
    $linkedin = get_post_meta( $post->ID, '_team_linkedin', true );
    ?>
    <p>
        <label>Designation:</label><br>
        <input type="text" name="team_designation" value="<?php echo esc_attr( $designation ); ?>" style="width:100%;">
    </p>
    <p>
        <label>LinkedIn URL:</label><br>
        <input type="url" name="team_linkedin" value="<?php echo esc_url( $linkedin ); ?>" style="width:100%;">
    </p>
    <?php
}

/**
 * Save the custom data
 */
function para_save_team_meta( $post_id ) {
    if ( isset( $_POST['team_designation'] ) ) {
        update_post_meta( $post_id, '_team_designation', sanitize_text_field( $_POST['team_designation'] ) );
    }
    if ( isset( $_POST['team_linkedin'] ) ) {
        update_post_meta( $post_id, '_team_linkedin', esc_url_raw( $_POST['team_linkedin'] ) );
    }
}
add_action( 'save_post', 'para_save_team_meta' );

/**
 * Add Video Meta Box to Page
 */
function para_add_video_meta_box() {
    $post_id = isset($_GET['post']) ? $_GET['post'] : (isset($_POST['post_ID']) ? $_POST['post_ID'] : null);
    if (! $post_id) return;

    $template_file = get_post_meta($post_id, '_wp_page_template', true);

    // Only show on the About Us Template
    if ($template_file == 'page-about.php') {
        add_meta_box('about_video_meta', 'Founder Video Settings', 'para_video_meta_callback', 'page', 'normal', 'high');
    }
}
add_action('add_meta_boxes', 'para_add_video_meta_box');

function para_video_meta_callback($post) {
    $video_url = get_post_meta($post->ID, '_founder_video_url', true);
    $thumb_id  = get_post_meta($post->ID, '_founder_video_thumb_id', true);
    $thumb_url = wp_get_attachment_url($thumb_id);
    ?>
    <div class="video-meta-wrapper">
        <p>
            <label><strong>YouTube/Vimeo URL:</strong></label><br>
            <input type="text" name="founder_video_url" value="<?php echo esc_attr($video_url); ?>" style="width:100%;" placeholder="https://www.youtube.com/watch?v=...">
        </p>
        <p>
            <label><strong>Custom Video Thumbnail:</strong></label><br>
            <input type="hidden" name="founder_video_thumb_id" id="founder_video_thumb_id" value="<?php echo esc_attr($thumb_id); ?>">
            <div id="thumb-preview" style="margin-bottom:10px;">
                <?php if($thumb_url): ?><img src="<?php echo $thumb_url; ?>" style="max-width:200px; display:block;"><?php endif; ?>
            </div>
            <button type="button" class="button select-video-thumb">Select Image</button>
            <button type="button" class="button remove-video-thumb">Remove</button>
        </p>
    </div>
    
    <script>
    jQuery(document).ready(function($){
        $('.select-video-thumb').click(function(e) {
            e.preventDefault();
            var custom_uploader = wp.media({
                title: 'Select Thumbnail',
                button: { text: 'Use this Image' },
                multiple: false
            }).on('select', function() {
                var attachment = custom_uploader.state().get('selection').first().toJSON();
                $('#thumb-preview').html('<img src="'+attachment.url+'" style="max-width:200px; display:block;">');
                $('#founder_video_thumb_id').val(attachment.id);
            }).open();
        });
        $('.remove-video-thumb').click(function(){
            $('#thumb-preview').empty();
            $('#founder_video_thumb_id').val('');
        });
    });
    </script>
    <?php
}

/**
 * Save Video Meta
 */
function para_save_video_meta($post_id) {
    if (isset($_POST['founder_video_url'])) update_post_meta($post_id, '_founder_video_url', esc_url_raw($_POST['founder_video_url']));
    if (isset($_POST['founder_video_thumb_id'])) update_post_meta($post_id, '_founder_video_thumb_id', sanitize_text_field($_POST['founder_video_thumb_id']));
}
add_action('save_post', 'para_save_video_meta');

function para_admin_scripts($hook) {
    if ($hook == 'post.php' || $hook == 'post-new.php') {
        wp_enqueue_media();
    }
}
add_action('admin_enqueue_scripts', 'para_admin_scripts');


// Customzie them pages
// ... existing code in your functions.php ...

/**
 * Custom Home Page Editor Logic
 */
if ( file_exists( get_template_directory() . '/inc/home-editor.php' ) ) {
    require get_template_directory() . '/inc/home-editor.php';
}