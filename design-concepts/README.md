# Sunseed homepage style concepts: design tokens

Four homepage directions for the GeneratePress child theme. Pick one; its tokens map to GP Customizer globals (Colors > Global colors, Typography) and child-theme CSS variables.
Canvas: https://claude.ai/artifact/JxXVmqZvq59GFurQwEJtk4 · Source: branch claude/project-thread-xx5q2l, folder design-concepts/

## A · Sunny Pop
Playful sticker look from the logo's sun yellow, lime and chocolate: thick outlines, hard shadows, tilted product cards.
- --c-primary #FFC93C (sun yellow, hero field) · --c-secondary #8DC63F (lime) · --c-accent #FF5A36 (coral CTA)
- --c-ink #3B2314 (chocolate text/borders) · --c-bg #FFFBF2 · --c-bg-alt #FFF1D6 · tints #FFE3EC #DFF4FF #FFF2CC #EAF6DA #F0E6FF
- Fonts: Fredoka 600/700 (headings) + Nunito 400/700/800 (body 17px)
- Radius: card 28px, button 999px (pill), badge 999px · Border 2.5px ink · Shadow 4–6px 4–6px 0 ink (hard)

## B · Factory Pro
Clean, data-dense supplier site: graphite and Sunseed orange, item search, spec tables, audit badges.
- --c-primary #E2580B (orange CTA) · --c-ink #16181D (graphite, dark bands) · --c-muted #5B6170
- --c-bg #FFFFFF · --c-bg-alt #F4F5F7 · --c-line #E4E6EB · --c-accent-soft #FFF3EB
- Fonts: Manrope 700/800 (headings) + Inter 400/500/600 (body 16px)
- Radius: card 8px, button 6px, badge 4px · Border 1px line · No shadows

## C · Boutique Pastel
Editorial gift-shop feel: blush ground, plum ink, serif headlines and arch-shaped photo frames.
- --c-primary #B0466B (rose CTA) · --c-ink #3A2A3A (plum, dark band) · --c-muted #6E5A6C
- --c-bg #FBF3EF (blush) · --c-bg-alt #F2D9E2 (pink) · tints #E7E0F5 #FBE9C9 #DCEBF3 #E3EFD9 · stat accent #F2B8CB
- Fonts: DM Serif Display 400 (headings) + DM Sans 400/500/700 (body 17px)
- Radius: arch frame 999px 999px 24px 24px, card 24px, button 999px · No borders, no shadows

## D · Trend Lab
Bold e-commerce energy for Amazon/TikTok sellers: electric blue and hot pink, heavy type, bento grid, marquee strip.
- --c-primary #2F35F5 (electric blue) · --c-accent #FF4F9A (hot pink CTA) · --c-ink #14122B (dark band)
- --c-bg #F3F1FF · tints #FFE15A #FFD6E8 #D9F3FF #E5E1FF · card on dark #22204A
- Fonts: Archivo 800/900 (headings, -0.02em) + Inter 400/500/600 (body 16px)
- Radius: card 20px, button 14px, big CTA block 28px, tag 8px · No borders, no shadows

All four use only real facts from the materials (104+ items, 35 series, 3 brands, certs, HKTDC 1A-E28, Emma Lam). Product photos are crops from Ricky's catalog images.

## E · Warm Tactile (Ricky's chosen direction, 2026-12-18)
From Ricky's own design file, rebuilt with real Sunseed photos and facts. Warm cream ground, editorial serif, honey amber CTAs, forest-green actions, white cards with warm hairlines; white-background product photos sit in sand frames with mix-blend-mode: multiply.
- --c-bg #FAF7F2 (cream) · --c-bg-alt #F3EDE3 (sand) · --c-card #FFFFFF · --c-frame #F6F1E9 · --c-line #E9E1D6
- --c-primary #E08E26 (honey amber CTA; text on it #241F1B) · --c-primary-text #A8620C (amber for small text, passes contrast)
- --c-secondary #2D5A43 (forest green: RFQ cart, filters, trust band) · tint #E6EFE9
- --c-ink #241F1B (espresso) · --c-muted #6B6259 (taupe) · footer #1F2A24
- Fonts: Fraunces 600 (headings, italic amber accent word in hero) + Plus Jakarta Sans 400–800 (body 16px)
- Radius: card 24px, image frame 18px, hero frame 32px, form fields 14px, buttons/chips 999px · Border 1px #E9E1D6 · Shadow only on floating badge: 0 18px 36px -12px rgba(36,31,27,.18)
- Facts taken from Ricky's file that are new to us: Chenghai, Shantou address (6F, Building 11, Jintai Road) and phone/WhatsApp +86 138 2586 6130. Left out: the two customer reviews, MOQ 300, 10+ years, 50+ countries, free warehousing, CPSIA/CE, Summer Toys category (not in our materials; confirm before using).

## G · Sunny Pop full homepage (A style + F content, B2B-restrained)
- Rule: playful on products, professional on the frame. Hero, category cards and product cards keep A's sticker look; trust strip, personas, process, FAQ and inquiry form use white/cream backgrounds, 1px warm line #E6DCCB, radius 20, no hard shadow. No scroll animation. Coral #FF5A36 is the only CTA colour; secondary buttons are white with 1.5px ink border.
- Colours: yellow #FFC93C · lime #8DC63F (check dots/ticks only) · coral CTA #FF5A36 (ink text) · ink #3B2314 · cream #FFFBF2 · apricot #FFF1D6 · body #6B5443 · eyebrow #C4421B · line #E6DCCB · on-dark text #FFE9C7
- Category frame tints: #FFE3EC / #DFF4FF / #FFF2CC / #EAF6DA / #F0E6FF
- Fonts: Fredoka 600/700 headings, Nunito 400–800 body
- Sticker shape (products only): radius 28, 2.5px ink border, 6px 6px 0 #3B2314. Inputs: 1.5px #CDBFA9, radius 12.
- Footer: apricot #FFF1D6 with ink headings, #6B5443 links, 1px #E6DCCB top line (Ricky disliked the dark brown footer).
- Content and fixes identical to F.
