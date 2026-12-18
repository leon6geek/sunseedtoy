<?php defined('ABSPATH') || exit;
// The one inquiry form (home page and /inquiry/). Posts to sunseed-core/inquiry.php.
$err = sanitize_key($_GET['err'] ?? '');
$msgs = ['missing' => 'Please fill in your name, a valid email, buyer type and a message.', 'expired' => 'The form expired. Please send it again.', 'rate' => 'Too many requests. Please email us directly.'];
$types = ['Importer / distributor', 'Retail chain / hypermarket', 'Amazon / online seller', 'Gift / party / promo store', 'Other']; ?>
<form class="inquiry" id="inq-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
  <div class="full">
    <h3>Wholesale inquiry</h3>
    <p class="muted" style="margin:6px 0 0;font-size:.875rem">Fields marked * are required. Your list: <span data-cart-summary>no items yet</span>.</p>
    <?php if (isset($msgs[$err])): ?><p class="notice" role="alert" style="margin:12px 0 0"><?php echo esc_html($msgs[$err]); ?></p><?php endif; ?>
  </div>
  <input type="hidden" name="action" value="sunseed_inquiry">
  <?php wp_nonce_field('sunseed_inquiry', '_sunseed_nonce'); ?>
  <input type="hidden" name="items" id="items-field">
  <label>Your name *<input name="name" required autocomplete="name" placeholder="Jane Buyer"></label>
  <label>Work email *<input name="email" type="email" required autocomplete="email" placeholder="jane@company.com"></label>
  <label>Company<input name="company" autocomplete="organization" placeholder="Company Ltd."></label>
  <label>Buyer type *<select name="buyer_type" required><option value="">Select…</option><?php foreach ($types as $t) echo '<option>' . esc_html($t) . '</option>'; ?></select></label>
  <label>WhatsApp (optional)<input name="whatsapp" type="tel" autocomplete="tel" placeholder="+1 555 0100"></label>
  <label>Target market<input name="country" autocomplete="country-name" placeholder="e.g. EU, US, Middle East"></label>
  <label class="full">Message *<textarea name="message" rows="4" placeholder="Item numbers, target quantities, packaging or private label needs"></textarea></label>
  <input type="text" name="website" tabindex="-1" autocomplete="off" style="display:none" aria-hidden="true">
  <button class="btn btn-primary full" type="submit">Send inquiry</button>
  <p class="full muted" style="font-size:.8rem;margin:0">We only use your details to answer this inquiry.</p>
</form>
