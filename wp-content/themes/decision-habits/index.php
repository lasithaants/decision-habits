<?php
// Basic index.php for Ryan Cole Custom theme — WP requires this file for standalone themes.

// If this is the front page and a front-page.php exists, load it directly.
if ( is_front_page() && file_exists( get_template_directory() . '/front-page.php' ) ) {
  include get_template_directory() . '/front-page.php';
  return;
}

get_header();
?>
<main id="site-content" role="main">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> >
      <header class="entry-header">
        <h1 class="entry-title"><?php the_title(); ?></h1>
      </header>
      <div class="entry-content">
        <?php the_content(); ?>
      </div>
    </article>
  <?php endwhile; else: ?>
    <p><?php esc_html_e( 'Sorry, no content matched your criteria.', 'ryan-cole-custom' ); ?></p>
  <?php endif; ?>
</main>
<?php
get_footer();
