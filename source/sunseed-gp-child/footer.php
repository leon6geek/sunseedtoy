<?php defined('ABSPATH') || exit; $c = sunseed_company(); $nav = sunseed_data('nav'); ?>
</main>
<footer class="site">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/media/sunseed-toys-logo.png'); ?>" alt="Sunseed Toys" width="120" height="70" class="foot-logo" loading="lazy">
        <p><?php echo esc_html($c['legal_name']); ?> designs and manufactures squishy toys, magic sand, slime, DIY kits, plush and dolls for importers, retailers and online brands worldwide. Brands: <?php echo esc_html(implode(', ', $c['brands'])); ?>.</p>
      </div>
      <div>
        <h4>Products</h4>
        <ul><?php foreach (sunseed_categories() as $slug => $cat): ?><li><a href="<?php echo esc_url(home_url("/products/$slug/")); ?>"><?php echo esc_html($cat['name']); ?></a></li><?php endforeach; ?></ul>
      </div>
      <div>
        <h4>Buyers</h4>
        <ul><?php foreach ($nav['footer_buyers'] as [$l, $p]): ?><li><a href="<?php echo esc_url(home_url($p)); ?>"><?php echo esc_html($l); ?></a></li><?php endforeach; ?></ul>
      </div>
      <div>
        <h4>Chenghai headquarters</h4>
        <ul>
          <?php if ($c['address']): ?><li><?php echo esc_html($c['address']); ?></li><?php endif; ?>
          <li><?php echo esc_html($c['sales_contact']); ?>, Sales</li>
          <li><a href="mailto:<?php echo esc_attr($c['email']); ?>"><?php echo esc_html($c['email']); ?></a></li>
          <li>WeChat: <?php echo esc_html($c['wechat']); ?></li>
          <?php if ($c['whatsapp']): ?><li><a href="https://wa.me/<?php echo esc_attr(preg_replace('/\D/', '', $c['whatsapp'])); ?>">WhatsApp <?php echo esc_html($c['whatsapp']); ?></a></li><?php endif; ?>
          <li><a href="<?php echo esc_url(home_url('/inquiry/')); ?>" class="btn btn-primary btn-sm foot-cta">Request a quote</a></li>
        </ul>
      </div>
    </div>
    <div class="legal">© <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html($c['legal_name']); ?>. Product names, item numbers and specifications are for wholesale reference; final specifications are confirmed in each quotation.</div>
  </div>
</footer>
<div class="sticky-cta">
  <a class="btn btn-ghost btn-sm" href="<?php echo esc_url(home_url('/catalogs/')); ?>">Catalogs</a>
  <a class="btn btn-primary btn-sm" href="<?php echo esc_url(home_url('/inquiry/')); ?>">Get a quote</a>
</div>
<div class="toast" id="toast" role="status" aria-live="polite">Added to RFQ cart</div>
<?php wp_footer(); ?>
</body>
</html>
