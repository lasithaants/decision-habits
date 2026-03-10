<?php
/**
 * Theme functions for Para Custom
 * Optimized for performance and high-quality rendering.
 */

/**
 * 1. Theme Setup
 */
if ( ! function_exists( 'para_setup' ) ) :
  function para_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 250,
        'width'       => 150,
        'flex-width'  => true,
        'flex-height' => true,
    ));
    register_nav_menus( array(
      'primary' => __( 'Primary Menu', 'para-custom' ),
    ));
  }
endif;
add_action( 'after_setup_theme', 'para_setup' );

/**
 * 2. Enqueue Assets (Fonts, CSS, JS, Swiper)
 */
function para_enqueue_assets() {
  // Fonts: Adobe Typekit & Google Fonts
  wp_enqueue_style( 'para-fonts-adobe', 'https://use.typekit.net/af/0be0f9/00000000000000007e1c1b30/l?primer=7cdcb44be4a7db8877ffa5c0007b8dd865b3bbc383831fe2ea177f62257a9191&fvd=i2&v=3', array(), null );
  wp_enqueue_style( 'para-fonts-google', 'https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap', array(), null );
  
  // Swiper CSS & JS
  wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0');
  wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.0', true);

  // Main Stylesheet (Depends on fonts and swiper)
  $css_file = get_template_directory() . '/assets/css/main.css';
  wp_enqueue_style( 'para-main', get_template_directory_uri() . '/assets/css/main.css', array('para-fonts-adobe', 'para-fonts-google', 'swiper-css'), file_exists($css_file) ? filemtime($css_file) : '1.0.0' );

  // Main JavaScript (Depends on jQuery and swiper)
  $js_file = get_template_directory() . '/assets/js/main.js';
  wp_enqueue_script( 'para-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery', 'swiper-js'), file_exists($js_file) ? filemtime($js_file) : '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'para_enqueue_assets' );

/**
 * 3. Custom Image Sizes
 */
add_action( 'after_setup_theme', function(){
  add_image_size( 'para-hero', 1200, 1600, true );
  add_image_size( 'para-overlap-large', 1400, 900, true );
  add_image_size( 'para-overlap-small', 600, 800, true );
  add_image_size( 'para-grid', 600, 600, true );
});

/**
 * 4. Team Custom Post Type & Meta Boxes
 */
function para_register_team_cpt() {
    register_post_type( 'team', array(
        'labels'      => array('name' => 'Team', 'singular_name' => 'Member'),
        'public'      => true,
        'menu_icon'   => 'dashicons-businessperson',
        'supports'    => array( 'title', 'editor', 'thumbnail' ),
    ));
}
add_action( 'init', 'para_register_team_cpt' );

add_action( 'add_meta_boxes', function() {
    add_meta_box( 'team_details', 'Member Details', 'para_team_meta_callback', 'team', 'normal', 'high' );
});

function para_team_meta_callback( $post ) {
    $designation = get_post_meta( $post->ID, '_team_designation', true );
    $linkedin = get_post_meta( $post->ID, '_team_linkedin', true );
    ?>
    <p><label>Designation:</label><br><input type="text" name="team_designation" value="<?php echo esc_attr( $designation ); ?>" style="width:100%;"></p>
    <p><label>LinkedIn URL:</label><br><input type="url" name="team_linkedin" value="<?php echo esc_url( $linkedin ); ?>" style="width:100%;"></p>
    <?php
}

add_action( 'save_post', function( $post_id ) {
    if ( isset( $_POST['team_designation'] ) ) update_post_meta( $post_id, '_team_designation', sanitize_text_field( $_POST['team_designation'] ) );
    if ( isset( $_POST['team_linkedin'] ) ) update_post_meta( $post_id, '_team_linkedin', esc_url_raw( $_POST['team_linkedin'] ) );
});

/**
 * 5. Founder Video Meta Box (For about-single-page.php)
 */
function para_add_video_meta_box() {
    $post_id = $_GET['post'] ?? $_POST['post_ID'] ?? null;
    if (!$post_id) return;

    $template_file = get_post_meta($post_id, '_wp_page_template', true);

    // FIXED: Changed to match your filename 'about-single-page.php'
    if ($template_file == 'about-single-page.php') {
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
        <p><label><strong>YouTube/Vimeo URL:</strong></label><br><input type="text" name="founder_video_url" value="<?php echo esc_attr($video_url); ?>" style="width:100%;"></p>
        <p><label><strong>Custom Video Thumbnail:</strong></label><br>
            <input type="hidden" name="founder_video_thumb_id" id="founder_video_thumb_id" value="<?php echo esc_attr($thumb_id); ?>">
            <div id="thumb-preview" style="margin-bottom:10px;"><?php if($thumb_url): ?><img src="<?php echo $thumb_url; ?>" style="max-width:200px;"><?php endif; ?></div>
            <button type="button" class="button select-video-thumb">Select Image</button>
            <button type="button" class="button remove-video-thumb">Remove</button>
        </p>
    </div>
    <script>
    jQuery(document).ready(function($){
        $('.select-video-thumb').click(function(e) {
            e.preventDefault();
            wp.media({ multiple: false }).on('select', function() {
                var attachment = this.get('selection').first().toJSON();
                $('#thumb-preview').html('<img src="'+attachment.url+'" style="max-width:200px;">');
                $('#founder_video_thumb_id').val(attachment.id);
            }).open();
        });
        $('.remove-video-thumb').click(function(){ $('#thumb-preview').empty(); $('#founder_video_thumb_id').val(''); });
    });
    </script>
    <?php
}

add_action('save_post', function($post_id) {
    if (isset($_POST['founder_video_url'])) update_post_meta($post_id, '_founder_video_url', esc_url_raw($_POST['founder_video_url']));
    if (isset($_POST['founder_video_thumb_id'])) update_post_meta($post_id, '_founder_video_thumb_id', sanitize_text_field($_POST['founder_video_thumb_id']));
});

/**
 * 6. Admin Logic & External Includes
 */
add_action('admin_enqueue_scripts', function($hook) {
    if (in_array($hook, ['post.php', 'post-new.php'])) {
        wp_enqueue_media();
    }
});
// Include the Home Page Editor (assuming it's named home-editor.php)
if ( file_exists( get_template_directory() . '/inc/home-editor.php' ) ) {
    require_once get_template_directory() . '/inc/home-editor.php';
}

// Include the About Page Editor
if ( file_exists( get_template_directory() . '/inc/about-editor.php' ) ) {
    require_once get_template_directory() . '/inc/about-editor.php';
}
if ( file_exists( get_template_directory() . '/inc/coach-editor.php' ) ) {
    require_once get_template_directory() . '/inc/coach-editor.php';
}
function cc_mime_types($mimes) {
  $mimes['svg'] = 'image/svg+xml';
  return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');
/**
 * Central Meta Box Controller
 */

add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'dashicons' );
});