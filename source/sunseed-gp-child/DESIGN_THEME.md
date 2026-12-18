# Design theme: G · Sunny Pop (B2B-restrained)

Chosen by Ricky on 2026-12-18. Mockup: branch `claude/project-thread-xx5q2l`, `design-concepts/G-SunnyPopFull.dc.html` (commit e7890ff); screenshots in the project folder `site-redesign/style-concepts/G-sunny-pop-full-*.png`.

**Rule: playful on products, calm on the frame.**
- Stickers (`.card-sticker`: 2.5px ink border, radius 28, 6px 6px 0 hard shadow) only on the hero photos and stats, category cards, product cards and seasonal cards.
- Everything else (trust strip, personas, steps, FAQ, forms) is white or cream with a 1px `--line` border, radius 20, no hard shadow (`.card`).
- Coral `--primary` with ink text is the only CTA colour (`.btn-primary`). Secondary buttons are white with an ink border (`.btn-ghost`, or `.btn-calm` in the header).
- Footer is light apricot; the dark ink panel is used only for the trade-fair block, the quote contact panel and the CTA band.
- No scroll-reveal or marquee animation.

| Token | Value |
|---|---|
| `--sun` | #FFC93C hero field |
| `--primary` / `--on-primary` | #FF5A36 coral / #3B2314 |
| `--lime` / `--lime-soft` / `--lime-ink` | #8DC63F / #EAF6DA / #3E6B12 (dots, ticks, OEM card) |
| `--ink` / `--muted` / `--accent-text` | #3B2314 / #6B5443 / #C4421B (eyebrows) |
| `--bg` / `--bg-alt` / `--frame` / `--line` / `--field-line` | #FFFBF2 / #FFF1D6 / #FFF6E3 / #E6DCCB / #CDBFA9 |
| `--tint-1..5` | #FFE3EC #DFF4FF #FFF2CC #EAF6DA #F0E6FF (category frames) |
| Fonts | Fredoka 500-700 headings, Nunito 400-900 body 16px (self-hosted, preloaded) |

Every color, radius, shadow and font is a custom property in `tokens.css`. Load order: tokens → base → chrome → components → pages. Lifestyle photos for the hero and category covers are in `media/images/home/` (crops from Ricky's catalogs).
