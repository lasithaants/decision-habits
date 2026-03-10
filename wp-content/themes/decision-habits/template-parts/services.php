<section class="services-section">
  <div class="wrap services-inner">
    <div class="services-grid">
      <?php
      $items = array(
        array('title'=>'Business Coaching','icon'=>'📈'),
        array('title'=>'Keynotes & Talks','icon'=>'🎤'),
        array('title'=>'Staff Training','icon'=>'👥'),
        array('title'=>'Brief Therapy','icon'=>'🧭'),
      );
      foreach( $items as $item ):
      ?>
      <div class="service-item">
        <div class="service-icon"><?php echo $item['icon']; ?></div>
        <h3 class="service-title"><?php echo $item['title']; ?></h3>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
