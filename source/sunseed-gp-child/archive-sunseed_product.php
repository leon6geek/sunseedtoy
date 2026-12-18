<?php defined('ABSPATH') || exit; get_header();
global $wp_query; $all = $wp_query->posts; ?>
<section class="wrap" style="padding-bottom:40px">
  <h1>All wholesale products</h1>
  <p class="lead">Filter by category or search by item number. Click <b>+ Add to inquiry</b> on anything you like, then send one request for all of them.</p>
  <div class="filters" role="group" aria-label="Filter by category">
    <button class="on" data-f="all">All (<?php echo count($all); ?>)</button>
    <?php foreach (sunseed_categories() as $slug => $cat): $t = get_term_by('slug', $slug, 'sunseed_cat'); ?>
      <button data-f="<?php echo esc_attr($slug); ?>"><?php echo esc_html($cat['name']); ?> (<?php echo (int) ($t->count ?? 0); ?>)</button>
    <?php endforeach; ?>
    <input class="search" type="search" placeholder="Search item no. or name…" aria-label="Search products">
  </div>
  <div class="grid g4" id="plist">
    <?php foreach ($all as $i => $p) sunseed_part('product-card', ['post' => $p, 'eager' => $i < 8]); ?>
  </div>
</section>
<?php sunseed_part('cta'); get_footer();
