import { categories } from '../data/categories';
import { products, productUrl } from './products';
export const staticRoutes = ['/', '/products/', '/oem-odm/', '/about/', '/catalogs/', '/trade-shows/', '/faq/', '/guides/',
  '/guides/toy-safety-standards-by-market/', '/guides/squishy-toy-wholesale-guide/', '/guides/magic-sand-slime-sourcing-checklist/'];
export const allRoutes = () => [
  ...staticRoutes,
  ...categories.map((c) => `/products/${c.slug}/`),
  ...products.map(productUrl),
];
