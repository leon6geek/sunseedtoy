import { defineConfig } from 'astro/config';

export default defineConfig({
  site: 'https://sunseedtoy.com',
  trailingSlash: 'always',
  build: { format: 'directory' },
});
