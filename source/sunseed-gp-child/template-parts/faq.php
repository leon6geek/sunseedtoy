<?php defined('ABSPATH') || exit;
// Visible FAQ and FAQPage schema come from the same array.
$faqs = $args['faqs'] ?? []; if (!$faqs) return;
if (!empty($args['schema'])) sunseed_faq_schema($faqs); ?>
<div>
<?php foreach ($faqs as $i => $f): ?>
  <details class="faq"<?php echo (!empty($args['open']) && !$i) ? ' open' : ''; ?>><summary><?php echo esc_html($f['q']); ?></summary><p><?php echo esc_html($f['a']); ?></p></details>
<?php endforeach; ?>
</div>
