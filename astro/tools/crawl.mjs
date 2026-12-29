// Crawls the live site (read-only GET requests) into shared-content JSON. Usage: node crawl.mjs
import * as cheerio from 'cheerio';
import fs from 'node:fs';
const ORIGIN='https://bankssolution.ng';
const out='../shared-content/pages';fs.mkdirSync(out,{recursive:true});
const get=async u=>{for(let i=0;i<3;i++){try{const r=await fetch(u,{headers:{'user-agent':'BanksAstroAudit/1.0'}});return {status:r.status,url:r.url,text:await r.text()}}catch(e){await new Promise(r=>setTimeout(r,800))}}return {status:0,text:''}};
const idx=(await get(ORIGIN+'/sitemap_index.xml')).text;
const maps=[...idx.matchAll(/<loc>([^<]+)</g)].map(m=>m[1]);
let urls=[];
for(const m of maps){const t=(await get(m)).text;urls.push(...[...t.matchAll(/<loc>([^<]+)</g)].map(x=>x[1]).filter(u=>u.startsWith(ORIGIN)&&!/\.(jpg|png|webp)$/.test(u)))}
urls=[...new Set(urls)];
console.log('urls',urls.length);
const inv=[];
for(const u of urls){
 const r=await get(u);const $=cheerio.load(r.text);
 const main=$('main').length?$('main'):$('body');
 main.find('script,style,noscript,svg').remove();
 const blocks=[];
 main.find('h1,h2,h3,h4,p,li,blockquote,figcaption,summary,th,td,label,button,a.btn,a[class*=btn]').each((_,el)=>{const t=$(el).text().replace(/\s+/g,' ').trim();if(t&&(!blocks.length||blocks[blocks.length-1].t!==t))blocks.push({tag:el.tagName,t,href:el.tagName==='a'?$(el).attr('href'):undefined})});
 const ld=[];$('script[type="application/ld+json"]').each((_,e)=>{try{ld.push(JSON.parse($(e).html()))}catch{}});
 const forms=[];$('form').each((_,f)=>forms.push({action:$(f).attr('action')||'',method:$(f).attr('method')||'get',fields:$(f).find('input,select,textarea').map((_,i)=>$(i).attr('name')||'').get().filter(Boolean)}));
 const imgs=main.find('img').map((_,i)=>$(i).attr('src')||$(i).attr('data-src')).get().filter(Boolean);
 const links=[...new Set(main.find('a[href]').map((_,a)=>$(a).attr('href')).get())];
 const path=new URL(u).pathname;
 const man=JSON.parse(fs.readFileSync('../shared-content/media-manifest.json','utf8'));
 const h=cheerio.load('<div id=r></div>');const root=main.clone();
 root.find('form,button,nav,aside,iframe,script,style,svg,noscript,.skip').remove();
 root.find('*').each((_,e)=>{const keep={};for(const a of ['href','src','alt','width','height','id','datetime']){if(e.attribs?.[a]!==undefined)keep[a]=e.attribs[a]}e.attribs=keep});
 root.find('a[href]').each((_,a)=>{const hr=$(a).attr('href');if(hr.startsWith(ORIGIN))$(a).attr('href',hr.slice(ORIGIN.length)||'/')});
 root.find('img').each((_,i)=>{const s0=$(i).attr('src')||'';const m=man[s0.replace(/\?.*$/,'')];if(m){$(i).attr('src','/media/'+m.file);$(i).attr('width',m.w);$(i).attr('height',m.h)}$(i).attr('loading','lazy')});
 const html=root.html().replace(/\s+/g,' ').trim();
 const rec={html,path,url:u,status:r.status,title:$('title').text().trim(),description:$('meta[name=description]').attr('content')||'',canonical:$('link[rel=canonical]').attr('href')||'',robots:$('meta[name=robots]').attr('content')||'',og:{title:$('meta[property="og:title"]').attr('content'),image:$('meta[property="og:image"]').attr('content')},schemaTypes:ld.flatMap(x=>(x['@graph']||[x]).map(y=>y['@type'])).flat(),blocks,forms,imgs,links};
 const f=(path==='/'?'home':path.replace(/^\/|\/$/g,'').replace(/\//g,'__'))+'.json';
 fs.writeFileSync(out+'/'+f,JSON.stringify(rec,null,1));
 inv.push({path,status:r.status,title:rec.title,h1:blocks.find(b=>b.tag==='h1')?.t||'',blocks:blocks.length,forms:forms.length,imgs:imgs.length,schema:rec.schemaTypes.join('|')});
 process.stdout.write('.');
}
fs.writeFileSync('../docs/inventory.json',JSON.stringify(inv,null,1));
console.log('\ndone',inv.length);
