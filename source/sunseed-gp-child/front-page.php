<?php defined('ABSPATH') || exit;
// Home page, design G (Sunny Pop): stickers on the hero, category and product cards; calm white/cream frame elsewhere.
get_header();
$c = sunseed_company(); $h = sunseed_data('homepage'); $t = $c['trade_show'];
$featured = sunseed_products_by_sku($h['featured_home']);
$seasonal = sunseed_products_by_sku(array_keys($h['seasonal']));
$faqs = array_slice(sunseed_buyer_faqs(), 0, 6);
// Counts per category: items vs catalog series.
$counts = [];
foreach (array_keys(sunseed_categories()) as $slug) {
    foreach (['item', 'series'] as $kind) {
        $counts[$slug][$kind] = (new WP_Query(['post_type' => 'sunseed_product', 'posts_per_page' => 1, 'fields' => 'ids', 'no_found_rows' => false,
            'tax_query' => [['taxonomy' => 'sunseed_cat', 'field' => 'slug', 'terms' => $slug]],
            'meta_query' => $kind === 'series' ? [['key' => 'product_kind', 'value' => 'series']] : [['relation' => 'OR', ['key' => 'product_kind', 'compare' => 'NOT EXISTS'], ['key' => 'product_kind', 'value' => 'series', 'compare' => '!=']]]]))->found_posts;
    }
}
$count_label = function ($n) { return implode(' · ', array_filter([$n['item'] ? "{$n['item']} items" : '', $n['series'] ? "{$n['series']} series" : ''])); };
sunseed_schema_add(['@type' => 'ItemList', 'name' => 'Best-selling Sunseed Toys wholesale products', 'itemListElement' => array_map(fn($p, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink($p), 'name' => get_the_title($p)], $featured, array_keys($featured))]);
?>
<section class="hero">
  <div class="wrap">
    <div>
      <span class="chip">Factory-direct · OEM &amp; private label · Own brands</span>
      <h1>Trend-driven toys your customers <span>can't put down.</span></h1>
      <p class="hero-text">Sunseed Toys manufactures squishy &amp; stress toys, magic sand, slime and DIY kits, interactive plush, baby dolls and fashion dolls for importers, retail chains and online brands. One audited supplier, five categories, retail-ready packaging.</p>
      <div class="hero-cta">
        <a class="btn btn-primary" href="#quote">Get a wholesale quote →</a>
        <a class="btn btn-ghost" href="#featured">Browse best sellers</a>
      </div>
      <div class="hero-stats">
        <div><b><?php echo (int) $counts['squishy-stress-toys']['item']; ?></b>squishy items ready to quote</div>
        <div><b>5</b>toy categories, one container</div>
        <div><b><?php echo count($c['brands']); ?></b>own brands</div>
        <div><b>1 day</b>quotation reply</div>
      </div>
    </div>
    <div class="hero-stickers">
      <?php foreach ($h['hero'] as $i => [$rel, $alt]): ?>
        <figure><?php echo sunseed_img(sunseed_media_id($rel), 'card', ['alt' => $alt, 'loading' => 'eager', 'fetchpriority' => $i < 2 ? 'high' : 'auto']); ?></figure>
      <?php endforeach; ?>
      <a class="hero-badge" href="<?php echo esc_url(home_url('/trade-shows/')); ?>">HKTDC<br>booth<br><?php echo esc_html($t['booth']); ?></a>
    </div>
  </div>
</section>

<section class="trust" aria-label="Audited factory programs and retail references">
  <div class="wrap">
    <span class="label">Audited programs:</span>
    <?php foreach ($c['retail_references'] as $r): ?><span><?php echo esc_html($r); ?> supplier reference</span><?php endforeach; ?>
    <?php foreach ($c['certifications'] as $cert): ?><span><?php echo esc_html($cert['name'] . ' ' . $cert['short']); ?></span><?php endforeach; ?>
  </div>
</section>

<section class="section" id="categories">
  <div class="wrap">
    <div class="row-between">
      <div><div class="eyebrow">Product categories</div><h2>Five categories, one factory-direct supplier</h2><p class="lead">Consolidate your toy sourcing. Every category lists item numbers, sizes and packaging data, so you can shortlist in minutes.</p></div>
      <a class="btn btn-ghost" href="<?php echo esc_url(home_url('/catalogs/')); ?>">Download PDF catalogs</a>
    </div>
    <div class="grid g3">
      <?php foreach (sunseed_categories() as $slug => $cat): ?>
        <a class="cat-card card-sticker" href="<?php echo esc_url(home_url("/products/$slug/")); ?>">
          <div class="cat-img"><?php echo sunseed_img(sunseed_category_cover_id($slug), 'card', ['alt' => $cat['name'] . ' wholesale from Sunseed Toys']); ?><span class="no"><?php echo esc_html($count_label($counts[$slug])); ?></span></div>
          <div class="cat-body">
            <h3><?php echo esc_html($cat['name']); ?> →</h3>
            <p><?php echo esc_html($cat['short']); ?></p>
            <div class="chips"><?php foreach ($h['category_chips'][$slug] ?? [] as $chip): ?><span class="chip"><?php echo esc_html($chip); ?></span><?php endforeach; ?></div>
          </div>
        </a>
      <?php endforeach; ?>
      <div class="oem-card">
        <div class="eyebrow">OEM / ODM</div>
        <h3>Your logo, your packaging, your assortment.</h3>
        <p>Own brands Baby Sweet Love and Fun Star, or exclusive designs for your banner.</p>
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/oem-odm/')); ?>">How private label works →</a>
      </div>
    </div>
  </div>
