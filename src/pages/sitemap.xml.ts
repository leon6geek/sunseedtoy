import { allRoutes } from '../lib/routes';
import { company } from '../data/company';
export const GET = () => {
  const today = new Date().toISOString().slice(0, 10);
  const urls = allRoutes().map((r) => `<url><loc>${company.url}${r}</loc><lastmod>${today}</lastmod></url>`).join('');
  return new Response(`<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">${urls}</urlset>`, { headers: { 'Content-Type': 'application/xml' } });
};
