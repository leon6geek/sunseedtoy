import { company } from '../data/company';
import { categories } from '../data/categories';
import { productsByCategory, productUrl } from '../lib/products';
export const GET = () => {
  const body = `# ${company.name} full wholesale product list\n\nAll items are supplied B2B by ${company.legalName}. Contact ${company.email} for price, MOQ and lead time.\n\n` +
    categories.map((c) => `## ${c.name}\n${c.intro}\n\n` + productsByCategory(c.slug).map((p) =>
      `### ${p.name} (${p.kind === 'series' ? 'series' : 'item'} ${p.sku})\nURL: ${company.url}${productUrl(p)}\n${p.specs.map((s) => `- ${s}`).join('\n')}`).join('\n\n')).join('\n\n');
  return new Response(body, { headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
};
