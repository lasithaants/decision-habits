<?php
/**
 * Template Name: Home Page
 */
get_header(); 
?>

<main id="primary" class="site-main">
    <section class="para-hero-full">
        <div class="para-container hero-content-wrapper">
            <div class="hero-left">

            <!-- //  'hero'       => '1. Hero', -->
                <h1 class="hero-subtitle">
                    You don’t want less responsibility. You want more of yourself in it
                </h1>
               
                <p class="hero-description">
Decision Habits helps experienced
leaders build clarity, steadiness, and personal rhythm — so
growth feels aligned, not overwhelming.                <div class="hero-ctas">
                    <a href="#booking" class="para-btn para-btn-primary">Book a Session</a>
                    <a href="#programs" class="para-btn para-btn-secondary">Explore Programs</a>
                </div>
            </div>
            <p class="framework-subtitle">
    <?php echo get_post_meta(get_the_ID(), '_para_model_text', true); ?>
</p>
            

            <div class="para-scroll-indicator">
                <span>Scroll Down</span>
                <span class="arrow-down">↓</span>
            </div>
        </div>
    </section>

    <!-- Coach Profile Section -->
    <section class="para-coach-profile">
        <div class="para-container">
            <div class="coach-content">

       <!-- 'coach'      => '2. Coach Profile',  -->
                <div class="coach-left">
                    
                     <h2 class="section-title">Coach Profile</h2>
                    <h3 class="coach-name">Para Ekanayake – Founder & Principal Coach</h3>
                    <div class="quote-wrapper">
 
                    </div>
                   
                </div>
                
                <div class="coach-right">
                   
                    
                    <p class="coach-bio">
 When you’re the one people rely on, you don’t get to hesitate — but you rarely get space to process either. <br> <br>After 25+ years leading high-stakes operations across multiple countries and workforces ranging from 50 to over 15,000 people, I saw the same pattern: strong leaders don’t lack skill. They lack room to think clearly. <br> <br> Decision Habits was built from that reality — giving capable leaders the clarity, steadiness, and internal rhythm they need as responsibility grows. </p>

                     <blockquote class="coach-quote">
                        "I don't coach from theory. I coach from pressure."
                    </blockquote>
                   

                </div>
            </div>
             <div class="coach-highlights">
                        <div class="highlight-item">
                     <img src="<?php echo get_template_directory_uri(); ?>/assets/img/002-manager.svg" alt="">
                            <p>Former GM | Deputy CEO | State Continuous Improvement Lead</p>
                        </div>
                        <div class="highlight-item center-highlight">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/003-co-founder.svg" alt="">
                            <p>Multi-site operations & turnaround specialist</p>
                        </div>
                        <div class="highlight-item">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/001-business.svg" alt="">
                            <p>Lean, execution, and decision systems expert</p>
                        </div>
                    </div>
        </div>
    </section>

    <!-- Coaching Philosophy Section -->
    <section class="para-philosophy">
        <div class="philosophy-wrapper">
            <!-- Left Side - Visual -->
            <div class="philosophy-visual">
                <div class="philosophy-image-container">
                    <div class="philosophy-image-placeholder">
                        <div class="placeholder-content">
                          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/Capability-is-rarely-the-problem2-01.jpg" alt="Philosophy Visual">
                        </div>
                    </div>
                    <div class="philosophy-accent-box">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/profile-02.jpg" alt="Profile Image">
                    </div>
                    <div class="philosophy-decorative-line"></div>
                </div>
            </div>

            <!-- Right Side - Content -->
            <div class="philosophy-content">
                <div class="philosophy-inner">
                    <h2 class="philosophy-pretitle">Core Belief</h2>
                    <h3 class="philosophy-title">
                        Capability is rarely the problem.
                    </h3>
                            <!-- 'belief'     => '3. Core Belief', -->

                    <p class="philosophy-highlight">Decision habits under pressure are.</p>
                    
                    <p class="philosophy-description">
                        People stall, hesitate, overthink, or avoid decisions — not because they don't know what to do, but because clarity collapses when complexity and risk rise.
                    </p>
                    <div class="builds-grid">
                    <div class="build-card">
                        <div class="build-content">
                            <h5>Clear Thinking Under Uncertainty</h5>
                        </div>
                    </div>
                    
                    <div class="build-card">
                        <div class="build-content">
                            <h5>Faster, Higher-Quality Decisions</h5>
                        </div>
                    </div>
                    
                    <div class="build-card">
                        <div class="build-content">
                            <h5>Consistency Between Thinking, Action & Outcomes</h5>
                        </div>
                    </div>
                </div>
                </div>
            </div>

          
        </div>
    </section>
    <section class="coaching-model-section">
    <div class="para-container">
        <div class="model-header reveal-item">
            <h2 class="serif-text">Coaching Model</h2>
            <h3 class="framework-title">The Decision Habit Framework</h3>
            <p class="framework-subtitle">A structured approach to building consistent, high-quality decision-making habits</p>
        </div>
