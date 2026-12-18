<?php defined('ABSPATH') || exit; get_header();
global $wp_query;
$term = get_queried_object(); $c = sunseed_category($term->slug) ?? ['name' => $term->name, 'h1' => $term->name, 'intro' => wp_strip_all_tags(term_description($term)), 'buyers' => [], 'sellingPoints' => [], 'faqs' => []];
$list = $wp_query->posts;
$items = array_filter($list, fn($p) => get_post_meta($p->ID, 'product_kind', true) !== 'series');
$series = array_filter($list, fn($p) => get_post_meta($p->ID, 'product_kind', true) === 'series');
sunseed_schema_add(['@type' => 'CollectionPage', 'name' => $c['h1'], 'url' => get_term_link($term),
  'mainEntity' => ['@type' => 'ItemList', 'numberOfItems' => count($list), 'itemListElement' => array_map(fn($p, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink($p), 'name' => get_the_title($p)], $list, array_keys($list))]]);
?>
<section class="wrap">
  <div class="grid g2" style="align-items:center">
    <div>
      <div class="eyebrow"><?php echo count($list); ?> items & series · factory-direct</div>
      <h1><?php echo esc_html($c['h1']); ?></h1>
      <div class="answer-box"><p style="margin:0"><?php echo esc_html($c['intro']); ?></p></div>
      <?php if ($c['buyers']): ?><p><b>Best for:</b> <?php echo esc_html(implode(' · ', $c['buyers'])); ?></p><?php endif; ?>
      <div class="hero-cta">
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/inquiry/')); ?>">Request a quote</a>
        <?php foreach (sunseed_category_catalogs($term->slug) as $k): ?><a class="btn btn-ghost btn-sm" href="<?php echo esc_url($k['url']); ?>" download data-catalog="<?php echo esc_attr($k['label']); ?>">⬇ <?php echo esc_html($k['label']); ?> (PDF)</a><?php endforeach; ?>
      </div>
    </div>
    <?php echo sunseed_img(sunseed_category_cover_id($term->slug), 'large', ['class' => 'feature-img', 'loading' => 'eager', 'alt' => $c['name'] . ' wholesale - Sunseed Toys']); ?>
  </div>
</section>
<?php if ($c['sellingPoints']): ?>
<section class="section"><div class="wrap grid g3">
  <?php foreach ($c['sellingPoints'] as $s): ?><div class="card"><h3><?php echo esc_html($s['title']); ?></h3><p style="margin:0;color:var(--muted)"><?php echo esc_html($s['text']); ?></p></div><?php endforeach; ?>
</div></section>
<?php endif; ?>
<?php if ($items): ?>
<section class="wrap" style="padding-bottom:40px">
  <h2><?php echo esc_html($c['name']); ?>: items</h2>
  <div class="grid g4"><?php $i = 0; foreach ($items as $p) sunseed_part('product-card', ['post' => $p, 'eager' => $i++ < 4]); ?></div>
</section>
<?php endif; if ($series): ?>
<section class="wrap" style="padding-bottom:40px">
  <h2><?php echo esc_html($c['name']); ?>: catalog series</h2>
  <p class="lead">Each series groups several item numbers. Open a series to see its catalog pages, then add it to your inquiry with the item numbers you want.</p>
  <div class="grid g4"><?php foreach ($series as $p) sunseed_part('product-card', ['post' => $p]); ?></div>
</section>
<?php endif; ?>
<?php if ($c['faqs']): ?>
<section class="section soft"><div class="wrap narrow-wrap">
  <h2><?php echo esc_html($c['name']); ?> wholesale FAQ</h2>
  <?php sunseed_part('faq', ['faqs' => $c['faqs'], 'open' => true, 'schema' => true]); ?>
</div></section>
<?php endif; ?>
<?php sunseed_part('cta', ['title' => 'Need a ' . strtolower($c['name']) . ' assortment?']); get_footer();
