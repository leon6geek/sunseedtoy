<?php defined('ABSPATH') || exit; $c = sunseed_company();
$title = $args['title'] ?? 'Get a quotation within one business day';
$text = $args['text'] ?? 'Add items to your inquiry list or tell us what you are looking for. Our sales team replies with prices, MOQ, carton data and lead time.'; ?>
<section class="section">
  <div class="wrap">
    <div class="cta-band">
      <div><h2><?php echo esc_html($title); ?></h2><p><?php echo esc_html($text); ?></p></div>
      <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:flex-end">
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/inquiry/')); ?>">Request a quote</a>
        <a class="btn btn-ghost" href="mailto:<?php echo esc_attr($c['email']); ?>">Email <?php echo esc_html($c['sales_contact']); ?></a>
      </div>
    </div>
  </div>
</section>
