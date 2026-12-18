<?php defined('ABSPATH') || exit; get_header(); ?>
<section class="wrap" style="padding-bottom:40px">
  <h1><?php echo esc_html(wp_get_document_title()); ?></h1>
  <div class="grid g3" style="margin-top:20px">
    <?php while (have_posts()): the_post(); ?>
      <a class="card" href="<?php the_permalink(); ?>" style="text-decoration:none;color:inherit"><h3><?php the_title(); ?></h3><p style="color:var(--muted);margin:0"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p></a>
    <?php endwhile; ?>
  </div>
</section>
<?php get_footer();
