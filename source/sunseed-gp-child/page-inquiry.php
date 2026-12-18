<?php defined('ABSPATH') || exit; get_header(); $c = sunseed_company();
$err = sanitize_key($_GET['err'] ?? '');
$msgs = ['missing' => 'Please fill in name, company, a valid email and country.', 'expired' => 'The form expired. Please send it again.', 'rate' => 'Too many requests. Please email us directly.']; ?>
<section class="wrap" style="padding-bottom:40px">
  <h1>Request a wholesale quote</h1>
  <p class="lead">Review your inquiry list, add quantities, and tell us a little about your business. <?php echo esc_html($c['sales_contact']); ?> and the sales team reply within <?php echo esc_html($c['reply_promise']); ?>.</p>
  <?php if (isset($msgs[$err])): ?><p class="notice" role="alert"><?php echo esc_html($msgs[$err]); ?></p><?php endif; ?>
  <div class="grid g2" style="align-items:start;margin-top:24px">
    <div class="card">
      <h2 class="h-sm">Your inquiry list</h2>
      <table class="cart-table"><tbody id="cart-body"></tbody></table>
      <p id="cart-empty" style="color:var(--muted)">Your list is empty. <a href="<?php echo esc_url(home_url('/products/')); ?>">Browse products</a> and click “+ Add to inquiry”, or just describe what you need in the form.</p>
    </div>
    <form class="inquiry card" id="inq-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="sunseed_inquiry">
      <?php wp_nonce_field('sunseed_inquiry', '_sunseed_nonce'); ?>
      <input type="hidden" name="items" id="items-field">
      <label>Name *<input name="name" required autocomplete="name"></label>
      <label>Company *<input name="company" required autocomplete="organization"></label>
      <label>Business email *<input name="email" type="email" required autocomplete="email"></label>
      <label>Country / market *<input name="country" required autocomplete="country-name"></label>
      <label>You are a…<select name="buyer_type"><option>Importer / distributor</option><option>Retail chain / hypermarket</option><option>Amazon / e-commerce seller</option><option>Gift / dollar / party store</option><option>Promotional / corporate buyer</option><option>Other</option></select></label>
      <label>Annual toy purchase volume<select name="volume"><option>Not sure yet</option><option>Under 1 container</option><option>1-5 containers</option><option>5+ containers</option></select></label>
      <label class="full">Need private label / OEM packaging?<select name="oem"><option>No, standard packaging is fine</option><option>Yes, private label</option><option>Yes, custom product (ODM)</option></select></label>
      <label class="full">Message<textarea name="message" rows="5" placeholder="Target quantities, required certifications (EN71, ASTM F963…), packaging needs, delivery date"></textarea></label>
      <input type="text" name="website" tabindex="-1" autocomplete="off" style="display:none" aria-hidden="true">
      <div class="full"><button class="btn btn-primary" type="submit">Send inquiry</button></div>
      <p class="full" style="font-size:.85rem;color:var(--muted);margin:0">We only use your details to answer this inquiry.</p>
    </form>
  </div>
</section>
<?php get_footer();
