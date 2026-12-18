<?php defined('ABSPATH') || exit;
get_header();
$c = sunseed_company(); $h = sunseed_data('homepage'); $t = $c['trade_show'];
$count = wp_count_posts('sunseed_product')->publish;
$series = (new WP_Query(['post_type' => 'sunseed_product', 'meta_key' => 'product_kind', 'meta_value' => 'series', 'posts_per_page' => 1, 'fields' => 'ids']))->found_posts;
$featured = sunseed_products_by_sku($h['featured']);
$seasonal = sunseed_products_by_sku($h['seasonal']);
$faqs = array_slice(sunseed_buyer_faqs(), 0, 6);
sunseed_schema_add(['@type' => 'ItemList', 'name' => 'Featured Sunseed Toys wholesale products', 'itemListElement' => array_map(fn($p, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink($p), 'name' => get_the_title($p)], $featured, array_keys($featured))]);
?>
<section class="hero">
  <div class="wrap">
    <div>
      <div class="eyebrow">Factory-direct · OEM & private label · Own brands</div>
      <h1>Trend-driven toys your customers <span>can't put down</span></h1>
      <p class="lead">Sunseed Toys manufactures squishy & stress toys, magic sand, slime and DIY kits, interactive plush, baby dolls and fashion dolls for importers, retail chains and online brands. One audited supplier, five categories, retail-ready packaging.</p>
      <div class="hero-cta">
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/inquiry/')); ?>">Get a wholesale quote</a>
        <a class="btn btn-ghost" href="<?php echo esc_url(home_url('/catalogs/')); ?>">Download 2027 catalogs</a>
      </div>
      <div class="hero-proof">
        <div><b><?php echo (int) ($count - $series); ?>+</b>items online</div>
        <div><b><?php echo (int) $series; ?></b>catalog series</div>
        <div><b>5</b>categories</div>
        <div><b><?php echo count($c['brands']); ?></b>own brands</div>
      </div>
    </div>
    <div class="hero-mosaic" aria-hidden="true">
      <?php foreach ($h['mosaic'] as $i => $m) echo sunseed_img(sunseed_media_id($m), 'card', ['alt' => '', 'loading' => 'eager', 'fetchpriority' => $i < 2 ? 'high' : 'auto']); ?>
    </div>
  </div>
</section>

<div class="trust" aria-label="Audits and references">
  <div class="wrap">
    <?php foreach ($c['retail_references'] as $r): ?><span><?php echo esc_html($r); ?><small>retail reference</small></span><?php endforeach; ?>
    <?php foreach ($c['certifications'] as $cert): ?><span><?php echo esc_html($cert['name']); ?><small><?php echo esc_html($cert['short']); ?></small></span><?php endforeach; ?>
  </div>
</div>

<section class="section">
  <div class="wrap">
    <div class="center">
      <div class="eyebrow">Product categories</div>
      <h2>Five categories, one factory-direct supplier</h2>
      <p class="lead">Consolidate your toy sourcing. Each category page lists item numbers, sizes and packaging so you can shortlist in minutes.</p>
    </div>
    <div class="grid g3" style="margin-top:28px">
      <?php foreach (sunseed_categories() as $slug => $cat): ?>
        <a class="cat-card" href="<?php echo esc_url(home_url("/products/$slug/")); ?>">
          <?php echo sunseed_img(sunseed_category_cover_id($slug), 'card', ['alt' => $cat['name'] . ' wholesale from Sunseed Toys']); ?>
          <div><h3><?php echo esc_html($cat['name']); ?></h3><p><?php echo esc_html($cat['short']); ?></p></div>
        </a>
      <?php endforeach; ?>
      <a class="cat-card oem-card" href="<?php echo esc_url(home_url('/oem-odm/')); ?>">
        <div><h3>OEM / ODM & private label</h3><p>Your logo, your packaging, your assortment. See how private label works with Sunseed.</p><span class="btn btn-primary btn-sm">How it works →</span></div>
      </a>
    </div>
  </div>
