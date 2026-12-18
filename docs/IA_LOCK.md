# URL / IA lock

New site built from scratch; these URLs are fixed. Changing one needs a 301 and an update here.

| URL | Source | Schema |
|---|---|---|
| `/` | `front-page.php` (page "Home") | Organization, WebSite, ItemList, FAQPage |
| `/products/` | CPT archive `archive-sunseed_product.php` | BreadcrumbList |
| `/products/{category}/` | `taxonomy-sunseed_cat.php` | CollectionPage, FAQPage |
| `/products/{category}/{product}/` | `single-sunseed_product.php` | Product (no Offer), FAQPage |
| `/oem-odm/` `/about/` `/catalogs/` `/trade-shows/` `/faq/` | `page-{slug}.php` | FAQPage / AboutPage / DigitalDocument / ExhibitionEvent / FAQPage |
| `/inquiry/` `/thank-you/` | `page-inquiry.php`, `page-thank-you.php` | noindex, disallowed in robots.txt |
| `/guides/` `/guides/{post}/` | posts page `home.php`, `single.php` | Article |
| `/llms.txt` `/llms-full.txt` | `sunseed-core/llms.php` | text/plain |
| `/robots.txt` `/wp-sitemap.xml` | WordPress core, filtered | AI crawlers allowed |

Category slugs: `squishy-stress-toys`, `slime-sand-diy`, `plush-toys`, `baby-dolls`, `fashion-dolls`.
