<?php defined('ABSPATH') || exit; get_header(); $c = sunseed_company();
sunseed_schema_add(['@type' => 'AboutPage', 'name' => 'About Sunseed Toys', 'url' => get_permalink(), 'about' => ['@id' => sunseed_org_id()]]); ?>
<section class="wrap">
  <div class="eyebrow">About us</div>
  <h1>About Sunseed Toys</h1>
  <div class="answer-box"><p style="margin:0"><b>Sunseed Toys</b> is the trading name of <b><?php echo esc_html($c['legal_name']); ?></b>, a toy manufacturer that designs, produces and exports squishy and stress toys, magic sand, slime and DIY kits, plush toys, baby dolls and fashion dolls. It owns three brands: <b>Sunseed Toys</b> (squeeze, sand, slime and DIY), <b>Baby Sweet Love</b> (baby dolls and playsets) and <b>Fun Star</b> (plush). Customers include importers, retail chains and online sellers worldwide.</p></div>
</section>
<section class="section"><div class="wrap grid g2" style="align-items:center">
  <div>
    <h2>Audited, retail-proven supply</h2>
    <p>The factory operates under the following audit and quality programs. Copies are available to qualified buyers on request.</p>
    <table class="specs"><tbody>
      <?php foreach ($c['certifications'] as $cert): ?><tr><th><?php echo esc_html($cert['name']); ?></th><td><?php echo esc_html($cert['desc']); ?></td></tr><?php endforeach; ?>
      <tr><th>Retail reference</th><td><?php echo esc_html(implode(', ', $c['retail_references'])); ?></td></tr>
      <?php if ($c['founded']): ?><tr><th>Founded</th><td><?php echo esc_html($c['founded']); ?></td></tr><?php endif; ?>
      <?php if ($c['address']): ?><tr><th>Address</th><td><?php echo esc_html($c['address']); ?></td></tr><?php endif; ?>
    </tbody></table>
  </div>
  <?php echo sunseed_img(sunseed_media_id('hktdc-2027-invite.webp'), 'large', ['class' => 'feature-img narrow', 'alt' => 'Sunseed Toys factory building and trade show booth']); ?>
</div></section>
<section class="section soft"><div class="wrap">
  <h2>What we make</h2>
  <div class="grid g3"><?php foreach (sunseed_categories() as $slug => $cat): ?><a class="card" style="text-decoration:none;color:inherit" href="<?php echo esc_url(home_url("/products/$slug/")); ?>"><h3><?php echo esc_html($cat['name']); ?></h3><p style="margin:0;color:var(--muted)"><?php echo esc_html($cat['short']); ?></p></a><?php endforeach; ?></div>
</div></section>
<?php sunseed_part('cta'); get_footer();