<!--         'model'      => '4. Coaching Model', -->
        <div class="framework-grid">
            <div class="step-card animate-card">
              
                <div class="step-content">
                    <h4 class="step-title">Long-Term Thinking</h4>
                    <ul class="step-list">
                        <li>Strategic clarity beyond immediate pressure</li>
                        <li>Trade-off awareness and consequence thinking</li>
                    </ul>
                </div>
            </div>

            <div class="step-card animate-card">
                <div class="step-content">
                    <h4 class="step-title">Structured Thinking <br>& Planning</h4>
                    <ul class="step-list">
                        <li>Breaking complexity into decision-ready components</li>
                        <li>Prioritisation, sequencing, and focus</li>
                    </ul>
                </div>
            </div>

            <div class="step-card animate-card">
                <div class="step-number-gap"></div>
                <div class="step-content">
                    <h4 class="step-title">Execution Thinking</h4>
                    <ul class="step-list">
                        <li>Turning decisions into committed action</li>
                        <li>Reducing delay, drift, and rework</li>
                    </ul>
                </div>
            </div>

            <div class="step-card animate-card">
                <div class="step-content">
                    <h4 class="step-title">People Thinking</h4>
                    <ul class="step-list">
                        <li>Decision ownership & Leadership presence</li>
                        <li>Aligning people to decisions</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- Coaching Model Section -->
<section class="impact-comparison-section dark-bg">
    <div class="para-container">
        <div class="impact-header-box reveal-item">
            <h2 class="serif-text light-text">Organisational Impact</h2>
            <h3 class="impact-subtitle gold-accent">Why Coaching Matters</h3>
        </div>
<!--         'impact'     => '5. Org Impact',
 -->
        <div class="impact-comparison-grid">
            <div class="impact-side stagnation-side animate-card">
                <div class="side-label">The Stagnation Loop</div>
                <h4 class="side-title serif-text">Why Organisations <br>Lose Momentum</h4>
                <ul class="comparison-list">
                    <li><span class="marker">✕</span> Slow, fragmented decision making</li>
                    <li><span class="marker">✕</span> Paralysis by over-analysis</li>
                    <li><span class="marker">✕</span> Systemic risk avoidance</li>
                    <li><span class="marker">✕</span> Chronic leadership fatigue</li>
                </ul>
            </div>

            <div class="impact-divider">
                <div class="divider-line"></div>
                <div class="divider-icon">✦</div>
                <div class="divider-line"></div>
            </div>

            <div class="impact-side transformation-side animate-card">
                <div class="side-label gold-accent">The Coaching Catalyst</div>
                <h4 class="side-title serif-text">What Professional <br>Coaching Changes</h4>
                <ul class="comparison-list">
                    <li><span class="marker gold-accent">✦</span> Decisive, high-speed execution</li>
                    <li><span class="marker gold-accent">✦</span> Radical ownership & accountability</li>
                    <li><span class="marker gold-accent">✦</span> Unshakable leadership presence</li>
                    <li><span class="marker gold-accent">✦</span> Performance that thrives under pressure</li>
                </ul>
            </div>
        </div>

        <div class="impact-outcome-box reveal-item">
            <p class="serif-text outcome-text">
                Scaling is not about adding more process — <br>
                <span class="gold-accent">it is about improving the quality and speed of every decision.</span>
            </p>
        </div>
    </div>
