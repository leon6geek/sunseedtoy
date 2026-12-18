# sunseedtoy.com

B2B wholesale website for Sunseed Toys, built with [Astro](https://astro.build) as a fully static site.

```bash
npm install
npm run dev      # http://localhost:4321
npm run build    # output in dist/
```

- Company facts: `src/data/company.ts` (feeds pages, JSON-LD and `llms.txt`)
- Categories & copy: `src/data/categories.ts`
- Products: `src/data/products.json` (photographed items) and `src/data/series.json` (catalog series)
- Buyer FAQ: `src/data/faqs.ts`
- Strategy, personas and launch checklist: `docs/strategy.md`

Deploy `dist/` to any static host (Cloudflare Pages, Netlify, Vercel, or an Nginx server).
Set `company.formEndpoint` to a form handler before launch; until then the inquiry form opens the visitor's email app.
