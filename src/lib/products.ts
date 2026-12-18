import items from '../data/products.json';
import series from '../data/series.json';
import { categoryBySlug } from '../data/categories';

export interface Img { src: string; thumb: string; alt: string }
export interface Product {
  sku: string;
  name: string;
  slug: string;
  category: string;
  kind: 'item' | 'series';
  specs: string[];
  images: Img[];
  description: string;
  highlights: string[];
  catalog?: { file: string; label: string; pages: number[] };
}

const slugify = (s: string) => s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');

const typeCopy: Record<string, { lead: string; highlights: string[] }> = {
  squishy: {
    lead: 'a squeeze and stress-relief toy',
    highlights: [
      'Sensory, satisfying play that performs well in short-form video and impulse retail',
      'Retail-ready packaging with item number and carton data for quick range planning',
      'Assorted colors or designs per display where noted',
    ],
  },
  slime: {
    lead: 'a slime and mud play product',
    highlights: [
      'Mix, stretch and squish play with bright, photogenic colors',
      'Counter display packaging for impulse and party channels',
      'Non-food warnings and age grading printed on pack',
    ],
  },
  diy: {
    lead: 'a creative DIY toy kit',
    highlights: [
      'Hands-on make-your-own play that encourages repeat refill purchases',
      'Contents clearly shown on pack for e-commerce listings',
      'Gift-ready box sized for shelf and parcel shipping',
    ],
  },
  plush: {
    lead: 'an interactive plush toy',
    highlights: [
      'Soft plush with clear play features: sound, touch, role-play or motion',
      'Window or display box designed for shelf impact and online photography',
      'Suitable for toddler, gift and seasonal programs',
    ],
  },
};

const seriesHighlights: Record<string, string[]> = {
  'baby-dolls': ['Baby Sweet Love brand packaging', 'Doll sizes from 9 to 12.5 inch', 'Full item list with numbers in the downloadable catalog'],
  'fashion-dolls': ['Multiple designs per series for exclusive assortments', 'Window-box packaging', 'Item numbers listed in the downloadable catalog'],
  'slime-sand-diy': ['Multiple set sizes in one series for a full price ladder', 'Item numbers and piece counts in the downloadable catalog', 'Themed packaging for shelf blocking'],
};

function splitSpecs(s: string) {
  return s.split(';').map((x) => x.trim()).filter(Boolean);
}

const all: Product[] = [];

for (const p of items as any[]) {
  const cat = categoryBySlug[p.category];
  const t = typeCopy[p.type];
  all.push({
    sku: p.sku,
    name: p.name,
    slug: p.slug,
    category: p.category,
    kind: 'item',
    specs: splitSpecs(p.specs),
    images: p.images.map((im: any, i: number) => ({
      src: im.src,
      thumb: im.thumb,
      alt: `${p.name} ${im.label !== p.sku ? im.label : ''} wholesale - Sunseed Toys item ${p.sku}${i ? ` view ${i + 1}` : ''}`.replace(/\s+/g, ' '),
    })),
    description: `${p.name} (item no. ${p.sku}) is ${t.lead} from Sunseed Toys, available factory-direct for wholesale, importers, retail chains and online sellers in the ${cat.name} range.`,
    highlights: t.highlights,
  });
}

for (const s of series as any[]) {
  const cat = categoryBySlug[s.category];
  const catalogFile = `/catalogs/sunseed-${s.catalog}-catalog.pdf`;
  const label = cat.catalogs.find((c) => c.file === catalogFile)?.label ?? 'Catalog';
  all.push({
    sku: s.sku,
    name: s.name,
    slug: `${s.sku.toLowerCase()}-${slugify(s.name)}`.slice(0, 80).replace(/-$/, ''),
    category: s.category,
    kind: 'series',
    specs: splitSpecs(s.specs),
    images: s.pages.map((pg: number) => ({
      src: `/images/catalog/${s.catalog}/p${pg}.webp`,
      thumb: `/images/catalog/${s.catalog}/p${pg}-sm.webp`,
      alt: `${s.name} - ${label} page ${pg}, Sunseed Toys`,
    })),
    description: `${s.name} is a product series in the Sunseed Toys ${cat.name} range, supplied factory-direct to importers, retail chains and online sellers. The images below are catalog pages showing every item number in the series.`,
    highlights: seriesHighlights[s.category] ?? [],
    catalog: { file: catalogFile, label, pages: s.pages },
  });
}

export const products = all;
export const productsByCategory = (slug: string) => all.filter((p) => p.category === slug);
export const productUrl = (p: Product) => `/products/${p.category}/${p.slug}/`;

// Hand-picked hero products for the home page (trend-led, photogenic).
export const featuredSkus = ['8732', '8790', '8668', 'T328', 'T512', 'T202', '8805', 'T566', 'BSL-STR', '91071', '3050', '8731'];
export const featured = featuredSkus.map((s) => all.find((p) => p.sku === s)!).filter(Boolean);