</section>
<section class="creative-reach-section dark-bg">
    <div class="para-container">
        
        <div class="reach-header reveal-item">
            <div class="header-main">
                <span class="eyebrow gold-accent">Reach & Impact</span>
                <h2 class="serif-text">Industries & Engagement</h2>
            </div>
            <p class="header-desc">Proven expertise across diverse sectors and high-stakes engagement models.</p>
        </div>

        <div class="reach-interactive-grid">
            <!--         'industries' => '6. Industries & Engagement', // Added this
 -->
            <div class="industry-sticky-side">
                <div class="industry-visual-card">
                    <h4 class="modern-subtitle">Industries Engaged</h4>
                    <div class="industry-ticker">
                        <div class="ticker-item">Manufacturing <span>✦</span></div>
                        <div class="ticker-item">Logistics & Supply Chain <span>✦</span></div>
                        <div class="ticker-item">FMCG <span>✦</span></div>
                        <div class="ticker-item">Finance & Shared Services <span>✦</span></div>
                        <div class="ticker-item">Operations-heavy Environments <span>✦</span></div>
                    </div>
                    <div class="visual-decor">
                        <div class="circle-blur"></div>
                    </div>
                </div>
            </div>

            <div class="engagement-scroll-side">
                
                <div class="engagement-step animate-card">
                    <div class="step-head">
                        <span class="step-index">01</span>
                        <h3 class="serif-text">Executive Coaching</h3>
                    </div>
                    <div class="step-body">
                        <p>One-on-one high-performance coaching for senior leaders navigating complex operational transitions.</p>
                       
                    </div>
                </div>

                <div class="engagement-step animate-card">
                    <div class="step-head">
                        <span class="step-index">02</span>
                        <h3 class="serif-text">Decision Workshops</h3>
                    </div>
                    <div class="step-body">
                        <p>Intensive team-based sessions designed to embed the Decision Habit Framework into organizational DNA.</p>
                        
                    </div>
                </div>

                <div class="engagement-step animate-card">
                    <div class="step-head">
                        <span class="step-index">03</span>
                        <h3 class="serif-text">CI Coaching</h3>
                    </div>
                    <div class="step-body">
                        <p>Long-term continuous improvement coaching to ensure leadership excellence is sustained, not temporary.</p>
                        
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<section class="impact-metrics-section dark-bg">
    <div class="para-container">
        <div class="metrics-grid">
            <div class="metric-item animate-card">
                <div class="metric-number-wrapper">
                    <span class="counter" data-target="50">0</span><span class="suffix">+</span>
                </div>
                <p class="metric-label gold-accent">Organisations <br>Coached</p>
            </div>

            <div class="metric-item animate-card">
                <div class="metric-number-wrapper">
                    <span class="counter" data-target="300">0</span><span class="suffix">+</span>
                </div>
                <p class="metric-label gold-accent">Leaders <br>Supported</p>
            </div>

            <div class="metric-item animate-card">
                <div class="metric-number-wrapper">
                    <span class="counter" data-target="15">0</span><span class="suffix">+</span>
                </div>
                <div class="metric-info">
                    <p class="metric-label gold-accent">Countries <br>Impacted</p>
                    <span class="metric-subtext">Australia, Asia, Middle East</span>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="editorial-testimonials-section light-bg">
    <div class="para-container">
        <div class="testimonial-header">
            <h2 class="serif-text">Client Stories</h2>
        </div>

        <div class="swiper testimonial-swiper">
            <div class="swiper-wrapper">
                
                <div class="swiper-slide">
                    <div class="testimonial-inner">
                        <div class="quote-icon gold-accent">“</div>
                        <blockquote class="serif-text">Decision clarity under pressure transformed how our leadership team operates. We've cut cycle time by 40%.</blockquote>
                        <div class="author-info">
                            <span class="author-name">Sarah Chen</span>
                            <span class="author-role">COO, Manufacturing</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="testimonial-inner">
                        <div class="quote-icon gold-accent">“</div>
                        <blockquote class="serif-text">The coaching restored leadership confidence. My team now takes ownership of outcomes instead of hesitating.</blockquote>
                        <div class="author-info">
                            <span class="author-name">Michael Torres</span>
                            <span class="author-role">Director, Logistics</span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="slider-controls-container">
                <div class="swiper-button-prev nav-arrow">Prev</div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next nav-arrow">Next</div>
            </div>
        </div>
    </div>