</section>

<section class="section soft">
  <div class="wrap">
    <div class="center">
      <div class="eyebrow">Built for how you buy</div>
      <h2>We know what slows toy buyers down</h2>
      <p class="lead">Different buyers, different headaches. Here is how Sunseed removes them.</p>
    </div>
    <div class="grid g2" style="margin-top:28px">
      <?php foreach ($h['personas'] as $p): ?>
        <div class="card persona">
          <h3><?php echo esc_html($p['title']); ?></h3>
          <p class="pain"><b>The problem:</b> <?php echo esc_html($p['pain']); ?></p>
          <ul class="check-list"><?php foreach ($p['fixes'] as $f): ?><li><?php echo esc_html($f); ?></li><?php endforeach; ?></ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="row-between">
      <div><div class="eyebrow">Trending now</div><h2>Best-selling wholesale toys this season</h2></div>
      <a class="btn btn-ghost btn-sm" href="<?php echo esc_url(home_url('/products/')); ?>">View all products →</a>
    </div>
    <div class="grid g4" style="margin-top:22px">
      <?php foreach ($featured as $i => $p) sunseed_part('product-card', ['post' => $p, 'eager' => $i < 4]); ?>
    </div>
  </div>
</section>

<section class="section soft">
  <div class="wrap">
    <div class="center"><div class="eyebrow">From inquiry to container</div><h2>How ordering works</h2></div>
    <div class="grid g4 steps" style="margin-top:28px">
      <?php foreach ($h['steps'] as [$st, $tx]): ?><div class="step"><h3><?php echo esc_html($st); ?></h3><p><?php echo esc_html($tx); ?></p></div><?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($seasonal): $last = end($seasonal); $lp = sunseed_product($last); ?>
<section class="section">
  <div class="wrap grid g2" style="align-items:center">
    <div>
      <div class="eyebrow">Seasonal programs</div>
      <h2>Plan Easter, Valentine's and Christmas early</h2>
      <p class="lead">Seasonal squeeze toys and gift formats help you win promotional space. Ask for the seasonal assortment with your inquiry.</p>
      <ul class="check-list"><?php foreach ($seasonal as $s): ?><li><a href="<?php echo esc_url(get_permalink($s)); ?>"><?php echo esc_html(get_the_title($s)); ?> (<?php echo esc_html(get_post_meta($s->ID, 'sku', true)); ?>)</a></li><?php endforeach; ?></ul>
    </div>
    <?php if ($lp['images']) echo sunseed_img($lp['images'][0]['id'], 'large', ['class' => 'feature-img']); ?>
  </div>
</section>
<?php endif; ?>

<section class="section soft">
  <div class="wrap grid g2" style="align-items:center">
    <?php echo sunseed_img(sunseed_media_id('hktdc-2027-invite.webp'), 'large', ['class' => 'feature-img narrow', 'alt' => "Sunseed Toys at {$t['name']}, booth {$t['booth']}"]); ?>
    <div>
      <div class="eyebrow">Meet us</div>
      <h2><?php echo esc_html($t['name']); ?></h2>
      <p class="lead">Booth <b><?php echo esc_html($t['booth']); ?></b>, <?php echo esc_html($t['dates_label']); ?>, <?php echo esc_html($t['venue']); ?>. See the new Baby Sweet Love playsets, squishy and DIY ranges in person.</p>
      <a class="btn btn-primary" href="<?php echo esc_url(home_url('/trade-shows/')); ?>">Book a meeting at the fair</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap narrow-wrap">
    <div class="center"><div class="eyebrow">Wholesale FAQ</div><h2>Questions buyers ask first</h2></div>
    <?php sunseed_part('faq', ['faqs' => $faqs, 'open' => true, 'schema' => true]); ?>
    <p class="center"><a href="<?php echo esc_url(home_url('/faq/')); ?>">See all wholesale questions →</a></p>
  </div>
</section>
<?php sunseed_part('cta'); get_footer();
