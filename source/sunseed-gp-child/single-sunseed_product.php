<?php defined('ABSPATH') || exit; get_header();
the_post();
$p = sunseed_product(); $c = sunseed_company(); $cat = $p['category'];
$catname = $cat['name'] ?? ($p['term']->name ?? 'Products');
$faqs = [
  ['q' => "What is the item number of the {$p['name']}?", 'a' => $p['kind'] === 'series'
      ? "{$p['name']} is the Sunseed Toys {$p['sku']} series. Individual item numbers are printed on the catalog pages shown on this page" . ($p['catalog'] ? " and in the {$p['catalog']['label']}." : '.')
      : "The Sunseed Toys item number is {$p['sku']}."],
  ['q' => "How do I get the wholesale price for {$p['sku']}?", 'a' => "Add {$p['sku']} to your inquiry list with your target quantity and destination market, or email {$c['email']}. Sunseed replies within {$c['reply_promise']} with price, MOQ, carton data and lead time."],
  ['q' => 'Is private label or custom packaging available?', 'a' => 'Private label packaging, custom assortments and display formats can be discussed for volume orders. Mention it in your inquiry.'],
];
// Product schema without Offer / rating (inquiry-based B2B, no public price).
sunseed_schema_add(['@type' => 'Product', 'name' => $p['name'], 'sku' => $p['sku'], 'mpn' => $p['sku'], 'url' => $p['url'],
  'image' => array_column($p['images'], 'src'), 'description' => trim($p['description'] . ' ' . implode('. ', $p['specs'])),
  'category' => $catname, 'brand' => ['@type' => 'Brand', 'name' => $p['brand']], 'manufacturer' => ['@id' => sunseed_org_id()],
  'additionalProperty' => array_map(fn($s) => ['@type' => 'PropertyValue', 'name' => 'Specification', 'value' => $s], $p['specs'])]);
$related = get_posts(['post_type' => 'sunseed_product', 'numberposts' => 4, 'post__not_in' => [$p['id']], 'orderby' => 'rand',
  'tax_query' => $p['term'] ? [['taxonomy' => 'sunseed_cat', 'terms' => $p['term']->term_id]] : []]);
$first = $p['images'][0] ?? null;
?>
<section class="wrap" style="padding-bottom:30px">
  <div class="pdp">
    <div class="gallery">
      <?php if ($first) echo wp_get_attachment_image($first['id'], 'large', false, ['id' => 'main-img', 'class' => 'main-img' . ($p['kind'] === 'series' ? ' wide' : ''), 'fetchpriority' => 'high', 'loading' => 'eager']); ?>
      <?php if (count($p['images']) > 1): ?>
        <div class="thumbs">
          <?php foreach ($p['images'] as $i => $im): ?>
            <button class="<?php echo $i ? '' : 'active'; ?>" data-src="<?php echo esc_url(wp_get_attachment_image_url($im['id'], 'large')); ?>" data-alt="<?php echo esc_attr($im['alt']); ?>" aria-label="View image <?php echo $i + 1; ?>"><?php echo sunseed_img($im['id'], 'thumbnail', ['alt' => '']); ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div>
      <span class="tag"><?php echo esc_html($catname); ?></span>
      <h1 class="pdp-title"><?php echo esc_html($p['name']); ?></h1>
      <p class="pdp-meta"><?php echo $p['kind'] === 'series' ? 'Series' : 'Item no.'; ?> <?php echo esc_html($p['sku']); ?> · Brand: <?php echo esc_html($p['brand']); ?></p>
      <?php if ($p['description']): ?><p><?php echo esc_html($p['description']); ?></p><?php endif; ?>
      <div class="buy-box">
        <label for="qty" style="font-weight:800;display:block;margin-bottom:6px">Target quantity (pcs or cartons)</label>
        <div class="row">
          <input id="qty" class="qty" type="text" inputmode="numeric" placeholder="e.g. 3,000">
          <button class="btn btn-primary" data-add data-label="Add to inquiry list" data-qty="#qty" data-sku="<?php echo esc_attr($p['sku']); ?>" data-name="<?php echo esc_attr($p['name']); ?>" data-url="<?php echo esc_url($p['url']); ?>" data-img="<?php echo esc_url($first ? wp_get_attachment_image_url($first['id'], 'thumbnail') : ''); ?>">Add to inquiry list</button>
        </div>
        <p class="buy-note">Free quotation · Reply within <?php echo esc_html($c['reply_promise']); ?> · Price, MOQ, carton data & lead time</p>
      </div>
      <h2 class="h-sm">Key specifications</h2>
      <table class="specs"><tbody>
        <tr><th><?php echo $p['kind'] === 'series' ? 'Series' : 'Item number'; ?></th><td><?php echo esc_html($p['sku']); ?></td></tr>
        <?php if ($p['term']): ?><tr><th>Category</th><td><a href="<?php echo esc_url(get_term_link($p['term'])); ?>"><?php echo esc_html($catname); ?></a></td></tr><?php endif; ?>
        <?php foreach ($p['specs'] as $i => $s): ?><tr><th><?php echo $i ? '' : 'Details'; ?></th><td><?php echo esc_html($s); ?></td></tr><?php endforeach; ?>
        <tr><th>Customization</th><td>Private label packaging and assortments on request</td></tr>
      </tbody></table>
      <?php if ($p['highlights']): ?>
        <h2 class="h-sm">Why buyers choose it</h2>
        <ul class="check-list"><?php foreach ($p['highlights'] as $hl): ?><li><?php echo esc_html($hl); ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
      <?php if ($p['catalog']): ?><p><a class="btn btn-ghost btn-sm" href="<?php echo esc_url($p['catalog']['url']); ?>" download data-catalog="<?php echo esc_attr($p['catalog']['label']); ?>">⬇ Download <?php echo esc_html($p['catalog']['label']); ?> (PDF)</a></p><?php endif; ?>
    </div>
  </div>
</section>
<section class="section soft"><div class="wrap narrow-wrap">
  <h2>Buying <?php echo esc_html($p['name']); ?> wholesale</h2>
  <?php sunseed_part('faq', ['faqs' => $faqs, 'schema' => true]); ?>
</div></section>
<?php if ($related): ?>
<section class="section"><div class="wrap">
  <h2>More <?php echo esc_html(strtolower($catname)); ?></h2>
  <div class="grid g4"><?php foreach ($related as $r) sunseed_part('product-card', ['post' => $r]); ?></div>
</div></section>
<?php endif; ?>
<?php sunseed_part('cta'); get_footer();
