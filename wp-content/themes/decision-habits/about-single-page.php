<?php
/**
 * Template Name: About Us Page
 */
$featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');
$video_url = get_post_meta(get_the_ID(), '_founder_video_url', true);
$thumb_id  = get_post_meta(get_the_ID(), '_founder_video_thumb_id', true);

$post_id = get_the_ID();
$thumb_id = get_post_meta($post_id, '_abt_video_thumb_id', true);

if ( $thumb_id ) {
    // 'full' gets the original size. You can also use 'large', 'medium', or 'thumbnail'
    $image_url = wp_get_attachment_image_url( $thumb_id, 'full' );
}

$bg_image  = wp_get_attachment_url($thumb_id) ?: get_template_directory_uri() . '/assets/img/founder.jpg';
get_header(); ?>

<main class="about-story">

<section class="about-hero" style="background-image: url('<?php echo esc_url($featured_img); ?>');">
    <div class="hero-overlay-gradient"></div>
    
    <div class="para-container hero-content">
        <h1 class="hero-page-title"><?php the_title(); ?></h1>
    </div>
</section>
<section class="why-exists-luxury">
    <div class="para-container">
        <div class="luxury-grid">
            
            <div class="luxury-meta reveal-item">
                <span class="section-label">The Core Philosophy</span>
                <div class="vertical-divider"></div>
            </div>

            <div class="luxury-statement">
                <h3 class="serif-statement">
                      <?php echo esc_html(get_post_meta($post_id, '_abt_heading', true)); ?>
                </h3>
                
                <div class="statement-body reveal-item">
                      <?php echo esc_html(get_post_meta($post_id, '_abt_content', true)); ?>
                 </div>
            </div>
        </div>
    </div>
</section>
<section class="about-para-narrative light-theme-bg">
    <div class="para-container">
        <div class="narrative-split">
            <div class="narrative-visual reveal-item">
                <div class="experience-badge gold-accent">
                    <span class="big-num">25+</span>
                    <span class="label">Years of Lived<br>Leadership</span>
                </div>
                <div class="sticky-note-editorial">

                    <p class="serif-text">
                     
                </div>
            </div>

            <div class="narrative-content">
                <h2 class="serif-text dark-text">When You’re the One <br><span class="italic-serif">People Rely On</span></h2>
                
             <div class="narrative-body reveal-item">
                <?php 
                $narrative_desc = get_post_meta($post_id, '_abt_para_description', true);
                
                // Using apply_filters ensures paragraphs and bold text render correctly
                if ( ! empty( $narrative_desc ) ) {
                    echo apply_filters( 'the_content', $narrative_desc ); 
                }
                ?>


            </div>
            </div>
        </div>
    </div>
</section>
<section class="founder-timeline-section">
    <div class="para-container">
        <h2 class="timeline-main-title serif-text">The Crucible of Experience</h2>

        <div class="timeline-relative-wrapper">
            <div class="timeline-horizontal-line"></div>

            <div class="timeline-grid">
                <?php 
                // Fetch the repeater array
                $timeline_items = get_post_meta($post_id, '_abt_sec3_columns', true);

                if (is_array($timeline_items) && !empty($timeline_items)) :
                    foreach ($timeline_items as $item) : 
                        // Map array keys to variables for clarity
                        $era_label    = $item['sub'] ?? '';
                        $location     = $item['title'] ?? '';
                        $description  = $item['desc'] ?? '';
                        $highlight    = $item['short'] ?? '';
                ?>
                    <article class="timeline-card">
                        <div class="timeline-dot-box">
                            <div class="timeline-marker"></div>
                        </div>
                        <div class="timeline-content">
                            <?php if ($era_label) : ?>
                                <span class="era-label"><?php echo esc_html($era_label); ?></span>
                            <?php endif; ?>

                            <?php if ($location) : ?>
                                <h3 class="era-location"><?php echo wp_kses_post($location); ?></h3>
                            <?php endif; ?>

                            <div class="timeline-body">
                                <?php if ($description) : ?>
                                    <p><?php echo nl2br(esc_html($description)); ?></p>
                                <?php endif; ?>

                                <?php if ($highlight) : ?>
                                    <p class="era-highlight"><?php echo esc_html($highlight); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php 
                    endforeach; 
                endif; 
                ?>
</div>
        </div>
    </div>
</section>
<section class="founder-message-section">
    <a href="<?php echo esc_url($video_url); ?>" class="video-trigger-area" id="video-trigger" target="_blank">
        
        <div class="play-cursor" id="play-cursor">
            <span>PLAY</span>
        </div>

        <div class="founder-bg-image" style="background-image: url('<?php echo $image_url; ?>');">
            <div class="video-overlay"></div>
        </div>

        <div class="para-container">
            <div class="founder-content reveal-item">
               
            </div>
        </div>
    </a>


    
</section>

<section class="expert-team-section">
    <div class="para-container">
        
        <div class="team-header reveal-item">
            <h2 class="serif-text">Expert Team</h2>
            <p class="section-subtitle-text">A collective of specialists built for high-stakes execution.</p>
        </div>

        <div class="expert-grid">
            <?php
            $team_query = new WP_Query(array(
                'post_type'      => 'team',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order',
                'order'          => 'ASC'
            ));

            if ($team_query->have_posts()) : 
                while ($team_query->have_posts()) : $team_query->the_post(); 
                    $designation = get_post_meta(get_the_ID(), '_team_designation', true);
            ?>
                <div class="expert-card reveal-item">
                    <div class="expert-image-wrapper">
                        <?php if (has_post_thumbnail()) : 
                            the_post_thumbnail('large', ['class' => 'expert-photo']); 
                        else : ?>
                            <div class="photo-placeholder"></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="expert-info">
                        <h4 class="expert-name"><?php the_title(); ?></h4>
                        <span class="expert-role"><?php echo esc_html($designation); ?></span>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata(); endif; ?>
        </div>
    </div>
</section>

<section class="csr-activities-section dark-bg">
    <div class="para-container">
        
        <div class="csr-header-editorial">
            <div class="header-left">
                <h2 class="serif-text">CSR & Coaching Activities</h2>
            </div>
            <div class="header-right">
                <div class="csr-filter-wrapper gold-accent">
                    <span class="filter-btn active" data-filter="all">All</span>
                    <?php 
                    $categories = get_categories(array('exclude' => array(1))); 
                    foreach($categories as $category) : ?>
                        <span class="dot-separator"></span>
                        <span class="filter-btn" data-filter="<?php echo esc_attr($category->slug); ?>">
                            <?php echo esc_html($category->name); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="csr-post-grid" id="csr-grid">
            <?php
            $query = new WP_Query(array('post_type' => 'post', 'posts_per_page' => 8));
            if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post(); 
                $slugs = wp_get_post_categories(get_the_ID(), array('fields' => 'slugs'));
            ?>
                <div class="csr-card animate-card <?php echo implode(' ', $slugs); ?>">
                    <a href="<?php the_permalink(); ?>" class="card-inner">
                        <div class="card-image-box">
                            <?php the_post_thumbnail('medium_large'); ?>
                            <div class="card-date-tag">Mar 2026</div>
                        </div>
                        <div class="card-text-box">
                            <h4 class="card-title serif-text"><?php the_title(); ?></h4>
                            <p class="card-meta">Exploring the hidden costs of delayed decisions...</p>
                            <span class="card-link">View Project —</span>
                        </div>
                    </a>
                </div>
            <?php endwhile; wp_reset_postdata(); endif; ?>
        </div>
    </div>
</section>
</main>

<?php get_footer(); ?>