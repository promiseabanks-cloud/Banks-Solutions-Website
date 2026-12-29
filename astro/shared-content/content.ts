// Verified content only (no presentation). Every generation reads the same copy from here.
import site from './site.json';
import raw from './structured.json';
export type Img={src:string;alt:string;w:number;h:number;title?:string;caption?:string};
export type Link={label:string;href:string;item?:number};
export type Item={title:string;body?:string[];list?:string[];meta?:string;price?:string;href?:string;links?:Link[];images?:Img[];aside?:string[];group?:string;ex?:{t:string;d:string}[]};
export type Sec={kind:string;id?:string;h1?:string;h2?:string;pre?:string[];intro?:string[];after?:string[];links?:Link[];plain?:string[];items?:Item[];facts?:{k:string;v:string}[];quotes?:{quote:string;by:string;note:string}[];faq?:{q:string;a:string}[];images?:Img[];aside?:string[];chat?:{who:string;text:string}[];tables?:string[];examples?:{t:string;d:string}[]};
export type Article={h1:string;lede:string[];meta:string[];image:Img|null;toc:{id:string;label:string}[];faq:{q:string;a:string}[];html:string};
export type SPage={path:string;title:string;sections:Sec[];article?:Article;term?:{h1:string;kind:string;def:string;why:string;body:string[]}};
// Anchors that only existed in the old page layouts, and a link that is a 404 on the live site too (/terms/)
const slugs=['websites','web-apps','automation-crm','ai','care-plans','seo-aeo'];
const data=JSON.parse(JSON.stringify(raw).replace(/"(?:\/solutions\/)?#sl-([1-6])"/g,(_,n)=>`"/solutions/${slugs[+n-1]}/"`).replace(/#wk-reel/g,'#builds').replace(/<a href=\\"\/terms\/\\">(.*?)<\/a>/g,'$1')) as Record<string,SPage>;
const ind=data['/industries/'].sections[0];ind.h1='Technology built for finance, law firms, hotels, schools, clinics, foundations and fashion.';
// Mock-up text and a clock reading that the crawl picked up as copy: keep the real paragraphs only
const keep:Record<string,number[]>={'/free-guide/':[0,1],'/knowledge/':[0,1],'/managed-websites/':[0,1],'/start/':[0,1],'/offer/':[0,1,2,3],'/work/1904-solutions/':[1],'/order-confirmed/':[0,1]};
for(const p of Object.values(data)){const h=p.sections[0];if(h?.kind!=='hero')continue;h.intro=h.intro?.filter((_,i)=>(keep[p.path]||[0]).includes(i));if(!/^\/(work\/|free-guide|managed)/.test(p.path))delete h.plain;delete h.aside}
{const o=data['/offer/'].sections[0];o.intro![1]=o.intro![1].split('. ₦')[0]+'.';

const w=data['/industries/'].sections.find(s=>s.examples?.length===21)!;w.items!.slice(0,7).forEach((x,i)=>{x.ex=w.examples!.slice(i*3,i*3+3)});delete w.examples}
for(const p of Object.values(data))for(const s of p.sections){
  s.links=s.links?.map(l=>({...l,label:l.label.replace(/^Next project (.*?) (→.*)$/,(_,x)=>{const c=site.cases.find(c=>x.startsWith(c.name));return`Next project: ${c?c.name:x}`}).replace(/ ?↗.*$/,'').replace(/ ?\(opens in a new tab\)/,'')}));
  s.facts=s.facts?.map(f=>({...f,v:f.v.replace(/ ?\(opens in a new tab\)/g,'')}));
  if(s.kind==='prices'&&p.path.startsWith('/work/')){s.kind='items';s.items!.forEach(i=>{delete i.price})}
const num=(x:string)=>/^(\W*[₦\d].*|v\d.*|Free|Every|Live|A4)$/.test(x)&&x.length<9;
  // the live page prints some counters value-first: always store them as label + value
  s.facts=s.facts?.map(f=>num(f.k)?{k:f.v,v:f.k}:f);
  if(s.examples?.length&&s.examples.every(e=>num(e.t))){s.facts=[...(s.facts||[]),...s.examples.map(e=>({k:e.d,v:e.t}))];delete s.examples}
  // "3 / divisions: ..." pairs that the live page shows as counters
  if(s.kind==='aside'&&s.aside&&s.aside.length>3&&s.aside.length%2===0&&s.aside.every((x,i)=>i%2||/^[\d.,+%₦k~]+$/.test(x))){s.facts=[];for(let i=0;i<s.aside.length;i+=2)s.facts.push({v:s.aside[i],k:s.aside[i+1]});s.kind='facts';delete s.aside}
  if(s.kind==='aside'&&s.pre&&!s.aside){s.kind='statement';s.intro=s.pre;delete s.pre}
}
export {site};
export const all=Object.values(data);
export const page=(p:string)=>data[p];
const paths=['websites','web-apps','automation-crm','ai','care-plans','seo-aeo'];
export const services=site.services.map((s,i)=>({...s,slug:paths[i],href:`/solutions/${paths[i]}/`,layer:['web','apps','auto','ai','care','search'][i]}));
export const cases=site.cases;
export const caseOf=(href?:string)=>cases.find(c=>c.path===href);
export const home=(k:string)=>data['/'].sections.filter(s=>s.kind===k);
export const quotes=data['/'].sections.find(s=>s.quotes)!.quotes!;
const lib=data['/knowledge/'].sections.find(s=>s.id==='library')!.items!;
export const guides=lib.filter(i=>i.href&&data[i.href]?.article).map(i=>{const [topic,time]=(i.meta||'').split(' · ');return{title:i.title,href:i.href!,topic,time,desc:i.body?.[0]||'',image:i.images?.[0]}});
export const topics=[...new Set(guides.map(g=>g.topic))];
export const terms=all.filter(p=>p.term).map(p=>({href:p.path,name:p.term!.h1.replace(/\.$/,''),def:p.term!.def}));
export const media=(m:{file:string}|null|undefined)=>m?`/media/${m.file}`:'';
export const ext=(h:string)=>/^https?:/.test(h);
