<?php
/**
 * Template Name: Pricing Page
 */
$featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');

get_header(); ?>
<section class="about-hero" style="background-image: url('<?php echo esc_url($featured_img); ?>');">
    <div class="hero-overlay-gradient"></div>
    
    <div class="para-container hero-content">  <h1 class="serif-display reveal-text">Grow with Para Programs</h1>
         <span>Focused Growth</span> / <span>Leadership Accelerator</span> / <span>Transformational Mastery</span>
    </div>
</section>



<section class="pricing-section obsidian-bg">
    <div class="para-container">
        <div class="section-intro">
            <h2 class="serif-text gold-accent">Leadership Coaching</h2>
            <p class="section-tagline">Spaces for leaders to think, align, and execute with precision.</p>
        </div>

        <div class="luxury-program-stack">
            <div class="stack-item animate-up">
                <div class="stack-info">
                    <span class="stack-num">01</span>
                    <h3>The Clarity Reset</h3>
                    <p>4 Sessions | 4–6 Weeks</p>
                </div>
                <div class="stack-details">
                    <p>Focus: Mental noise reduction and internal alignment.</p>
                </div>
                <div class="stack-action">
                    <a href="#contact" class="submit-btn gold-accent-bg">Enquire</a>
                </div>
            </div>

            <div class="stack-item featured animate-up">
                <div class="stack-info">
                    <span class="stack-num gold-text">02</span>
                    <h3>The Steady Leader</h3>
                    <p>8 Sessions | 8–10 Weeks</p>
                </div>
                <div class="stack-details">
                    <p>Build internal steadiness and decision rhythm under complexity.</p>
                </div>
                <div class="stack-action">
                    <a href="#contact" class="submit-btn gold-accent-bg">Start Program</a>
                </div>
            </div>

            <div class="stack-item premium animate-up">
                <div class="stack-info">
                    <span class="stack-num">04</span>
                    <h3>Executive Partnership</h3>
                    <p>6 Months Ongoing</p>
                </div>
                <div class="stack-details">
                    <p>On-demand thinking partnership and monthly deep work sessions.</p>
                </div>
                <div class="stack-action">
                    <a href="#contact" class="submit-btn gold-accent-bg">Request Briefing</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="facilitation-grid-section light-bg">
    <div class="para-container">
        <h2 class="serif-text dark-text">Leadership Facilitation</h2>
        <div class="fac-menu-layout">
            <div class="fac-row">
                <div class="fac-label">Half-Day</div>
                <div class="fac-content">
                    <h4>Leadership Alignment Sprint</h4>
                    <p>For teams needing clarity and shared direction.</p>
                </div>
            </div>
            <div class="fac-row">
                <div class="fac-label">Full-Day</div>
                <div class="fac-content">
                    <h4>Decision Rhythm Workshop</h4>
                    <p>Build structured team decision habits and accountability.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>