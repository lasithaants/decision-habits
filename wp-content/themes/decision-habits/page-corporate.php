<?php
/**
 * Template Name: Contact Us Page
 */

$featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');

get_header(); ?>
<section class="about-hero" style="background-image: url('<?php echo esc_url($featured_img); ?>');">
    <div class="hero-overlay-gradient"></div>
    
    <div class="para-container hero-content">
        <h1 class="hero-page-title"><?php the_title(); ?></h1>
    </div>
</section>


<section class="corporate-needs-grid light-theme-bg">
    <div class="para-container">
        <div class="section-intro">
            <h2 class="serif-text dark-text">Designed For Organisations That Need:</h2>
        </div>
        
        <div class="image-card-row">
            <div class="luxury-image-card animate-card">
                <div class="card-img-wrap" style="background-image: url(http://localhost/decision-habits/wp-content/uploads/2026/03/Whisk_eb1931ea27014c29182423305ff34660eg-e1772684938549.png);">
                    </div>
                <div class="card-text-overlay">
                    <span class="card-num">01</span>
                    <h3>Faster decisions</h3>
                    <p>We eliminate the lag between strategic intent and market action by optimizing your team's cognitive velocity.</p>
                </div>
            </div>

            <div class="luxury-image-card animate-card">
                <div class="card-img-wrap" style="background-image: url(http://localhost/decision-habits/wp-content/uploads/2026/03/Whisk_eb1931ea27014c29182423305ff34660eg-e1772684938549.png);">
                    </div>
                <div class="card-text-overlay">
                    <span class="card-num">02</span>
                    <h3>Stronger execution</h3>
                    <p>Moving beyond theory to build a rigorous operational cadence that ensures every directive is met with precision.</p>
                </div>
            </div>

            <div class="luxury-image-card animate-card">
                <div class="card-img-wrap" style="background-image: url(http://localhost/decision-habits/wp-content/uploads/2026/03/Whisk_eb1931ea27014c29182423305ff34660eg-e1772684938549.png);">
                    </div>
                <div class="card-text-overlay">
                    <span class="card-num">03</span>
                    <h3>Leadership alignment</h3>
                    <p>Unifying fragmented silos into a singular execution culture with a shared language of accountability.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="intel-matrix-section dark-bg">
    <div class="para-container">
        <div class="matrix-split">
            <div class="matrix-visual reveal-item">
                <div class="chart-container-luxury">
                    <h4 class="gold-accent eyebrow">Decision Architecture</h4>
                    
                    <p class="chart-caption">Our model visualizes the transition from fragmented silos to unified execution discipline.</p>
                </div>
            </div>
            <div class="matrix-text-list">
                <h2 class="serif-text light-text">Focus Areas:</h2>
                <div class="focus-entry animate-card">
                    <h4 class="gold-accent">Decision capability at leadership levels</h4>
                    <p>Developing the cognitive architecture required for senior leaders to make high-stakes choices with speed and accuracy.</p>
                </div>
                <div class="focus-entry animate-card">
                    <h4 class="gold-accent">Execution discipline</h4>
                    <p>Instilling the operational habits and frameworks necessary to turn boardroom strategy into measurable results.</p>
                </div>
                <div class="focus-entry animate-card">
                    <h4 class="gold-accent">Accountability culture</h4>
                    <p>Designing ownership models where performance is tracked, results are celebrated, and friction is eliminated.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="delivery-menu-section light-theme-bg">
    <div class="para-container">
        <div class="menu-header reveal-item">
            <h2 class="serif-text">Delivery Formats:</h2>
        </div>
        
        <div class="menu-grid">
            <div class="menu-item reveal-item">
                <span class="menu-tag">Bespoke</span>
                <h3>Leadership team coaching</h3>
                <p>An intensive partnership for C-suite and senior boards to align vision with systemic execution.</p>
            </div>
            <div class="menu-item reveal-item">
                <span class="menu-tag">Outcome-Focused</span>
                <h3>Decision-making workshops</h3>
                <p>High-impact, laboratory-style sessions designed to resolve specific, live operational bottlenecks.</p>
            </div>
            <div class="menu-item reveal-item">
                <span class="menu-tag">Pipeline</span>
                <h3>Operational leadership development</h3>
                <p>Building a deep bench of decision-ready leaders through continuous operational mastery programs.</p>
            </div>
        </div>
    </div>
</section>

<section class="results-signature dark-bg">
    <div class="para-container text-center">
        <div class="signature-box reveal-item">
            <h2 class="serif-display gold-accent">Results:</h2>
            <div class="result-ticker">
                <span>Reduced decision latency</span> / <span>Clear ownership</span> / <span>Measurable operational improvement</span>
            </div>
            <p class="results-body">We don't just coach; we re-engineer the way your organization moves. Our focus is on the tangible ROI of speed and clarity.</p>
            <a href="<?php echo site_url('/contact'); ?>" class="luxury-outline-btn">Request a Corporate Briefing</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>