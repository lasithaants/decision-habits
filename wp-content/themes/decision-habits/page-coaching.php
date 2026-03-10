<?php
/**
 * Template Name: Coaching Page
 */

get_header();

// Get the featured image for the hero background
$featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');
$post_id = get_the_id();
?>

<section class="about-hero" style="background-image: url('<?php echo esc_url($featured_img); ?>');">
    <div class="hero-overlay-gradient"></div>
    
    <div class="para-container hero-content">
        <h1 class="hero-page-title"><?php the_title(); ?></h1>
    </div>
</section>


<section class="target-audience-section" style="padding: 80px 0; background: #fff;">
    <div class="para-container">
        <div class="section-header" style="margin-bottom: 40px;">
            <span class="gold-accent" style="text-transform: uppercase; font-weight: bold;">[02] Ideal For</span>
            <h2 class="serif-text" style="font-size: 2.5rem; color: #1a1a1a;">Is This Coaching Right for You?</h2>
        </div>
        <div class="target-content-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center;">
            <div class="target-text rich-text">
                <?php 
                $who_for = get_post_meta($post_id, '_para_coach_who_for', true);
                echo apply_filters('the_content', $who_for); 
                ?>
            </div>
            <div class="target-image">
                <div style="background: #f0f0f0; height: 400px; border-radius: 4px;"></div>
            </div>
        </div>
    </div>
</section>

<section class="benefits-section dark-bg" style="padding: 80px 0; background: #111; color: #fff;">
    <div class="para-container">
        <div class="section-header" style="margin-bottom: 50px; text-align: center;">
            <span class="gold-accent" style="text-transform: uppercase;">[04] Outcomes</span>
            <h2 class="serif-text" style="font-size: 2.5rem;">What You Will Gain</h2>
        </div>
        <div class="benefits-rich-content" style="max-width: 800px; margin: 0 auto;">
            <?php 
            $gains = get_post_meta($post_id, '_para_coach_gains', true);
            echo apply_filters('the_content', $gains); 
            ?>
        </div>
    </div>
</section>

<section class="process-section" style="padding: 80px 0; background: #fafafa;">
    <div class="para-container">
        <div class="section-header" style="margin-bottom: 50px;">
            <span class="gold-accent" style="text-transform: uppercase;">[05] Methodology</span>
            <h2 class="serif-text" style="font-size: 2.5rem;">The Coaching Process</h2>
        </div>
        <div class="process-steps-content">
            <?php 
            $process = get_post_meta($post_id, '_para_coach_process', true);
            echo apply_filters('the_content', $process); 
            ?>
        </div>
    </div>
</section>

<section class="packages-section" style="padding: 80px 0;">
    <div class="para-container">
        <h2 class="serif-text text-center" style="margin-bottom: 40px;">Coaching Packages</h2>
        <div class="package-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div class="package-card" style="border: 1px solid #ddd; padding: 40px; border-top: 4px solid #D4AF37;">
                <h3>Starter Coaching</h3>
                <p>Ideal for immediate clarity on a specific challenge.</p>
                <ul style="margin: 20px 0; padding-left: 20px;">
                    <li>4 One-on-One Sessions</li>
                    <li>1 Month Priority Support</li>
                    <li>Basic Decision Frameworks</li>
                </ul>
                <a href="#booking" class="para-btn-primary" style="display:inline-block; padding: 12px 25px; background: #D4AF37; color: #fff; text-decoration: none;">Inquire Now</a>
            </div>
            <div class="package-card" style="border: 1px solid #ddd; padding: 40px; border-top: 4px solid #1a1a1a;">
                <h3>Growth Coaching</h3>
                <p>Long-term partnership for sustained leadership growth.</p>
                <ul style="margin: 20px 0; padding-left: 20px;">
                    <li>8-12 One-on-One Sessions</li>
                    <li>3 Months Priority Support</li>
                    <li>Full Strategy Development</li>
                </ul>
                <a href="#booking" class="para-btn-secondary" style="display:inline-block; padding: 12px 25px; border: 1px solid #1a1a1a; color: #1a1a1a; text-decoration: none;">Inquire Now</a>
            </div>
        </div>
    </div>
</section>

<section class="faq-section dark-bg" style="padding: 100px 0; background: #000; color: #fff;">
    <div class="para-container" style="max-width: 900px;">
        <div class="section-header" style="text-align: center; margin-bottom: 60px;">
            <span class="gold-accent" style="text-transform: uppercase; letter-spacing: 2px;">Common Inquiries</span>
            <h2 class="serif-text" style="font-size: 3rem; margin-top: 10px;">Frequently Asked Questions</h2>
        </div>

        <div class="para-accordion">
            <?php 
            $faq_content = get_post_meta(get_the_ID(), '_para_coach_faq', true);
            // We apply the content filter to the raw editor data
            $formatted_faq = apply_filters('the_content', $faq_content); 
            
            if (!empty($formatted_faq)) :
                echo $formatted_faq; // This outputs the editor content
            else :
            ?>
                <div class="accordion-item">
                    <button class="accordion-header">
                        <span>Who is 1-on-1 coaching for?</span>
                        <span class="icon">+</span>
                    </button>
                    <div class="accordion-body">
                        <p>Our coaching is designed for experienced leaders and executives navigating high-stakes environments who need clarity and a personal rhythm.</p>
                    </div>
                </div>

                <div class="accordion-item">
                    <button class="accordion-header">
                        <span>How long are the sessions?</span>
                        <span class="icon">+</span>
                    </button>
                    <div class="accordion-body">
                        <p>Standard sessions last between 45 to 60 minutes, depending on the focus of the day's strategy.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="booking" class="booking-section" style="padding: 80px 0; background: #D4AF37;">
    <div class="para-container text-center" style="color: #fff;">
        <h2 class="serif-text" style="font-size: 2.5rem; margin-bottom: 20px;">Ready to Start?</h2>
        <p style="margin-bottom: 30px;">Book your discovery call to see if we are a good fit for your goals.</p>
        <div class="form-container" style="max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 4px; color: #333;">
            <p style="font-style: italic;">Contact form integration goes here...</p>
        </div>
    </div>
</section>

<?php get_footer(); ?>