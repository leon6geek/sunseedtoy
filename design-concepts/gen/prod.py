import sys;sys.path.insert(0,'/tmp/concepts/gen')
from common import *
L='#E6DCCB'
thumbs=[('squishy-buns','Pastel buns'),('squishy-rainbow','Rainbow in steamer'),('g-8732-2','Glitter, 8.5 cm'),('g-8732-5','Squisqui Bun display'),('g-8732-7','Light-up display'),('g-8732-8','Sugar edition')]
th=''.join(f'<div style="background:#FFF6E3;border:{"2.5px solid #3B2314" if i==0 else "1px solid "+L};border-radius:14px;overflow:hidden;aspect-ratio:1/1"><img src="assets/{a}.webp" alt="8732 {t}" style="width:100%;height:100%;object-fit:cover"></div>' for i,(a,t) in enumerate(thumbs))
variants=[('squishy-buns','8732-1','Pastel','6 colours, smiling faces'),('g-8732-2','8732-2 / -3','Glitter','Glitter gel, 6 colours'),('squishy-rainbow','8732-4','Rainbow','Gradient bun in steamer'),('g-8732-5','8732-5 / -6','Squisqui Bun','Pastel, gold, clear, glitter mix'),('g-8732-7','8732-7','Light-up','Glows when squeezed'),('g-8732-8','8732-8','Sugar edition','Sugar-bead filling')]
vc=''.join(f'<div class="card2" style="padding:10px"><div style="background:#FFF6E3;border-radius:14px;overflow:hidden;aspect-ratio:1/1"><img src="assets/{a}.webp" alt="Squishy bun variant {c}" style="width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply"></div><div style="padding:10px 4px 4px"><div style="font-size:12px;font-weight:800;color:#C4421B">{c}</div><b>{n}</b><div style="font-size:13px;color:#6B5443">{d}</div></div></div>' for a,c,n,d in variants)
vchips=''.join(f'<a class="fchip{" on" if i==0 else ""}" href="#variants" style="min-height:36px">{n}</a>' for i,(a,c,n,d) in enumerate(variants))
rel=[('p-butter','8790','Butter Squishy, Crunchy Slow Rising','14 × 4 cm · 144 pcs/ctn','12-pc display','Butter squishy display box'),
     ('squishy-cubes','8668','Maltose Squish Cube','6 cm clear cube · 4 finishes','Assorted finishes','Maltose squish cubes'),
     ('advent','8805','Mystery Dumpling Advent Calendar','24 days, 24 surprises','Gift box','Mystery dumpling advent calendar'),
     ('squishy-share','8806','Crunchy Rainbow Squishy Sticks','Cracking shell, rainbow foam','Clear case','Crunchy rainbow squishy stick')]
