# Rules for anyone (human or AI) working on this repo

1. **Parent theme stays untouched.** Install GeneratePress from wordpress.org; all changes live in `sunseed-gp-child` or `sunseed-core`.
2. **One owner per job.** SEO meta, canonical, Open Graph and JSON-LD come only from `sunseed-core/seo.php`. Do not enable another SEO plugin's meta/schema output. One inquiry form, one handler (`sunseed-core/inquiry.php`).
3. **Data before design.** Products, categories, FAQs and company facts come from `data/` and `sunseed-core/` arrays; templates never hard-code business facts.
4. **No invented facts.** Phone, WhatsApp, address, founding year, MOQ, lead time and capacity are empty until Ricky confirms them; empty values are not rendered. No fake reviews, ratings, prices or Offer schema.
5. **IP safety.** Do not publish 91065 (princess-style dolls) or 8726 (footballer caricature). Never copy another company's palette, data, IDs or tokens.
6. **Secrets never in git or chat.** No passwords, Application Passwords, SSH keys, API tokens or GSC files. Production credentials stay with Ricky.
7. **Production needs Ricky's go-ahead** naming the action and the target. Staging first. No arbitrary-PHP or remote-execution endpoints.
8. **Design tokens** live only in `assets/css/tokens.css`; other CSS uses `var(--…)`. See `source/sunseed-gp-child/DESIGN_THEME.md`.
9. **Verify** with `scripts/local-wp.sh`: every URL in `docs/IA_LOCK.md` returns 200 (404 page 404), one `<h1>`, one canonical, JSON-LD parses, no PHP notices in `debug.log`, no console errors, no horizontal overflow at 390px.
10. Branch: `claude/project-thread-hjr3qx` (current default).
