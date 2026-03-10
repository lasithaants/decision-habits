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

<section class="executive-contact-section dark-bg">
    <div class="para-container">
        <div class="contact-split-grid">
            
            <div class="contact-info-col animate-card">
    <span class="section-index gold-accent">Reach Out</span>
    <h2 class="serif-text light-text">Start the <br>Conversation</h2>
    
    <div class="contact-details-list" style="margin-top: 30px;">
        
        <div class="contact-method-item" style="display: flex; align-items: center; margin-bottom: 20px;">
            <div class="icon-box gold-accent" style="width: 40px; font-size: 20px;">
                <i class="dashicons dashicons-whatsapp"></i> </div>
            <div class="method-text">
                <h4 style="margin: 0; font-size: 14px; text-transform: uppercase;" class="gold-accent">Phone & WhatsApp</h4>
                <p style="margin: 0;" class="light-text">+61 460 531 035</p>
            </div>
        </div>

        <div class="contact-method-item" style="display: flex; align-items: center; margin-bottom: 20px;">
            <div class="icon-box gold-accent" style="width: 40px; font-size: 20px;">
                <i class="dashicons dashicons-email-alt"></i>
            </div>
            <div class="method-text">
                <h4 style="margin: 0; font-size: 14px; text-transform: uppercase;" class="gold-accent">Email Address</h4>
                <p style="margin: 0;" class="light-text">info@decisionhabits.com</p>
            </div>
        </div>

        <div class="contact-method-item" style="display: flex; align-items: center; margin-bottom: 20px;">
            <div class="icon-box gold-accent" style="width: 40px; font-size: 20px;">
                <i class="dashicons dashicons-location"></i>
            </div>
            <div class="method-text">
                <h4 style="margin: 0; font-size: 14px; text-transform: uppercase;" class="gold-accent">Office Address</h4>
                <p style="margin: 0;" class="light-text">NSW, Australia</p>
            </div>
        </div>

    </div>

    <div class="social-connectivity" style="margin-top: 40px; border-top: 1px solid #333; padding-top: 20px;">
        <h4 class="modern-subtitle gold-accent">Connect Globally</h4>
        <div class="social-icons-row" style="display: flex; gap: 20px; margin-top: 15px;">
            <a href="https://www.linkedin.com/in/para-ekanayake" target="_blank" title="LinkedIn">
                <i class="dashicons dashicons-linkedin" style="font-size: 24px;"></i>
            </a>
            <a href="https://www.facebook.com/parakrama.ekanayake.507" target="_blank" title="Facebook">
                <i class="dashicons dashicons-facebook" style="font-size: 24px;"></i>
            </a>
        </div>
    </div>
</div>

            <div class="contact-form-col animate-card">
                <div class="form-wrapper">
                    <form action="#" class="executive-form">
                        <div class="form-row">
                            <div class="input-group">
                                <label>Full Name</label>
                                <input type="text" name="your-name" placeholder="John Doe" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="input-group">
                                <label>Email Address</label>
                                <input type="email" name="your-email" placeholder="john@company.com" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="input-group">
                                <label>Phone Number</label>
                                <input type="tel" name="your-phone" placeholder="+61 ...">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="input-group">
                                <label>Preferred Session Type</label>
                                <select name="session-type">
                                    <option value="Executive Coaching">Executive Coaching</option>
                                    <option value="Decision Workshop">Decision Workshop</option>
                                    <option value="Speaking Engagement">Speaking Engagement</option>
                                    <option value="Discovery Call">15-Min Discovery Call</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="input-group">
                                <label>Message</label>
                                <textarea name="your-message" rows="4" placeholder="Briefly describe your objectives..."></textarea>
                            </div>
                        </div>
                        <button type="submit" class="submit-btn gold-accent-bg">Send Message</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>