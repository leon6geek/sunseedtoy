<?php defined('ABSPATH') || exit; get_header(); $c = sunseed_company(); ?>
<section class="wrap" style="padding-bottom:24px">
  <h1>Request a wholesale quote</h1>
  <p class="lead">Review your inquiry list, add quantities, and tell us a little about your business. <?php echo esc_html($c['sales_contact']); ?> and the sales team reply within <?php echo esc_html($c['reply_promise']); ?>.</p>
  <div class="card" style="margin-top:28px">
    <h2 class="h-sm">Your inquiry list</h2>
    <table class="cart-table"><tbody id="cart-body"></tbody></table>
    <p id="cart-empty" class="muted" style="margin:0">Your list is empty. <a href="<?php echo esc_url(home_url('/products/')); ?>">Browse products</a> and click "+ Add to inquiry", or just describe what you need in the form.</p>
  </div>
</section>
<section class="wrap" style="padding-bottom:88px">
  <?php sunseed_part('quote-box'); ?>
</section>
<?php get_footer();
