<?php
/**
 * Template Name: Program Week Page
 */

$featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');

get_header(); ?>
<section class="about-hero" style="background-image: url('<?php echo esc_url($featured_img); ?>');">
    <div class="hero-overlay-gradient"></div>
    
    <div class="para-container hero-content">
        <h1 class="hero-page-title"><?php the_title(); ?></h1>
    </div>
</section>
<section class="exec-hero dark-bg">
    <div class="video-container">
        <video autoplay muted loop playsinline class="hero-video">
            <source src="your-leadership-clip.mp4" type="video/mp4">
        </video>
        <div class="video-overlay-obsidian"></div>
    </div>
    
    <div class="para-container hero-content-center">
        <span class="eyebrow gold-accent">Executive Excellence</span>
        <h1 class="serif-text">Executive Coaching</h1>
        <p class="lead-text">For leaders who want to strengthen how they think, respond, and grow.</p>
    </div>
</section>
<section class="service-details-section obsidian-bg">
    <div class="para-container">
        
        <div class="service-row reveal-item">
            <div class="service-img" style="background-image: url('exec-1.jpg');"></div>
            <div class="service-copy">
                <h3 class="gold-accent">Executive Coaching</h3>
                <p>Personalized 1-on-1 coaching to help leaders unlock their decision-making potential.</p>
            </div>
        </div>

        <div class="service-row reverse reveal-item">
            <div class="service-copy">
                <h3 class="gold-accent">Leadership Decision-Making</h3>
                <p>Learn structured frameworks to act confidently under pressure.</p>
            </div>
            <div class="service-img" style="background-image: url('decision-making.jpg');"></div>
        </div>

        <div class="service-dual-grid">
            <div class="grid-item reveal-item">
                <h4>Habit-Building</h4>
                <p>Strengthen leadership habits to sustain peak performance.</p>
            </div>
            <div class="grid-item reveal-item">
                <h4>Business Transformation</h4>
                <p>Guidance for executives and teams to drive measurable business results.</p>
            </div>
        </div>

    </div>
</section>
<section class="booking-integration dark-bg">
    <div class="para-container">
        <div class="booking-cta-header">
            <h2 class="serif-text">Start the Conversation</h2>
            <p>1-on-1, Group Coaching, and Workshops available online or physically.</p>
        </div>
        
        <?php 
        // DYNAMIC NATIVE CALL
        if(function_exists('render_luxury_booking')) {
            render_luxury_booking();
        } 
        ?>
        
        <p class="sms-notice">Note: Email confirmation follows inquiry; SMS is not included at this stage.</p>
    </div>
</section>
</section>
<section class="objective-architectural-section light-theme-bg">
    <div class="para-container">
        <div class="objective-split">
            
            <div class="objective-visual reveal-item">
                <div class="image-inner animate-card">
                    <div class="objective-img-bg" style="background-image: url('http://localhost/decision-habits/wp-content/uploads/2026/03/Whisk_eb1931ea27014c29182423305ff34660eg-e1772684938549.png');"></div>
                    <div class="image-accent-border"></div>
                </div>
            </div>

            <div class="objective-content">
                <span class="eyebrow gold-accent reveal-item">The Core Intent</span>
                <h2 class="serif-text dark-text reveal-item">Program Objective:</h2>
                
                <div class="objective-statement reveal-item">
                    <h3 class="serif-display-small">Build repeatable decision habits that hold under pressure.</h3>
                </div>

                <div class="objective-body-text reveal-item">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                </div>

                <div class="objective-signature reveal-item">
                    <div class="sig-line gold-accent-bg"></div>
                    <p class="modern-subtitle">Strategic Clarity at Scale</p>
                </div>
            </div>

        </div>
    </div>
