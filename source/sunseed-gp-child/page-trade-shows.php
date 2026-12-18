<?php defined('ABSPATH') || exit; get_header(); $c = sunseed_company(); $t = $c['trade_show'];
$img = sunseed_media_id('hktdc-2027-invite.webp');
sunseed_schema_add(['@type' => 'ExhibitionEvent', 'name' => "Sunseed Toys at {$t['name']} (Booth {$t['booth']})", 'startDate' => $t['start'], 'endDate' => $t['end'],
  'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode', 'eventStatus' => 'https://schema.org/EventScheduled',
  'location' => ['@type' => 'Place', 'name' => $t['venue'], 'address' => $t['address']],
  'organizer' => ['@type' => 'Organization', 'name' => 'Hong Kong Trade Development Council', 'url' => 'https://www.hktdc.com'],
  'performer' => ['@id' => sunseed_org_id()], 'image' => wp_get_attachment_url($img), 'description' => "Sunseed Toys and Baby Sweet Love exhibit at booth {$t['booth']}."]); ?>
<section class="wrap grid g2" style="align-items:start;padding-bottom:40px">
  <div>
    <h1>Meet us at <?php echo esc_html($t['name']); ?></h1>
    <table class="specs"><tbody>
      <tr><th>Booth</th><td><b><?php echo esc_html($t['booth']); ?></b></td></tr>
      <tr><th>Dates</th><td><?php echo esc_html($t['dates_label']); ?></td></tr>
      <tr><th>Venue</th><td><?php echo esc_html($t['venue'] . ', ' . $t['address']); ?></td></tr>
      <tr><th>Contact</th><td><?php echo esc_html($c['sales_contact']); ?> · <a href="mailto:<?php echo esc_attr($c['email']); ?>"><?php echo esc_html($c['email']); ?></a></td></tr>
    </tbody></table>
    <p>See the new Baby Sweet Love doll playsets, squishy, magic sand and DIY ranges. Book a time slot so the right product specialist is at the booth.</p>
    <a class="btn btn-primary" href="mailto:<?php echo esc_attr($c['email']); ?>?subject=<?php echo rawurlencode("Meeting at HKTDC Toys Fair 2027 booth {$t['booth']}"); ?>">Book a meeting</a>
  </div>
  <?php echo sunseed_img($img, 'large', ['class' => 'feature-img narrow', 'loading' => 'eager', 'alt' => "Sunseed Toys invitation to {$t['name']}, booth {$t['booth']}"]); ?>
</section>
<?php get_footer();
