<?php defined('ABSPATH') || exit; get_header(); ?>
<section class="section wrap center">
  <h1>Page not found</h1>
  <p class="lead">The page may have moved. Try the product catalog instead.</p>
  <a class="btn btn-primary" href="<?php echo esc_url(home_url('/products/')); ?>">Browse products</a>
</section>
<?php get_footer();