</section>
<section class="structure-section light-theme-bg">
    <div class="para-container">
        <div class="section-header-split reveal-item">
            <div class="title-area">
                <span class="eyebrow gold-accent">The Roadmap</span>
                <h2 class="serif-text dark-text">Program Structure</h2>
            </div>
            <div class="desc-area">
                <p class="thin-text">An 8-week intensive designed to evolve cognitive habits through structural discipline and operational accountability.</p>
            </div>
        </div>

        <div class="program-architecture-grid">
            <?php 
            $roadmap = [
                [
                    'weeks' => '1–2',
                    'title' => 'Decision Awareness & Profiling',
                    'desc'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Auditing subconscious bias and identifying triggers within your leadership DNA.',
                    'img'   => 'http://localhost/decision-habits/wp-content/uploads/2026/03/Decision.jpeg' // Replace with actual image path
                ],
                [
                    'weeks' => '3–4',
                    'title' => 'Structured Thinking & Trade-Offs',
                    'desc'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Implementing rigorous frameworks for complex variables and strategic trade-offs.',
                    'img'   => 'http://localhost/decision-habits/wp-content/uploads/2026/03/website-e1772690004344.jpeg'
                ],
                [
                    'weeks' => '5–6',
                    'title' => 'Execution & Ownership',
                    'desc'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Bridging the gap between the choice and the discipline of execution.',
                    'img'   => 'http://localhost/decision-habits/wp-content/uploads/2026/03/website-e1772690004344.jpeg'
                ],
                [
                    'weeks' => '7–8+',
                    'title' => 'People Alignment & Sustainment',
                    'desc'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Scaling the habit to your broader team for long-term operational ROI.',
                    'img'   => 'http://localhost/decision-habits/wp-content/uploads/2026/03/website-e1772690004344.jpeg'
                ]
            ];
            foreach($roadmap as $item): ?>
                <div class="architecture-card animate-card">
                    <div class="card-image-wrap">
                        <div class="card-image-bg" style="background-image: url('<?php echo $item['img']; ?>');"></div>
                        <div class="card-overlay"></div>
                        <div class="card-week-badge"><?php echo $item['weeks']; ?></div>
                    </div>
                    <div class="card-body">
                        <h3 class="serif-text"><?php echo $item['title']; ?></h3>
                        <p class="card-lorem"><?php echo $item['desc']; ?></p>
                        <div class="card-footer">
                            <div class="footer-line gold-accent-bg"></div>
                            <span class="footer-tag">Module Active</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="outcomes-premium-section dark-bg">
    <div class="para-container">
        <div class="outcomes-header text-center reveal-item">
            <span class="eyebrow gold-accent">The Result of Mastery</span>
            <h2 class="serif-display gold-accent">Program Outcomes</h2>
        </div>

        <div class="outcomes-interactive-grid">
            
            <div class="outcome-card animate-card">
                <div class="outcome-visual">
                    <span class="outcome-num">01</span>
                    <div class="visual-line gold-accent-bg"></div>
                </div>
                <div class="outcome-info">
                    <h3 class="light-text">Faster, clearer decisions</h3>
                    <p>Eliminate organizational drag by reducing decision latency. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>
            </div>

            <div class="outcome-card animate-card">
                <div class="outcome-visual">
                    <span class="outcome-num">02</span>
                    <div class="visual-line gold-accent-bg"></div>
                </div>
                <div class="outcome-info">
                    <h3 class="light-text">Strong execution follow-through</h3>
                    <p>Bridge the gap between strategic intent and operational reality. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>
            </div>

            <div class="outcome-card animate-card">
                <div class="outcome-visual">
                    <span class="outcome-num">03</span>
                    <div class="visual-line gold-accent-bg"></div>
                </div>
                <div class="outcome-info">
                    <h3 class="light-text">Reduced cognitive load</h3>
                    <p>Free up mental bandwidth for high-stakes leadership. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>
            </div>

        </div>
    </div>
</section>
<section class="ideal-section light-theme-bg">
    <div class="para-container">
        <div class="section-header-split reveal-item">
            <div class="title-area">
                <span class="eyebrow gold-accent">Target Profiles</span>
                <h2 class="serif-text dark-text">Ideal For:</h2>
            </div>
            <div class="desc-area">
                <p class="thin-text">This program is curated for those operating in high-stakes environments where decision quality directly impacts organizational trajectory.</p>
            </div>
        </div>

        <div class="ideal-luxury-grid">
            
            <div class="ideal-persona-card animate-card">
                <div class="card-image-overlay" style="background-image: url('http://localhost/decision-habits/wp-content/uploads/2026/03/Leaders2-e1772690502565.jpeg');"></div>
                <div class="card-content">
                    <h3 class="serif-text">Leaders transitioning roles</h3>
                    <p class="card-lorem">Establishing authority and cognitive framework within the first 90 days of a new executive mandate.</p>
                    <div class="card-accent-line gold-accent-bg"></div>
                </div>
            </div>

            <div class="ideal-persona-card animate-card">
                <div class="card-image-overlay" style="background-image: url('http://localhost/decision-habits/wp-content/uploads/2026/03/Leaders3-e1772690514524.jpeg');"></div>
                <div class="card-content">
                    <h3 class="serif-text">Teams under delivery pressure</h3>
                    <p class="card-lorem">Optimizing collective decision speed for departments facing aggressive deadlines and market volatility.</p>
                    <div class="card-accent-line gold-accent-bg"></div>
                </div>
            </div>

            <div class="ideal-persona-card animate-card">
                <div class="card-image-overlay" style="background-image: url('http://localhost/decision-habits/wp-content/uploads/2026/03/Decision-2.jpeg');"></div>
                <div class="card-content">
                    <h3 class="serif-text">High-potential professionals</h3>
                    <p class="card-lorem">Accelerating the transition from tactical management to strategic leadership through habit engineering.</p>
                    <div class="card-accent-line gold-accent-bg"></div>
                </div>
            </div>

        </div>

    </div>
</section>

<?php get_footer(); ?>