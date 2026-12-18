import re
G=open('/tmp/concepts/src/G-SunnyPopFull.dc.html').read()
lines=G.split('\n')
head_end=G.index('<main id="main">')
HEAD=G[:head_end]
INQ=G[G.index('<section class="sec" id="inquiry"'):G.index('</main>')]
FOOT=G[G.index('</main>')+len('</main>'):G.index('<div class="mbar">')]
TAIL=G[G.index('</x-dc>'):]
EXTRA_CSS='''
.crumb{font-size:14px;color:#6B5443;display:flex;flex-wrap:wrap;gap:6px}.crumb a{color:#6B5443}.crumb b{color:#3B2314}
.fchip{display:inline-flex;align-items:center;gap:6px;min-height:40px;padding:0 14px;border-radius:999px;border:1.5px solid #D9CBB8;background:#fff;font-weight:700;font-size:14px;color:#3B2314;text-decoration:none;white-space:nowrap}
.fchip i{font-style:normal;color:#6B5443;font-weight:600}
.fchip.on{background:#3B2314;border-color:#3B2314;color:#fff}.fchip.on i{color:#FFE9C7}
.pk{display:inline-block;font-size:12px;font-weight:700;color:#3E6B12;background:#EAF6DA;border-radius:999px;padding:2px 10px}
.spec{width:100%;border-collapse:collapse;font-size:15px}.spec th,.spec td{text-align:left;padding:12px 14px;border-bottom:1px solid #E6DCCB;vertical-align:top}.spec th{width:38%;color:#6B5443;font-weight:600;background:#FFFBF2}
.sub{display:flex;gap:6px;overflow:auto}.sub a{flex:none}.sub a{padding:14px 16px;font-weight:700;font-size:15px;text-decoration:none;color:#6B5443;border-bottom:3px solid transparent;white-space:nowrap}.sub a.on{color:#3B2314;border-color:#FF5A36}
.qty{display:flex;align-items:center;border:1.5px solid #CDBFA9;border-radius:999px;background:#fff;height:50px}.qty span{width:44px;text-align:center;font-weight:800;font-size:20px;color:#3B2314}.qty input{border:0;min-height:0;height:44px;width:90px;text-align:center;font-weight:700;padding:0}
@media (max-width:960px){.pg{grid-template-columns:1fr!important}.side{display:none!important}}
@media (max-width:620px){.g4c{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:12px!important}.g4c h3{font-size:15px!important}.g4c .card{padding:8px!important}.g4c p{font-size:13px!important}.fbar{position:static!important}.th{gap:6px!important}.cta2{white-space:normal!important;text-align:center;padding:8px 18px!important}.spec th{width:44%}h1{font-size:34px!important}}
'''
def page(title,desc,main,mbar,height):
    h=HEAD.replace('<title>Sunseed Toys homepage, Sunny Pop</title>','<title>%s</title>'%title)
    h=re.sub(r'<meta name="description" content="[^"]*">','<meta name="description" content="%s">'%desc,h)
    h=h.replace('</style>',EXTRA_CSS+'</style>',1)
    t=re.sub(r'"height":\d+','"height":%d'%height,TAIL)
    return h+'<main id="main">\n'+main+'\n'+INQ+'</main>'+FOOT+mbar+'\n'+t
def card(img,sku,name,spec,pack,alt,added=False,fit='contain'):
    btn=('<a class="btn" href="#inquiry" style="width:100%;min-height:42px;background:#EAF6DA;border:1.5px solid #3E6B12;color:#3E6B12">✓ In your list</a>' if added else
         '<a class="btn" href="#inquiry" style="width:100%;min-height:42px;background:#fff;border:1.5px solid #3B2314">+ Add to list</a>')
    return f'''<div class="card" style="padding:12px;display:flex;flex-direction:column"><a href="#" style="text-decoration:none"><div class="fr" style="position:relative;padding:{0 if fit=='cover' else 14}px;overflow:hidden"><img src="assets/{img}.webp" alt="{alt}" style="object-fit:{fit}"><span class="no">{sku}</span></div><h3 style="font-size:18px;margin:14px 6px 0">{name}</h3></a><p style="margin:6px 6px 10px;font-size:14px;color:#6B5443;flex:1">{spec}</p><div style="margin:0 6px 12px"><span class="pk">{pack}</span></div><div style="padding:0 6px 6px">{btn}</div></div>'''
