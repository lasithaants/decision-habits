<?php
/**
 * Template Name: Faq Us Page
 */

$featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');

get_header(); ?>
<section class="about-hero" style="background-image: url('<?php echo esc_url($featured_img); ?>');">
    <div class="hero-overlay-gradient"></div>
    
    <div class="para-container hero-content">
        <h1 class="hero-page-title"><?php the_title(); ?></h1>
    </div>
</section>
<section class="faq-hero-section light-theme-bg">
    <div class="para-container">
        <div class="faq-header reveal-item">
            <span class="section-index gold-accent">Support</span>
            <h1 class="serif-text dark-text">Frequently Asked Questions</h1>
            <p class="faq-subtitle">Clear answers on the Decision Habit methodology and engagement logistics.</p>
        </div>

        <div class="faq-categories">
            <button class="faq-filter active" data-filter="all">All</button>
            <button class="faq-filter" data-filter="coaching">Coaching</button>
            <button class="faq-filter" data-filter="programs">Programs</button>
            <button class="faq-filter" data-filter="corporate">Corporate Engagement</button>
            <button class="faq-filter" data-filter="scheduling">Scheduling & Payment</button>
        </div>

        <div class="faq-accordion-container">
    <div class="faq-group" data-category="coaching">
        <div class="faq-item">
            <button class="faq-question serif-text">
                How does 1-on-1 coaching differ from traditional mentoring? 
                <span class="faq-icon-wrapper">
                    <span class="line horizontal"></span>
                    <span class="line vertical"></span>
                </span>
            </button>
            <div class="faq-answer">
                <div class="answer-inner">
                    <p>While mentoring focuses on sharing past experiences, our coaching is built on the Decision Habit Framework—a structured methodology to improve your real-time execution and leadership presence under pressure.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="faq-group" data-category="programs">
        <div class="faq-item">
            <button class="faq-question serif-text">
                What is the duration of the Team Decision Program? 
                <span class="faq-icon-wrapper">
                    <span class="line horizontal"></span>
                    <span class="line vertical"></span>
                </span>
            </button>
            <div class="faq-answer">
                <div class="answer-inner">
                    <p>The standard high-impact program runs for 12 weeks, including intensive workshops and systemic accountability audits to ensure habits are permanently embedded.</p>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>
</section>
<?php get_footer(); ?>