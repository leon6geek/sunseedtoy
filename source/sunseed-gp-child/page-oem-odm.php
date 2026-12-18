<?php defined('ABSPATH') || exit; get_header();
$faqs = [
  ['q' => 'What can be customized?', 'a' => 'Packaging artwork and logo, color assortments, display box and blister formats, inserts and multi-language warnings. For ODM projects, new molds, characters and play features can be developed.'],
  ['q' => 'How does a private label project start?', 'a' => 'Send the item numbers you want to private label, your target quantity, market and packaging idea. Sunseed confirms feasibility, MOQ, cost and timeline in the quotation, then prepares artwork proofs and pre-production samples for approval.'],
  ['q' => 'Which markets can packaging be prepared for?', 'a' => "Packaging can be adapted to your market's language and warning requirements. Existing Sunseed packaging already covers English and Russian for selected items."],
]; ?>
<section class="wrap">
  <div class="eyebrow">OEM · ODM · Private label</div>
  <h1>Your brand on proven, trending toys</h1>
  <div class="answer-box"><p style="margin:0">Sunseed Toys offers private label (OEM) packaging on its existing squishy, magic sand, slime, DIY, plush and doll ranges, and ODM development of new products. Buyers choose an item, define packaging, assortment and market requirements, approve samples, then go to mass production with inspection.</p></div>
</section>
<section class="section"><div class="wrap grid g3">
  <div class="card"><h3>Private label (OEM)</h3><p>Put your logo and artwork on an existing Sunseed item. Fastest route to an exclusive product, ideal for Amazon brands and retail own-labels.</p></div>
  <div class="card"><h3>Custom assortment</h3><p>Choose colors, characters and pack counts per display box. Build seasonal or channel-exclusive assortments.</p></div>
  <div class="card"><h3>New development (ODM)</h3><p>Develop new characters, molds and play features with our design team, based on your brief and target price.</p></div>
</div></section>
<section class="section soft"><div class="wrap">
  <h2>Private label process</h2>
  <div class="grid g4 steps" style="margin-top:22px">
    <div class="step"><h3>Brief</h3><p>Item numbers or concept, quantity, market, target price.</p></div>
    <div class="step"><h3>Quotation</h3><p>Feasibility, MOQ, cost and timeline confirmed.</p></div>
    <div class="step"><h3>Artwork & samples</h3><p>Packaging proofs and pre-production samples for approval and testing.</p></div>
    <div class="step"><h3>Production</h3><p>Mass production, inspection and shipment.</p></div>
  </div>
</div></section>
<section class="section"><div class="wrap narrow-wrap"><h2>OEM FAQ</h2><?php sunseed_part('faq', ['faqs' => $faqs, 'open' => true, 'schema' => true]); ?></div></section>
<?php sunseed_part('cta', ['title' => 'Start a private label project', 'text' => 'Tell us which items, your quantity and your market. We reply within one business day.']); get_footer();