</section>
    <!-- Social Proof & Reviews Section -->


    <!-- Thought Leadership Section -->
    <section class="para-thought-leadership">
        <div class="para-container">
            <div class="thought-header">
                <h2 class="section-title">Thought Leadership</h2>
                <h3 class="thought-title">Insights & Learning</h3>
                <p class="thought-subtitle">Deep insights into decision-making under pressure</p>
            </div>

            <div class="thought-content">
                <!-- Blog Snippets -->
               <div class="blog-section">
                    
                    <div class="blog-grid">
                        <?php
                        // 1. Define the query to get the latest 3 posts
                        $args = array(
                            'post_type'      => 'post',
                            'posts_per_page' => 3,
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        );

                        $query = new WP_Query( $args );

                        // 2. The Loop
                        if ( $query->have_posts() ) :
                            while ( $query->have_posts() ) : $query->the_post(); ?>
                                
                                <article id="post-<?php the_ID(); ?>" <?php post_class('blog-card'); ?>>
                                    <div class="blog-image">
                                        <?php if ( has_post_thumbnail() ) : ?>
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail( 'para-grid' ); // Using the image size from your functions.php ?>
                                            </a>
                                        <?php else : ?>
                                            <div class="image-placeholder">
                                                <i class="dashicons dashicons-media-text"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="blog-content">
                                        <span class="blog-category">
                                            <?php 
                                            $categories = get_the_category();
                                            if ( ! empty( $categories ) ) {
                                                echo esc_html( $categories[0]->name );
                                            }
                                            ?>
                                        </span>
                                        
                                        <h5 class="blog-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h5>
                                        
                                        <p class="blog-excerpt">
                                            <?php echo wp_trim_words( get_the_excerpt(), 15, '...' ); ?>
                                        </p>
                                        
                                        <a href="<?php the_permalink(); ?>" class="blog-link">Read Article →</a>
                                    </div>
                                </article>

                            <?php endwhile;
                            wp_reset_postdata(); // 3. Restore original Post Data
                        else : ?>
                            <p><?php esc_html_e( 'No posts found.', 'para' ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Videos Section -->
                
            </div>

            <!-- Founder Video -->
            <div class="founder-video-section">
                <div class="founder-intro">
                    <h4 class="founder-heading">A Message From Para</h4>
                    <p class="founder-subtitle">Founder & Principal Coach</p>
                </div>

                <div class="founder-video">
                    <div class="video-wrapper">
                        <div class="video-thumbnail-large">
                            <i class="dashicons dashicons-format-video"></i>
                            <span class="play-button-large">▶</span>
                        </div>
                        <p class="video-label">Why Decision Habit Exists</p>
                    </div>
                </div>
            </div>

 
        </div>
    </section>
</main>

<?php get_footer(); ?>