</section>

<section class="section apricot" id="featured">
  <div class="wrap">
    <div class="row-between">
      <div><div class="eyebrow">Trending now</div><h2>Best-selling wholesale toys this season</h2><p class="lead">Item numbers, sizes and packaging on every card. Add anything to your inquiry list, no account needed.</p></div>
      <a class="btn btn-ghost" href="<?php echo esc_url(home_url('/products/')); ?>">View all products</a>
    </div>
    <div class="grid g4">
      <?php foreach ($featured as $i => $p) sunseed_part('product-card', ['post' => $p, 'eager' => false]); ?>
    </div>
  </div>
</section>

<section class="section white" id="why">
  <div class="wrap">
    <div class="center" style="max-width:680px;margin:0 auto 40px"><div class="eyebrow">Built for how you buy</div><h2>We know what slows toy buyers down</h2><p class="lead">Different buyers, different headaches. Here is how Sunseed removes them.</p></div>
    <div class="grid g4 one-sm">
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

<section class="section cream" id="process">
  <div class="wrap">
    <div class="eyebrow">From inquiry to container</div>
    <h2>How ordering works</h2>
    <p class="lead">A straight path from shortlist to shipment, with a reply inside <?php echo esc_html($c['reply_promise']); ?>.</p>
    <div class="grid g4 steps" style="margin-top:36px">
      <?php foreach ($h['steps'] as [$st, $tx]): ?><div class="step"><h3><?php echo esc_html($st); ?></h3><p><?php echo esc_html($tx); ?></p></div><?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($seasonal): ?>
<section class="section" id="seasonal">
  <div class="wrap">
    <div class="row-between"><div><div class="eyebrow">Seasonal programs</div><h2>Plan Easter, Valentine's and Christmas early</h2><p class="lead">Seasonal squeeze toys and gift formats help you win promotional space. Ask for the seasonal assortment with your inquiry.</p></div></div>
    <div class="grid g3">
      <?php foreach ($seasonal as $s): $sp = sunseed_product($s); ?>
        <a class="season card-sticker" href="<?php echo esc_url($sp['url']); ?>">
          <div class="fr"><?php if ($sp['images']) echo sunseed_img($sp['images'][0]['id'], 'card', ['alt' => $sp['images'][0]['alt']]); ?></div>
          <div><small><?php echo esc_html($sp['sku'] . ' · ' . ($h['seasonal'][$sp['sku']] ?? '')); ?></small><h3><?php echo esc_html($sp['name']); ?></h3><p><?php echo esc_html(implode(' · ', array_slice($sp['specs'], 0, 2))); ?></p></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section id="fair" style="padding:0 0 88px">
  <div class="wrap">
    <div class="fair dark-panel">
      <div class="txt">
        <div class="eyebrow">Meet us in person</div>
        <h2><?php echo esc_html($t['name']); ?></h2>
        <p style="margin:16px 0 24px;max-width:480px">See the new Baby Sweet Love playsets, squishy and DIY ranges in person, and talk through your 2027 assortment with our team.</p>
        <dl><dt>Booth</dt><dd><?php echo esc_html($t['booth']); ?></dd><dt>Dates</dt><dd><?php echo esc_html($t['dates_label']); ?></dd><dt>Venue</dt><dd><?php echo esc_html($t['venue']); ?></dd></dl>
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/trade-shows/')); ?>">Book a meeting at the fair</a>
      </div>
      <?php echo sunseed_img(sunseed_media_id('hktdc-2027-invite.webp'), 'large', ['alt' => "Sunseed Toys at {$t['name']}, booth {$t['booth']}"]); ?>
    </div>
  </div>
</section>

<section class="section white" id="faq">
  <div class="wrap faq-split">
    <div><div class="eyebrow">Wholesale FAQ</div><h2>Questions buyers ask first</h2><p class="lead">Still unsure? Message <?php echo esc_html(strtok($c['sales_contact'], ' ')); ?><?php echo $c['whatsapp'] ? ' on WhatsApp ' . esc_html($c['whatsapp']) : ' at ' . esc_html($c['email']); ?>.</p><p><a href="<?php echo esc_url(home_url('/faq/')); ?>">See all wholesale questions →</a></p></div>
    <div><?php sunseed_part('faq', ['faqs' => $faqs, 'open' => true, 'schema' => true]); ?></div>
  </div>
</section>

<section class="section cream" id="inquiry">
  <div class="wrap"><?php sunseed_part('quote-box'); ?></div>
</section>
<?php get_footer();
