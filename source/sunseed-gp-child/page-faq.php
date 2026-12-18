<?php defined('ABSPATH') || exit; get_header();
$all = sunseed_buyer_faqs(); foreach (sunseed_categories() as $cat) $all = array_merge($all, $cat['faqs']);
sunseed_faq_schema($all); ?>
<section class="wrap narrow-wrap" style="padding-bottom:40px">
  <h1>Wholesale FAQ</h1>
  <h2 class="h-sm" style="margin-top:24px">Ordering & compliance</h2>
  <?php sunseed_part('faq', ['faqs' => sunseed_buyer_faqs()]); ?>
  <?php foreach (sunseed_categories() as $cat): ?><h2 class="h-sm" style="margin-top:24px"><?php echo esc_html($cat['name']); ?></h2><?php sunseed_part('faq', ['faqs' => $cat['faqs']]); ?><?php endforeach; ?>
</section>
<?php sunseed_part('cta'); get_footer();
