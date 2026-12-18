import sys;sys.path.insert(0,'/tmp/concepts/gen')
from common import *
L='#E6DCCB'
cards=[
 ('squishy-buns','8732','Squishy Bun / Squisqui Dumplings','8.5 cm bun in steamer box · 8 variants','12-pc display','Pastel squishy bun dumplings with faces',True),
 ('p-butter','8790','Butter Squishy, Crunchy Slow Rising','14 × 4 cm · 144 pcs/ctn','12-pc display','Butter squishy display box',False),
 ('squishy-cubes','8668','Maltose Squish Cube','6 cm clear cube · glitter, pearl, marble, jelly','Assorted finishes','Maltose squish cubes',True),
 ('squishy-share','8806','Crunchy Rainbow Squishy Sticks','Cracking shell, rainbow foam inside','Clear case','Crunchy rainbow squishy stick being cracked',False),
 ('squishy-paw','8807','Crunchy Cat Paw Squishy','Crack-shell pastel paw, ASMR sound','ASMR crunchy','Crunchy cat paw squishy',False),
 ('p-capy','8965','Capybara Pinch Toy','6 × 5.6 × 7.2 cm · 4 expressions','Individual box','Four capybara pinch toys',False),
 ('squishy-faces','8791','Funny Face Squishy Ball','11 cm · 6 expressions','Assorted','Funny face squishy balls',False),
 ('p-inkcube','9606','Ink Cube Squishy','Clear cube with colour-ink swirl','Assorted colours','Ink cube squishies in four colours',False),
 ('squishy-fruit-ball','9605','Fruit Inside Clear Squishy Ball','Clear gel ball with fruit slices','Assorted','Clear squishy balls with fruit inside',False),
 ('squishy-fruit-bar','9603','Fruit Jelly Bar Squishy','Clear bars with fruit inserts','Assorted','Fruit jelly bar squishies',False),
 ('p-octopus','8716','Stretchy Snappy Octopus','8 × 8 × 6 cm · 144 pcs/2 inner','Display box','Stretchy octopus squishies',False),
 ('advent','8805','Mystery Dumpling Advent Calendar','24 days, 24 surprises · Christmas','Gift box','Mystery dumpling advent calendar',False),
]
grid=''.join(card(i,s,n,sp,pk,a,ad,'cover' if i in('squishy-share','squishy-paw','squishy-fruit-bar') else 'contain') for i,s,n,sp,pk,a,ad in cards)
types=[('All',61,True),('Food &amp; bun squishies',9,False),('Maltose &amp; gel',8,False),('Crunchy ASMR',6,False),('Stretchy &amp; TPR',12,False),('Stress &amp; water balls',10,False),('Mystery &amp; seasonal',7,False),('Puppets &amp; blocks',7,False)]
chips=''.join(f'<a class="fchip{" on" if on else ""}" href="#grid">{t}{" <i>61</i>" if on else ""}</a>' for t,n,on in types)
main=f'''
<div style="background:#fff;border-bottom:1px solid {L}"><div class="w crumb" style="padding-top:14px;padding-bottom:14px"><a href="#">Home</a>/<a href="#">Products</a>/<b>Squishy &amp; Stress Toys</b></div></div>

<section style="background:#FFFBF2;padding:48px 0 56px">
<div class="w two" style="display:grid;grid-template-columns:1.15fr 1fr;gap:48px;align-items:center">
<div>
<div class="eb">Category · 61 items in stock range</div>
<h1 style="font-size:clamp(38px,4.6vw,60px)">Wholesale Squishy &amp; Stress Relief Toys</h1>
<p class="lead" style="max-width:600px">Factory-direct squeeze toys from Chenghai, China: maltose cubes, squishy buns, butter and cheese squishies, crunchy ASMR shells, water stress balls, stretchy TPR animals and mystery formats. Most items ship in counter display boxes or blister cards, so they are shelf-ready for impulse, gift and party retail.</p>
<div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:26px"><a class="btn amber" href="#inquiry">Get a squishy quote →</a><a class="btn calm cta2" href="#">Download Squeeze Toys catalog (PDF, 25 pages)</a></div>
<div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:22px;font-size:14px;color:#6B5443"><span style="font-weight:700;color:#3B2314">Bought by:</span><span class="chip">Importers &amp; distributors</span><span class="chip">Dollar &amp; gift stores</span><span class="chip">Amazon / TikTok sellers</span><span class="chip">Party &amp; promo</span></div>
</div>
<div style="position:relative">
<div class="card" style="padding:12px;transform:rotate(1.5deg)"><div style="background:#FFE3EC;border:2px solid #3B2314;border-radius:20px;overflow:hidden;aspect-ratio:4/3"><img src="assets/squishy-faces.webp" alt="Assorted funny face squishy toys" style="width:100%;height:100%;object-fit:cover;mix-blend-mode:multiply"></div></div>
<div class="card" style="position:absolute;left:-12px;bottom:-26px;width:42%;padding:8px;transform:rotate(-4deg)"><div style="background:#FFF6E3;border:2px solid #3B2314;border-radius:16px;overflow:hidden;aspect-ratio:1/1"><img src="assets/squishy-cubes.webp" alt="Maltose squish cubes" style="width:100%;height:100%;object-fit:cover;mix-blend-mode:multiply"></div></div>
</div>
</div>
</section>

<section aria-label="Category facts" style="background:#fff;border-top:1px solid {L};border-bottom:1px solid {L}">
<div class="w g4" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0">
<div style="padding:22px 18px;border-right:1px solid {L}"><div style="font:700 28px Fredoka">61</div><div style="font-size:14px;color:#6B5443">items with item numbers and sizes</div></div>
<div style="padding:22px 18px;border-right:1px solid {L}"><div style="font:700 28px Fredoka">12–24 pcs</div><div style="font-size:14px;color:#6B5443">counter display boxes, blisters, header bags</div></div>
<div style="padding:22px 18px;border-right:1px solid {L}"><div style="font:700 28px Fredoka">EN71 · ASTM</div><div style="font-size:14px;color:#6B5443">test reports for your market on request</div></div>
<div style="padding:22px 18px"><div style="font:700 28px Fredoka">1 day</div><div style="font-size:14px;color:#6B5443">quotation reply with MOQ and carton data</div></div>
</div>
</section>

<section class="sec" id="grid" style="padding-top:40px">
<div class="w">
<div class="fbar" style="position:sticky;top:0;z-index:5;background:#FFFBF2;padding:12px 0 16px;border-bottom:1px solid {L};margin-bottom:26px">
<div style="display:flex;flex-wrap:wrap;gap:8px">{chips}</div>
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-top:14px;font-size:14px">
<div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center"><span style="color:#6B5443;font-weight:700">Packaging:</span><a class="fchip" href="#grid" style="min-height:34px">Display box</a><a class="fchip" href="#grid" style="min-height:34px">Blister card</a><a class="fchip" href="#grid" style="min-height:34px">Header bag</a><a class="fchip" href="#grid" style="min-height:34px">Gift / colour box</a></div>
<div style="display:flex;gap:12px;align-items:center"><span style="color:#6B5443">Showing <b style="color:#3B2314">12 of 61</b></span><label style="display:flex;align-items:center;gap:8px;font-weight:600">Sort<select style="min-height:38px;border-radius:999px"><option>Best sellers</option><option>Newest</option><option>Item number</option></select></label></div>
</div>
</div>
<div class="g4 g4c" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px">{grid}</div>
<div style="display:flex;flex-direction:column;align-items:center;gap:10px;margin-top:36px"><a class="btn calm" href="#grid" style="min-width:280px">Show 12 more · 49 left</a><span style="font-size:13px;color:#6B5443">Page 1 of 6 · <a href="#">2</a> · <a href="#">3</a> · <a href="#">Next</a></span></div>
<div class="card2 two" style="display:grid;grid-template-columns:1fr auto;gap:20px;align-items:center;margin-top:44px;padding:26px 30px">
<div><h3 style="font-size:24px">Looking for a squishy you saw on TikTok or Amazon?</h3><p style="margin:6px 0 0;color:#6B5443">Send a photo or link. We tell you within one business day if we make it, or quote a custom version with your packaging.</p></div>
<div style="display:flex;flex-wrap:wrap;gap:10px"><a class="btn calm" href="#">WhatsApp a photo</a><a class="btn amber" href="#inquiry">Request a custom quote</a></div>
</div>
</div>
</section>

<section class="sec" style="background:#fff;border-top:1px solid {L}">
<div class="w two" style="display:grid;grid-template-columns:1fr 1.35fr;gap:56px;align-items:start">
<div><div class="eb">Why buy squishies from Sunseed</div><h2>Built for shelves, carts and short video</h2><p class="lead">Three reasons buyers move their squeeze-toy program to us.</p>
<div style="display:grid;gap:14px;margin-top:28px">
<div class="card2" style="padding:20px 22px"><h3 style="font-size:19px">Shelf-ready formats</h3><p style="margin:6px 0 0;color:#6B5443;font-size:15px">12, 24 and 40-piece display boxes, blister cards and header bags, with carton sizes listed on every product page.</p></div>
<div class="card2" style="padding:20px 22px"><h3 style="font-size:19px">Trend pipeline</h3><p style="margin:6px 0 0;color:#6B5443;font-size:15px">ASMR crunchy, slow-rising, light-up and mystery formats refreshed each season, plus Easter, Valentine and Christmas programs.</p></div>
<div class="card2" style="padding:20px 22px"><h3 style="font-size:19px">Compliance focus</h3><p style="margin:6px 0 0;color:#6B5443;font-size:15px">Non-food warnings, age grading and test reports for your destination market, available on request.</p></div>
</div></div>
<div><div class="eb">Packaging formats</div><h2 style="font-size:32px">Which format fits your channel?</h2>
<table class="spec" style="margin-top:22px;border:1px solid {L};border-radius:16px;overflow:hidden;border-collapse:separate;border-spacing:0">
<tr><th style="background:#FFF1D6;color:#3B2314;font-weight:800">Format</th><th style="background:#FFF1D6;color:#3B2314;font-weight:800;width:auto">Example from the range</th></tr>
<tr><th>Counter display box<br><span style="font-size:13px">gift, dollar, convenience</span></th><td><b>8790</b> Butter Squishy: 12 pcs, display 26.5 × 14 × 9 cm, 144 pcs/ctn</td></tr>
<tr><th>Blister card<br><span style="font-size:13px">peg hooks, supermarkets</span></th><td><b>8701</b> Stress Balls 3-Pack: 4 cm balls, blister 11 × 17 cm</td></tr>
<tr><th>Header bag<br><span style="font-size:13px">party, promo, low price point</span></th><td><b>8656</b> Pull Stretch Squeeze Cat Paw 3-Pack</td></tr>
<tr><th>Colour box / tub<br><span style="font-size:13px">online, gift</span></th><td><b>8724</b> Squlshies 40 pcs: box 21 × 4.5 × 16 cm, 48 pcs/ctn</td></tr>
<tr><th>Private label<br><span style="font-size:13px">brands, chains</span></th><td>Your logo, inserts and assortment on volume orders. <a href="#">How OEM works</a></td></tr>
</table></div>
</div>
</section>

<section class="sec" style="border-top:1px solid {L}">
<div class="w two" style="display:grid;grid-template-columns:1fr 1.6fr;gap:48px;align-items:start">
<div><div class="eb">Squishy wholesale FAQ</div><h2>What buyers ask about squishies</h2><p class="lead">More detail in our <a href="#">Squishy toy wholesale guide</a>.</p></div>
<div style="display:grid;gap:10px">
<details open><summary>What packaging formats are available for squishy toys?</summary><p>Most Sunseed squishy toys come in counter display boxes (typically 12 or 24 pieces), blister cards, header bags or individual colour boxes. Carton size and quantity per carton are listed on each product page when available.</p></details>
<details><summary>Can I mix designs and colours in one order?</summary><p>Many items are packed as assorted colours or designs in one display box. Tell us your target assortment in the inquiry and the sales team will confirm what is possible.</p></details>
<details><summary>Do you offer seasonal squishy programs?</summary><p>Yes. The range includes Easter surprise eggs (8683), Valentine heart squeeze toys (8741) and a 24-day mystery dumpling advent calendar for Christmas (8805).</p></details>
<details><summary>What is the MOQ for squishy toys?</summary><p>MOQ depends on the item and packaging. Standard packaging usually has a lower MOQ than private label. Add items with your target quantities and we confirm MOQ in the quotation.</p></details>
<details><summary>Which safety tests can you provide?</summary><p>Tell us your destination market. We provide relevant reports, for example EN 71 for the EU and UK or ASTM F963 / CPSIA documentation for the US, or arrange testing at an accredited lab.</p></details>
</div>
</div>
</section>

<section class="sec" style="background:#fff;border-top:1px solid {L};padding:64px 0">
<div class="w"><h2 style="font-size:30px;margin-bottom:22px">Other categories to consolidate in one container</h2>
<div class="g4" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px">
<a class="card2" href="#" style="text-decoration:none;padding:10px;display:flex;gap:12px;align-items:center"><img src="assets/magic-sand.webp" alt="" style="width:72px;height:72px;object-fit:cover;border-radius:12px"><b>Slime, Magic Sand &amp; DIY →</b></a>
<a class="card2" href="#" style="text-decoration:none;padding:10px;display:flex;gap:12px;align-items:center"><img src="assets/plush-corn.webp" alt="" style="width:72px;height:72px;object-fit:cover;border-radius:12px;background:#FFF2CC"><b>Plush Toys →</b></a>
<a class="card2" href="#" style="text-decoration:none;padding:10px;display:flex;gap:12px;align-items:center"><img src="assets/doll-bath.webp" alt="" style="width:72px;height:72px;object-fit:cover;border-radius:12px"><b>Baby Dolls &amp; Playsets →</b></a>
<a class="card2" href="#" style="text-decoration:none;padding:10px;display:flex;gap:12px;align-items:center"><img src="assets/fashion-row.webp" alt="" style="width:72px;height:72px;object-fit:cover;border-radius:12px"><b>Fashion &amp; Mini Dolls →</b></a>
</div></div>
</section>
'''
mbar='<div class="mbar"><a class="btn calm" href="#inquiry">Inquiry list · 2</a><a class="btn amber" href="#inquiry">Get a quote</a></div>'
out=page('Wholesale Squishy &amp; Stress Toys Manufacturer | Sunseed Toys','Factory-direct squishy toys, stress balls, butter squishies, maltose cubes and stretchy dinosaurs in 12-24 pc display boxes. OEM packaging for importers, retailers and Amazon sellers.',main,mbar,6000)
out=out.replace('Inquiry list · 0','Inquiry list · 2').replace('Your list: no items yet. Add products above.','Your list: 8732 Squishy Bun, 8668 Maltose Cube.')
open('/tmp/concepts/src/H-Category.dc.html','w').write(out)
