<?php
/**
 * Template Name: Home Page
 */
get_header(); 
$post_id = get_the_ID();
$featured_img_url = get_the_post_thumbnail_url($post_id, 'full');
// Fallback image if none is set
if (!$featured_img_url) {
    $featured_img_url = get_template_directory_uri() . '/assets/img/hero-fallback.jpg';
}
?>

<main id="primary" class="site-main">
<section class="para-hero-full" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo esc_url($featured_img_url); ?>'); background-size: cover; background-position: center;">
    <div class="para-container hero-content-wrapper">
        
        <div class="hero-left">
            <h1 class="hero-subtitle">
                <?php echo esc_html(get_post_meta(get_the_ID(), '_para_hero_title', true)); ?>
            </h1>
            
            <p class="hero-description">  
                <?php echo esc_html(get_post_meta(get_the_ID(), '_para_hero_subtitle', true)); ?>
            </p>

            <div class="hero-ctas">
                <a href="#booking" class="para-btn para-btn-primary">Book a Session</a>
                <a href="#programs" class="para-btn para-btn-secondary">Explore Programs</a>
            </div>
        </div>

        <div class="hero-right-signature">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/signature.svg" alt="Signature" class="hero-sig-svg">
        </div>

        <div class="para-scroll-indicator">
            <p>Scroll Down</p>
            <div class="arrow-down">↓</div>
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
<?php 
                        $bio = get_post_meta($post_id, '_para_coach_description', true);
                        echo wp_kses_post($bio); 
                        ?>
                     <blockquote class="coach-quote">
                        "I don't coach from theory. I coach from pressure."
                    </blockquote>
                   

                </div>
            </div>
            <div class="coach-highlights">
                <?php for ($i = 1; $i <= 3; $i++) : 
                    $img_id = get_post_meta($post_id, "_para_coach_highlight_img_$i", true);
                    $text = get_post_meta($post_id, "_para_coach_highlight_text_$i", true);
                    $img_url = wp_get_attachment_image_url($img_id, 'full');
                    if ($text) :
                ?>
                    <div class="highlight-item <?php echo ($i == 2) ? 'center-highlight' : ''; ?>">
                        <?php if ($img_url) : ?>
                            <img src="<?php echo esc_url($img_url); ?>" alt="Highlight Icon">
                        <?php endif; ?>
                        <p><?php echo esc_html($text); ?></p>
                    </div>
                <?php endif; endfor; ?>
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
   <?php echo esc_html(get_post_meta($post_id, '_para_belief_desc', true)); ?>                    </p>
                    <div class="builds-grid">
                        <?php 
                        $beliefs = get_post_meta($post_id, '_para_belief_list_items', true);
                        if (!empty($beliefs) && is_array($beliefs)) :
                            foreach ($beliefs as $belief) : ?>
                            <div class="build-card">
                                <div class="build-content">
                                    <h5><?php echo esc_html($belief); ?></h5>
                                </div>
                            </div>
                        <?php endforeach; endif; ?>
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
            <p class="framework-subtitle"><?php echo esc_html(get_post_meta($post_id, '_para_model_heading', true)); ?></p>
        </div>
<!--         'model'      => '4. Coaching Model', -->
       
          <div class="framework-grid">
                <?php for ($i = 1; $i <= 4; $i++) : 
                    $col_h = get_post_meta($post_id, "_para_model_col_h_$i", true);
                    $col_list = get_post_meta($post_id, "_para_model_col_list_$i", true);
                    if ($col_h) :
                ?>
                <div class="step-card animate-card">
                    <div class="step-content">
                        <h4 class="step-title"><?php echo esc_html($col_h); ?></h4>
                        <?php if (!empty($col_list)) : ?>
                        <ul class="step-list">
                            <?php foreach ($col_list as $item) : ?>
                                <li><?php echo esc_html($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; endfor; ?>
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
                <?php for ($i = 1; $i <= 2; $i++) : 
                    $side_class = ($i == 1) ? 'stagnation-side' : 'transformation-side';
                    $marker = ($i == 1) ? '✕' : '✦';
                    $marker_class = ($i == 1) ? '' : 'gold-accent';
                ?>
                <div class="impact-side <?php echo $side_class; ?> animate-card">
                    <div class="side-label <?php echo $marker_class; ?>"><?php echo esc_html(get_post_meta($post_id, "_para_imp_sh$i", true)); ?></div>
                    <h4 class="side-title serif-text"><?php echo nl2br(esc_html(get_post_meta($post_id, "_para_imp_h$i", true))); ?></h4>
                    <ul class="comparison-list">
                        <?php 
                        $imp_list = get_post_meta($post_id, "_para_imp_list_$i", true);
                        if (!empty($imp_list)) : foreach ($imp_list as $item) : ?>
                            <li><span class="marker <?php echo $marker_class; ?>"><?php echo $marker; ?></span> <?php echo esc_html($item); ?></li>
                        <?php endforeach; endif; ?>
                    </ul>
                </div>

                <?php if ($i == 1) : ?>
                <div class="impact-divider">
                    <div class="divider-line"></div>
                    <div class="divider-icon">✦</div>
                    <div class="divider-line"></div>
                </div>
                <?php endif; ?>
                <?php endfor; ?>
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
                    <?php 
                    $steps = get_post_meta($post_id, '_para_engagement_steps', true);

                    // 1. Check if $steps is actually an array and not empty
                    if (is_array($steps) && !empty($steps)) : 
                        foreach ($steps as $count => $step) : 
                            
                            // 2. Ensure title and desc exist to avoid "Undefined Index" errors
                            $step_title = isset($step['title']) ? $step['title'] : '';
                            $step_desc  = isset($step['desc']) ? $step['desc'] : '';
                            
                            // 3. Skip if both are empty
                            if (empty($step_title) && empty($step_desc)) continue;
                    ?>
                        <div class="engagement-step animate-card">
                            <div class="step-head">
                                <span class="step-index"><?php echo str_pad($count + 1, 2, '0', STR_PAD_LEFT); ?></span>
                                <h3 class="serif-text"><?php echo esc_html($step_title); ?></h3>
                            </div>
                            <div class="step-body">
                                <p><?php echo nl2br(esc_html($step_desc)); ?></p>
                            </div>
                        </div>
                    <?php 
        endforeach; 
    endif; 
    ?>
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
