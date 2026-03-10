<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header para-site-header">
    <div class="para-container">
        
        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" aria-label="Toggle menu">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>

        <!-- Three-Column Flexbox Layout -->
        <div class="header-flex">
            
            <!-- Left: Navigation Menu -->
            <nav class="para-nav-left">
                <?php 
                wp_nav_menu( array( 
                    'theme_location' => 'primary', 
                    'container'      => false, 
                    'menu_class'     => 'para-menu',
                    'fallback_cb'    => false
                ) ); 
                ?>
            </nav>

            <!-- Center: Site Logo -->
                <div class="para-logo-center">
                    <?php 
                    if ( has_custom_logo() ) {
                        the_custom_logo(); // This already provides the <a href="..."></a>
                    } else {
                        ?>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/001-business.svg" alt="<?php bloginfo( 'name' ); ?>">
                        </a>
                        <?php
                    }
                    ?>
                </div>

            <!-- Right: CTA Button -->
            <div class="para-nav-right">
                <a href="#booking" class="para-btn-nav">Book a Session</a>
            </div>

        </div>

        <!-- Mobile Full-Width Slide-Out Menu -->
        <!-- <div class="mobile-menu-overlay"></div>
        <nav class="mobile-nav">
            <?php 
            wp_nav_menu( array( 
                'theme_location' => 'primary', 
                'container'      => false, 
                'menu_class'     => 'mobile-menu',
                'fallback_cb'    => false
            ) ); 
            ?>
            <div class="mobile-cta">
                <a href="#booking" class="para-btn-nav">Book a Session</a>
            </div>
        </nav> -->

    </div>
</header>

