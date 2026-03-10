<?php
/**
 * Template Name: Booking
 */
$featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');

get_header(); ?>

<section class="about-hero" style="background-image: url('<?php echo esc_url($featured_img); ?>');">
    <div class="hero-overlay-gradient"></div>
    <div class="para-container hero-content">
        <h1 class="hero-page-title"><?php the_title(); ?></h1>
    </div>
</section>

<section class="booking-system-wrap" style="    padding: 100px 0;">
    <div class="para-container">
        <?php 
        // DYNAMIC NATIVE CALL
        if(function_exists('render_luxury_booking')) {
            render_luxury_booking();
        } 
        ?>
    </div>
</section>

<?php get_footer(); ?>