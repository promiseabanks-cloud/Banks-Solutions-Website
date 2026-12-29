import {defineConfig} from 'astro/config';
import node from '@astrojs/node';
import sitemap from '@astrojs/sitemap';
// Static pages for all content; only /api/* runs on the Node server.
export default defineConfig({
  site:'https://bankssolution.ng',
  trailingSlash:'always',
  output:'static',
  adapter:node({mode:'standalone'}),
  integrations:[sitemap({filter:p=>!p.includes('/order-confirmed/')})],
  redirects:{'/pricing/':'/solutions/','/audit/':'/start/','/services/':'/solutions/'},
  build:{inlineStylesheets:'auto'},
  vite:{server:{fs:{allow:['..']}}}
});
