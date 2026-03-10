<section class="hero-section" style="background:transparent;">
  <div class="wrap hero-inner">
    <div class="hero-left">
      <h1 class="hero-title">Business Growth With Ryan!</h1>
      <p class="hero-sub">Coach, Trainer, Therapist & Writer</p>
      <p class="hero-lead">Helping professionals grow their business and personal success through coaching and training.</p>
      <a class="btn btn-primary" href="#contact">Make an Appointment</a>
    </div>
    <div class="hero-right">
      <?php
      // Placeholder image - use featured image or fallback
      $img = get_theme_file_uri( '/assets/images/hero-portrait.jpg' );
      ?>
      <div class="hero-image-wrap">
        <img src="<?php echo esc_url( $img ); ?>" alt="Hero Portrait" class="hero-image" />
      </div>
    </div>
  </div>
</section>
