<?php defined('ABSPATH') || exit; $c = sunseed_company(); $nav = sunseed_data('nav'); ?>
</main>
<footer class="site">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/media/sunseed-toys-logo.png'); ?>" alt="Sunseed Toys" width="120" height="70" class="foot-logo" loading="lazy">
        <p>Factory-direct toy manufacturer and brand owner: squishy &amp; stress toys, magic sand, slime &amp; DIY kits, plush, baby dolls and fashion dolls.</p>
        <div class="chips"><?php foreach ($c['brands'] as $b): ?><span class="chip"><?php echo esc_html($b); ?></span><?php endforeach; ?></div>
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
        <h4>Talk to sales</h4>
        <ul>
          <?php if ($c['address']): ?><li><?php echo esc_html($c['address']); ?></li><?php endif; ?>
          <li><?php echo esc_html($c['sales_contact']); ?>, Sales</li>
          <li><a href="mailto:<?php echo esc_attr($c['email']); ?>"><?php echo esc_html($c['email']); ?></a></li>
          <li>WeChat: <?php echo esc_html($c['wechat']); ?></li>
          <?php if ($c['whatsapp']): ?><li><a href="https://wa.me/<?php echo esc_attr(preg_replace('/\D/', '', $c['whatsapp'])); ?>">WhatsApp <?php echo esc_html($c['whatsapp']); ?></a></li><?php endif; ?>
          <li>HKTDC 2027 · Booth <?php echo esc_html($c['trade_show']['booth']); ?></li>
        </ul>
      </div>
    </div>
    <div class="legal">© <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html($c['legal_name']); ?>. Product names, item numbers and specifications are for wholesale reference; final specifications are confirmed in each quotation.</div>
  </div>
</footer>
<div class="sticky-cta">
  <a class="btn btn-ghost btn-sm" href="<?php echo esc_url(home_url('/products/')); ?>">Browse toys</a>
  <a class="btn btn-primary btn-sm" href="<?php echo esc_url(home_url('/inquiry/#quote')); ?>">Get a quote</a>
</div>
<div class="toast" id="toast" role="status" aria-live="polite">Added to inquiry list</div>
<?php wp_footer(); ?>
</body>
</html>
