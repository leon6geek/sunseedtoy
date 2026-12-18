# sunseedtoy.com

B2B wholesale site for Sunseed Toys (SUNSEED INTERNATIONAL LIMITED): squishy & stress toys, slime / magic sand / DIY kits, plush (Fun Star), baby dolls (Baby Sweet Love), fashion & mini dolls.

**Stack:** WordPress + official GeneratePress parent theme (never edited) + our child theme `sunseed-gp-child` + mu-plugin `sunseed-core`.

| Path | What it is |
|---|---|
| `source/sunseed-gp-child/` | Child theme: own `header.php`/`footer.php`, page templates, CSS (tokens → base → chrome → components → pages), `site.js`, self-hosted font, ACF JSON |
| `source/mu-plugins/sunseed-core.php` + `sunseed-core/` | Content model (`sunseed_product` CPT, `sunseed_cat` taxonomy, private `sunseed_inquiry`), company facts, the only SEO/schema output, `llms.txt`, inquiry handler |
| `data/` | Product (104 items) and series (35) data extracted from the catalog images, guide articles |
| `media/` | Product images, catalog page images, catalog PDFs (imported into the Media Library) |
| `scripts/import.php` | Idempotent importer: `wp eval-file scripts/import.php /path/to/repo` (set `SUNSEED_STATUS=draft` to import as drafts) |
| `scripts/local-wp.sh` | Builds a throwaway local site (SQLite) with everything symlinked and imported |
| `scripts/build-zips.sh` | Builds `dist/sunseed-gp-child.zip` and `dist/sunseed-core-mu-plugin.zip` for upload |
| `docs/` | Strategy (personas, conversion, SEO/GEO), IA lock, blockers, pilot pages |

## Local preview

```bash
scripts/local-wp.sh /tmp/wp
php -S localhost:8080 -t /tmp/wp/site /tmp/wp/router.php
```

## Optional wp-config constants

- `SUNSEED_INQUIRY_TO` – inquiry notification address (default: company email).
- `SUNSEED_LLMS_FILE` – path to a hand-written llms.txt that overrides the generated one.

Read `AGENTS.md` before changing anything.
