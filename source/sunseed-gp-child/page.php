<?php defined('ABSPATH') || exit; get_header(); the_post(); ?>
<article class="wrap prose" style="padding-bottom:40px">
  <h1><?php the_title(); ?></h1>
  <?php the_content(); ?>
</article>
<?php get_footer();
