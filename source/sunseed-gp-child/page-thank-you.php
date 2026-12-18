<?php defined('ABSPATH') || exit; get_header(); $c = sunseed_company(); ?>
<section class="section wrap center">
  <h1>Thank you, your inquiry is on its way</h1>
  <p class="lead"><?php echo esc_html($c['sales_contact']); ?> will reply within <?php echo esc_html($c['reply_promise']); ?>. While you wait, download the full catalogs.</p>
  <a class="btn btn-primary" href="<?php echo esc_url(home_url('/catalogs/')); ?>">Download catalogs</a>
</section>
<script>if (window.gtag) gtag('event', 'inquiry_thank_you');</script>
<?php get_footer();
