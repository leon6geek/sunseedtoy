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
<section class="hero dots">
  <div class="wrap">
    <div>
      <span class="chip chip-dot"><?php echo esc_html($c['legal_name']); ?> · Chenghai direct</span>
      <h1>Toys your customers can't put down, <em>built for global retail.</em></h1>
      <p class="lead">Toy manufacturer and brand owner in Chenghai, Shantou. Wholesale squishy &amp; stress toys, slime, magic sand and DIY kits, plush, baby dolls and fashion dolls, with OEM and private label for importers, retail chains and online sellers.</p>
      <div class="chips"><span class="chip">✓ Mixed containers</span><span class="chip">✓ OEM / private label</span><span class="chip">✓ Quote in <?php echo esc_html($c['reply_promise']); ?></span></div>
      <div class="hero-cta">
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/inquiry/')); ?>">Get a wholesale quote</a>
        <a class="btn btn-ghost" href="<?php echo esc_url(home_url('/catalogs/')); ?>">Download 2027 catalogs</a>
      </div>
      <div class="hero-proof">
        <div><b><?php echo (int) ($count - $series); ?>+</b>items with specs</div>
        <div><b><?php echo (int) $series; ?></b>catalog series</div>
        <div><b>5</b>core categories</div>
        <div><b><?php echo count($c['brands']); ?></b>own brands</div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-frame">
        <?php echo sunseed_img(sunseed_media_id($h['hero'][0]), 'large', ['class' => 'hero-main', 'alt' => 'Child hugging a Baby Sweet Love baby doll', 'loading' => 'eager', 'fetchpriority' => 'high']); ?>
        <div class="hero-side">
          <?php echo sunseed_img(sunseed_media_id($h['hero'][1]), 'card', ['alt' => 'Squishy bun dumplings, item 8732', 'loading' => 'eager']); ?>
          <?php echo sunseed_img(sunseed_media_id($h['hero'][2]), 'card', ['alt' => 'Pumpkin plush cutting set', 'loading' => 'eager']); ?>
        </div>
      </div>
      <div class="card hero-badge"><span class="tick">✓</span><div><b>Walmart among our retail references</b><small>BSCI · SQP · WCA · TÜV Rheinland</small></div></div>
      <a class="hero-pill" href="<?php echo esc_url(home_url('/trade-shows/')); ?>">HKTDC booth <?php echo esc_html($t['booth']); ?></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="row-between">
      <div><div class="eyebrow">Core export lines</div><h2>Five categories, one factory-direct supplier</h2></div>
      <span class="muted">Mix all five in one container</span>
    </div>
    <div class="grid g5" style="margin-top:28px">
      <?php foreach (sunseed_categories() as $slug => $cat): ?>
        <a class="card cat-card" href="<?php echo esc_url(home_url("/products/$slug/")); ?>">
          <div class="fr fr-cover"><?php echo sunseed_img(sunseed_category_cover_id($slug), 'card', ['alt' => $cat['name'] . ' wholesale from Sunseed Toys']); ?></div>
          <div class="cat-body"><h3><?php echo esc_html($cat['name']); ?></h3><p><?php echo esc_html($cat['short']); ?></p></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section sand">
  <div class="wrap">
    <div class="row-between">
      <div><div class="eyebrow">Wholesale collection</div><h2>Hot sale, factory-direct items</h2><p class="muted">Add items to your RFQ cart and get prices, MOQ and carton data in <?php echo esc_html($c['reply_promise']); ?>.</p></div>
      <a class="btn btn-ghost btn-sm" href="<?php echo esc_url(home_url('/products/')); ?>">View all products →</a>
    </div>
    <div class="grid g4" style="margin-top:22px">
      <?php foreach ($featured as $i => $p) sunseed_part('product-card', ['post' => $p, 'eager' => $i < 4]); ?>
    </div>
  </div>
</section>

<section class="section">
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

<section class="section soft">
  <div class="wrap">
    <div class="center"><div class="eyebrow">From inquiry to container</div><h2>How ordering works</h2></div>
    <div class="grid g4 steps" style="margin-top:28px">
      <?php foreach ($h['steps'] as [$st, $tx]): ?><div class="step"><h3><?php echo esc_html($st); ?></h3><p><?php echo esc_html($tx); ?></p></div><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="trust-band">
  <div class="wrap">
    <div>
      <div class="eyebrow">Trusted by retail buyers</div>
      <h2>Audited for the world's biggest retailers</h2>
      <p>Walmart among our retail references; BSCI, SQP and WCA audits, ISO quality system and TÜV Rheinland testing. Meet us at the <?php echo esc_html($t['name']); ?>, <?php echo esc_html($t['dates_label']); ?>, booth <?php echo esc_html($t['booth']); ?>.</p>
    </div>
    <div class="trust-grid" aria-label="Audits and references">
      <?php foreach ($c['retail_references'] as $r): ?><span><?php echo esc_html($r); ?></span><?php endforeach; ?>
      <?php foreach ($c['certifications'] as $cert): ?><span title="<?php echo esc_attr($cert['short']); ?>"><?php echo esc_html($cert['name']); ?></span><?php endforeach; ?>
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
