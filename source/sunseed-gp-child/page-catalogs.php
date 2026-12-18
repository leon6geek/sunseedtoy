<?php defined('ABSPATH') || exit; get_header(); ?>
<section class="wrap" style="padding-bottom:30px">
  <h1>Wholesale catalogs</h1>
  <p class="lead">All catalogs show item numbers. Send the numbers you like through the <a href="<?php echo esc_url(home_url('/inquiry/')); ?>">inquiry form</a> for prices, MOQ and carton data.</p>
  <div class="grid g3" style="margin-top:24px">
    <?php foreach (sunseed_categories() as $slug => $cat): foreach (sunseed_category_catalogs($slug) as $k):
      sunseed_schema_add(['@type' => 'DigitalDocument', 'name' => 'Sunseed Toys ' . $k['label'], 'encodingFormat' => 'application/pdf', 'url' => $k['url'], 'about' => $cat['name']]); ?>
      <div class="card">
        <span class="tag"><?php echo esc_html($cat['name']); ?></span>
        <h3 style="margin-top:10px"><?php echo esc_html($k['label']); ?></h3>
        <p style="color:var(--muted)"><?php echo (int) $k['pages']; ?> <?php echo $k['pages'] > 1 ? 'pages' : 'page'; ?> · PDF</p>
        <a class="btn btn-primary btn-sm" href="<?php echo esc_url($k['url']); ?>" download data-catalog="<?php echo esc_attr($k['label']); ?>">⬇ Download</a>
        <a class="btn btn-ghost btn-sm" href="<?php echo esc_url(home_url("/products/$slug/")); ?>" style="margin-left:6px">View online</a>
      </div>
    <?php endforeach; endforeach; ?>
  </div>
</section>
<?php sunseed_part('cta', ['title' => 'Want the price list too?', 'text' => 'Send your company details and market; we reply with the price list for the catalogs you need.']); get_footer();
