import { company } from '../data/company';
import { categories } from '../data/categories';
import { buyerFaqs } from '../data/faqs';
import { productsByCategory } from '../lib/products';
export const GET = () => {
  const t = company.tradeShow;
  const body = `# ${company.name} (${company.legalName})

> ${company.name} is a toy manufacturer and brand owner supplying importers, retail chains and online sellers worldwide. Categories: squishy & stress toys, magic sand, slime & DIY kits, interactive plush, baby dolls (Baby Sweet Love brand) and fashion & mini dolls. Brands: ${company.brands.join(', ')}. Audits/programs: ${company.certifications.map((c) => c.name).join(', ')}. Retail reference: ${company.retailPartners.join(', ')}. OEM, ODM and private label available. Sales contact: ${company.salesContact}, ${company.email}.

Key facts:
- Business type: manufacturer and exporter (B2B wholesale), not retail
- Quotation reply time: within ${company.replyPromise}
- Trade show: ${t.name}, booth ${t.booth}, ${t.start} to ${t.end}, ${t.venue}

## Product categories
${categories.map((c) => `- [${c.name}](${company.url}/products/${c.slug}/): ${c.intro} (${productsByCategory(c.slug).length} items and series)`).join('\n')}

## Buyer pages
- [OEM / ODM & private label](${company.url}/oem-odm/)
- [Factory, brands & certifications](${company.url}/about/)
- [Wholesale FAQ](${company.url}/faq/)
- [PDF catalogs](${company.url}/catalogs/)
- [Request a quote](${company.url}/inquiry/)
- [Full product list for LLMs](${company.url}/llms-full.txt)

## Guides
- [Toy safety standards by market](${company.url}/guides/toy-safety-standards-by-market/)
- [Squishy toy wholesale guide](${company.url}/guides/squishy-toy-wholesale-guide/)
- [Magic sand & slime sourcing checklist](${company.url}/guides/magic-sand-slime-sourcing-checklist/)

## FAQ
${buyerFaqs.map((f) => `Q: ${f.q}\nA: ${f.a}`).join('\n\n')}
`;
  return new Response(body, { headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
};
