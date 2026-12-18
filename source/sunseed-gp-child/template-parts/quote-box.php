<?php defined('ABSPATH') || exit; $c = sunseed_company(); ?>
<div class="quote-box" id="quote">
  <div class="contact dark-panel">
    <div class="eyebrow">Get a wholesale quote</div>
    <h2>Tell us what you're sourcing</h2>
    <p>Send item numbers with your target quantities and market. The sales team replies within <?php echo esc_html($c['reply_promise']); ?> with prices, MOQ, carton data and lead time.</p>
    <dl>
      <?php if ($c['whatsapp']): ?><div><dt>WhatsApp / phone</dt><dd><a href="https://wa.me/<?php echo esc_attr(preg_replace('/\D/', '', $c['whatsapp'])); ?>"><?php echo esc_html($c['whatsapp']); ?></a></dd></div><?php endif; ?>
      <div><dt>Email</dt><dd><a href="mailto:<?php echo esc_attr($c['email']); ?>"><?php echo esc_html($c['email']); ?></a></dd></div>
      <div><dt>WeChat</dt><dd><?php echo esc_html($c['wechat']); ?></dd></div>
      <div><dt>Sales contact</dt><dd><?php echo esc_html($c['sales_contact']); ?> · replies within <?php echo esc_html($c['reply_promise']); ?></dd></div>
      <?php if ($c['address']): ?><div><dt>Office &amp; showroom</dt><dd style="font-weight:400"><?php echo esc_html($c['address']); ?></dd></div><?php endif; ?>
    </dl>
  </div>
  <?php sunseed_part('inquiry-form'); ?>
</div>