relg=''.join(card(*r,fit='cover' if r[0]=='squishy-share' else 'contain') for r in rel)
main=f'''
<div style="background:#fff;border-bottom:1px solid {L}"><div class="w crumb" style="padding-top:14px;padding-bottom:14px"><a href="#">Home</a>/<a href="#">Products</a>/<a href="#">Squishy &amp; Stress Toys</a>/<b>8732 Squishy Bun</b></div></div>

<section style="padding:40px 0 64px">
<div class="w pg" style="display:grid;grid-template-columns:1.05fr 1fr;gap:56px;align-items:start">
<div>
<div class="card" style="padding:12px"><div style="background:#FFF6E3;border:2px solid #3B2314;border-radius:20px;overflow:hidden;aspect-ratio:1/1;position:relative"><img src="assets/squishy-buns.webp" alt="Sunseed 8732 squishy bun dumplings in six pastel colours" style="width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply;padding:24px"><span class="no" style="left:16px;top:16px;font-size:13px">Best seller</span></div></div>
<div class="th" style="display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:10px;margin-top:16px">{th}</div>
</div>
<div>
<div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center"><span class="chip" style="border-color:#3B2314">Item no. <b>&nbsp;8732</b></span><span class="chip" style="border-color:{L}">Brand: Sunseed Toys</span><span class="chip" style="border-color:{L}">Ages 3+</span></div>
<h1 style="font-size:clamp(34px,3.6vw,48px);margin-top:16px">Squishy Bun Dumpling Stress Toy (Squisqui Bun)</h1>
<p class="lead" style="margin-top:12px">Slow-squeeze dumpling squishies with kawaii faces, packed in a mini bamboo-style steamer box. Eight variants, from pastel and glitter to rainbow, light-up and sugar-bead editions, all in a 12-piece counter display.</p>
<div style="margin-top:22px"><div style="font-size:14px;font-weight:800;margin-bottom:8px">Variant</div><div style="display:flex;flex-wrap:wrap;gap:8px">{vchips}</div></div>
<table class="spec" style="margin-top:24px;border-top:1px solid {L}">
<tr><th>Bun size</th><td>8.5 × 4 cm</td></tr>
<tr><th>Unit packaging</th><td>Steamer box, 9.8 × 5.4 cm</td></tr>
<tr><th>Inner pack</th><td>12 pcs per display, 30 × 20 × 28 cm</td></tr>
<tr><th>MOQ &amp; carton</th><td>Confirmed in your quotation</td></tr>
</table>
<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-top:24px">
<div class="qty" aria-label="Target quantity"><span>−</span><input value="1,200" aria-label="Target quantity in pieces"><span>+</span></div><span style="font-size:14px;color:#6B5443">pcs (100 displays)</span>
</div>
<div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:18px"><a class="btn amber" href="#inquiry" style="flex:1;min-width:220px">+ Add to inquiry list</a><a class="btn calm" href="#">WhatsApp Emma</a></div>
<div style="display:grid;gap:8px;margin-top:22px;font-size:14px"><div class="ck" style="margin:0">Quotation with price, MOQ and carton data within one business day</div><div class="ck" style="margin:0">EN 71 / ASTM F963 test reports for your market on request</div><div class="ck" style="margin:0">Private label steamer box and display available on volume orders</div></div>
<a href="#" style="display:inline-block;margin-top:18px;font-size:14px;font-weight:700">Download the Squeeze Toys catalog (PDF) →</a>
</div>
</div>
</section>

<div style="background:#fff;border-top:1px solid {L};border-bottom:1px solid {L};position:sticky;top:0;z-index:5"><nav class="w sub" aria-label="Product sections"><a class="on" href="#overview">Overview</a><a href="#specs">Specifications</a><a href="#variants">Variants</a><a href="#packaging">Packaging</a><a href="#compliance">Compliance</a><a href="#pfaq">FAQ</a></nav></div>

<section class="sec" id="overview" style="background:#fff">
<div class="w two" style="display:grid;grid-template-columns:1.1fr 1fr;gap:56px;align-items:start">
<div><div class="eb">Why it sells</div><h2 style="font-size:36px">A gift-ready squishy that sells itself on video</h2>
<p class="lead">The steamer-box presentation makes a 4-inch squishy look like a gift, so it works at the counter, in gift shops and as a TikTok unboxing. Slow rising and a soft squeeze give the satisfying moment that short videos need.</p>
<div style="display:grid;gap:4px;margin-top:20px"><div class="ck">Six colours assorted in each 12-piece display, so one SKU fills a shelf facing</div><div class="ck">Light-up, glitter and sugar-bead editions refresh the line without new tooling</div><div class="ck">Pairs with 8805 Mystery Dumpling advent calendar for a Christmas program</div></div></div>
<div id="specs"><div class="eb">Specifications</div><h2 style="font-size:36px">Item 8732 at a glance</h2>
<table class="spec" style="margin-top:22px;border:1px solid {L};border-radius:16px;overflow:hidden;border-collapse:separate;border-spacing:0">
<tr><th>Item number</th><td>8732 (variants 8732-1 to 8732-8)</td></tr>
<tr><th>Product name</th><td>Squishy Bun / Squisqui Dumplings</td></tr>
<tr><th>Category</th><td><a href="#">Squishy &amp; Stress Toys</a></td></tr>
<tr><th>Product size</th><td>8.5 × 4 cm</td></tr>
<tr><th>Unit packaging</th><td>Steamer box 9.8 × 5.4 cm</td></tr>
<tr><th>Display</th><td>12 pcs, 30 × 20 × 28 cm</td></tr>
<tr><th>Age grading</th><td>3+ (as printed on display)</td></tr>
<tr><th>Carton size, pcs/ctn, MOQ</th><td>Confirmed in your quotation</td></tr>
<tr><th>OEM / private label</th><td>Yes, on volume orders</td></tr>
</table></div>
</div>
</section>

<section class="sec" id="variants" style="border-top:1px solid {L}">
<div class="w"><div class="eb">Variants</div><h2 style="font-size:36px">Eight versions, one item number</h2><p class="lead">Quote one variant or an assortment. Note the variant code in your inquiry.</p>
<div class="g5" style="display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px;margin-top:28px">{vc}</div></div>
</section>

<section class="sec" id="packaging" style="background:#fff;border-top:1px solid {L}">
<div class="w two" style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center">
<div class="card2" style="padding:12px"><img src="assets/g-8732-7.webp" alt="Squishy Dumplings 12-piece light-up counter display" style="border-radius:14px"></div>
<div><div class="eb">Packaging &amp; display</div><h2 style="font-size:36px">Counter display that sells without staff</h2><p class="lead">Twelve steamer boxes stand in a printed display tray with a header card, ready for the till point. Sizes for shelf planning are listed below.</p>
<table class="spec" style="margin-top:20px;border-top:1px solid {L}"><tr><th>Display tray</th><td>30 × 20 × 28 cm</td></tr><tr><th>Pieces per display</th><td>12, assorted colours</td></tr><tr><th>Unit box</th><td>9.8 × 5.4 cm steamer</td></tr><tr><th>Custom packaging</th><td>Logo, colours and languages on volume orders</td></tr></table></div>
</div>
</section>

<section class="sec" id="compliance" style="border-top:1px solid {L};padding:64px 0">
<div class="w"><div class="card2 two" style="display:grid;grid-template-columns:1fr 1.4fr;gap:32px;padding:32px;align-items:center">
<div><div class="eb">Compliance &amp; documents</div><h2 style="font-size:30px">Paperwork your importer will ask for</h2></div>
<div class="g3" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;font-size:14px">
<div style="background:#FFFBF2;border:1px solid {L};border-radius:14px;padding:16px"><b>Test reports</b><div style="color:#6B5443">EN 71 (EU/UK), ASTM F963 / CPSIA (US) on request</div></div>
<div style="background:#FFFBF2;border:1px solid {L};border-radius:14px;padding:16px"><b>Factory audits</b><div style="color:#6B5443">BSCI, SQP, WCA, ISO programs</div></div>
<div style="background:#FFFBF2;border:1px solid {L};border-radius:14px;padding:16px"><b>Labelling</b><div style="color:#6B5443">Age grading and non-food warnings on pack</div></div>
</div></div></div>
</section>

<section class="sec" id="pfaq" style="background:#fff;border-top:1px solid {L}">
<div class="w two" style="display:grid;grid-template-columns:1fr 1.6fr;gap:48px;align-items:start">
<div><div class="eb">About item 8732</div><h2>Squishy bun FAQ</h2></div>
<div style="display:grid;gap:10px">
<details open><summary>How big is the squishy bun and how is it packed?</summary><p>Each bun is 8.5 × 4 cm and comes in its own steamer-style box (9.8 × 5.4 cm). Twelve boxes are packed in a counter display of 30 × 20 × 28 cm.</p></details>
<details><summary>Can I order a single variant instead of an assortment?</summary><p>Tell us the variant codes (8732-1 to 8732-8) and the quantity of each. The sales team confirms whether a single-colour or custom assortment is possible for your quantity.</p></details>
<details><summary>Is private label available for the steamer box?</summary><p>Yes. Logo, colours and language on the steamer box and display can be customised on volume orders. Share your artwork or brand guide in the inquiry.</p></details>
<details><summary>What is the MOQ and carton quantity?</summary><p>MOQ and carton data depend on variant and packaging, and are confirmed in the quotation, usually within one business day.</p></details>
</div></div>
</section>

<section class="sec" style="background:#FFF1D6;border-top:1px solid {L}">
<div class="w"><div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px;margin-bottom:28px"><div><div class="eb">Often quoted together</div><h2 style="font-size:36px">Build a squishy assortment</h2></div><a class="btn calm" href="#">All 61 squishy &amp; stress toys</a></div>
<div class="g4 g4c" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px">{relg}</div></div>
</section>
'''
mbar='<div class="mbar"><a class="btn calm" href="#">WhatsApp</a><a class="btn amber" href="#inquiry" style="flex:2">+ Add to inquiry</a></div>'
out=page('8732 Squishy Bun Dumpling Stress Toy, Wholesale | Sunseed Toys','Wholesale squishy bun dumpling stress toy, item 8732: 8.5 cm bun in steamer box, 12-pc counter display, 8 variants including glitter, rainbow and light-up. OEM packaging. Quote in one business day.',main,mbar,6000)
out=out.replace('Inquiry list · 0','Inquiry list · 1').replace('Your list: no items yet. Add products above.','Your list: 8732 Squishy Bun × 1,200 pcs.')
open('/tmp/concepts/src/I-Product.dc.html','w').write(out)
