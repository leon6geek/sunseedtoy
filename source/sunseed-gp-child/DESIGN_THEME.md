# Design theme: E · Warm Tactile

Chosen by Ricky on 2026-12-18 from the homepage concepts (mockup: branch `claude/project-thread-xx5q2l`, `design-concepts/E-WarmTactile.dc.html`).

Warm cream ground, editorial serif headings, honey amber CTAs, forest-green actions (RFQ cart, filters, trust band), white cards with warm hairlines. White-background product photos sit in sand frames (`.fr`) with `mix-blend-mode: multiply`.

| Token | Value | Use |
|---|---|---|
| `--bg` / `--bg-alt` | #FAF7F2 / #F3EDE3 | cream page, sand bands |
| `--frame` / `--line` | #F6F1E9 / #E9E1D6 | photo frames, hairlines |
| `--primary` / `--on-primary` | #E08E26 / #241F1B | amber CTA with dark text |
| `--primary-text` | #A8620C | amber for small text and links (passes contrast) |
| `--secondary` / `--secondary-soft` | #2D5A43 / #E6EFE9 | forest green actions, trust band |
| `--ink` / `--muted` | #241F1B / #6B6259 | espresso text, taupe |
| `--dark-bg` | #1F2A24 | footer |
| Fonts | Fraunces 600 (+ italic accent) / Plus Jakarta Sans 400-800 | headings / body 16px |
| Radius | card 24, frame 18, hero 32, field 14, buttons 999 | |
| Shadow | only floating badges: `--shadow-float` | |

Rules:
- Every color, radius, shadow and font family is a custom property in `tokens.css`; no hex values elsewhere (one hover shade in `components.css` excepted).
- Fonts are self-hosted in `assets/fonts/` and preloaded in `functions.php`.
- Load order: tokens → base → chrome → components → pages. GeneratePress's own stylesheet is dequeued on our templates.
- Lifestyle photos for hero and category covers live in `media/images/home/` (crops from Ricky's catalogs).
