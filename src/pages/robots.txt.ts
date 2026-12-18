import { company } from '../data/company';
// AI crawlers are explicitly welcome: being cited by ChatGPT, Perplexity, Claude and Google AI is a goal (GEO).
export const GET = () => new Response(`User-agent: *
Allow: /
Disallow: /inquiry/
Disallow: /thank-you/

User-agent: GPTBot
Allow: /
User-agent: OAI-SearchBot
Allow: /
User-agent: ChatGPT-User
Allow: /
User-agent: ClaudeBot
Allow: /
User-agent: Claude-SearchBot
Allow: /
User-agent: PerplexityBot
Allow: /
User-agent: Google-Extended
Allow: /
User-agent: Bingbot
Allow: /

Sitemap: ${company.url}/sitemap.xml
`, { headers: { 'Content-Type': 'text/plain' } });
