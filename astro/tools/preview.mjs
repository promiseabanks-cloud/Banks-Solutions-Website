// Static, relative-path review copy of all three generations (one folder, shared media). Forms send nothing.
// node tools/preview.mjs <out dir>   run after all three builds
import fs from 'node:fs';import path from 'node:path';
const OUT=process.argv[2];const gens={g1:'generation-01-future-of-business',g2:'generation-02-quiet-revolution',g3:'generation-03-beyond-the-screen'};
const data=JSON.parse(fs.readFileSync('shared-content/structured.json','utf8'));
const arts=Object.values(data).filter(p=>p.article).map(p=>p.path),terms=Object.values(data).filter(p=>p.term).map(p=>p.path);
const keep=new Set(Object.keys(data).filter(p=>!arts.slice(3).includes(p)&&!terms.slice(2).includes(p)&&p!=='/santa/'));
fs.rmSync(OUT,{recursive:true,force:true});fs.mkdirSync(OUT+'/media',{recursive:true});const media=new Set();const DIRS='film|layers|cases|wall|stills|portal|logo';
const w=(f,c)=>{fs.mkdirSync(path.dirname(f),{recursive:true});fs.writeFileSync(f,c)};
for(const [k,dir] of Object.entries(gens)){
  const src=`${dir}/dist/client`,dst=`${OUT}/${k}`;
  const fix=(t,d)=>{const pre='../'.repeat(d)||'./';
    return t.replace(/([\s"'`(,;=])\/media\/([\w.%-]+)/g,(m,c,f)=>{media.add(f);return`${c}${'../'.repeat(d+1)}media/${f}`}).replace(new RegExp(`([\\s"'\`(,;=])/(_astro|${DIRS})/`,'g'),(m,c,a)=>`${c}${pre}${a}/`)
      .replace(/href="\/([^"#?]*)([#?][^"]*)?"/g,(m,p,h='')=>{if(p.includes('.'))return p==='favicon.ico'?'href="data:,"':m;const q='/'+p;return keep.has(q)?`href="${pre}${p}index.html${h}"`:`href="${pre}not-in-review.html"`}).replace(/<link rel="canonical"[^>]*>/,'<meta name="robots" content="noindex">')};
  const inject='<script>(function(){var d=document.documentElement;if(!d.classList.contains("film"))return;var s=document.createElement("script");s.src="./film/"+(TEST?"m":"d")+".js";document.head.appendChild(s)})()</script>'.replace('TEST',k==='g1'?'!matchMedia("(min-width:901px)").matches':'innerHeight>innerWidth');
  for(const p of keep){const f=`${src}${p}index.html`;if(!fs.existsSync(f)){console.log('missing',k,p);continue}
    let h=fix(fs.readFileSync(f,'utf8'),p.split('/').filter(Boolean).length);if(p==='/')h=h.replace('</head>',inject+'</head>');w(`${dst}${p}index.html`,h)}
  w(`${dst}/not-in-review.html`,fix(fs.readFileSync(`${src}/glossary/index.html`,'utf8'),0).replace(/<main id="main">[\s\S]*<\/main>/,'<main id="main"><section class="lt day dy ch rm sc"><div class="w"><h1 style="font-size:clamp(2.4rem,5vw,5rem);max-width:12em;margin:12vh 0 .5em">This page is built, but left out of the review copy.</h1><p>The full build has all 118 pages. The review copy carries a sample of the guides and glossary terms so it stays light. <a href="index.html">Back to the home page</a></p></div></section></main>'));
  for(const a of DIRS.split('|'))if(fs.existsSync(`${src}/${a}`))for(const f of fs.readdirSync(`${src}/${a}`))if(/\.(webp|svg)$/.test(f)&&!(a==='film'&&/^\d\d\./.test(f))){fs.mkdirSync(`${dst}/${a}`,{recursive:true});fs.copyFileSync(`${src}/${a}/${f}`,`${dst}/${a}/${f}`)}
  // frames travel as two files here (desktop, phone) instead of about a hundred
  for(const [n,sub] of [['d',''],['m','m/']]){const F=!fs.existsSync(`${src}/film/${sub}`)?[]:fs.readdirSync(`${src}/film/${sub}`).filter(f=>/^\d\d\.webp$/.test(f)).sort();w(`${dst}/film/${n}.js`,'window.__F='+JSON.stringify(F.map(f=>'data:image/webp;base64,'+fs.readFileSync(`${src}/film/${sub}${f}`).toString('base64'))))}
  const used=new Set();
  for(const f of fs.readdirSync(`${src}/_astro`)){const t=()=>fs.readFileSync(`${src}/_astro/${f}`,'utf8');
    if(f.endsWith('.css')){let c=t().replace(/@font-face\s*\{[^}]*\}/g,b=>/(cyrillic|vietnamese|greek|math|symbols|hebrew|italic)/.test(b)?'':b);for(const m of c.matchAll(/url\(([^)]+\.woff2?)\)/g))used.add(m[1].replace(/['"]/g,'').split('/').pop());w(`${dst}/_astro/${f}`,c.replace(/url\((['"]?)\/_astro\//g,'url($1./'))}
    else if(f.endsWith('.js'))w(`${dst}/_astro/${f}`,t().replace(/`(?:\.)?\/film\/\$\{[^}]*\}\$\{String\((\w+)\)\.padStart\(2,[^)]*\)\}\.webp`/g,'(window.__F||[])[$1]||""'))}
  for(const f of used)if(fs.existsSync(`${src}/_astro/${f}`))fs.copyFileSync(`${src}/_astro/${f}`,`${dst}/_astro/${f}`);
  // inline module scripts carry the film path too; the brief form answers locally
  for(const p of ['/','/start/']){const f=`${dst}${p}index.html`;let h=fs.readFileSync(f,'utf8');h=h.replace(/`(?:\.)?\/film\/\$\{[^}]*\}\$\{String\((\w+)\)\.padStart\(2,[^)]*\)\}\.webp`/g,'(window.__F||[])[$1]||""');fs.writeFileSync(f,h)}
  for(const base of [`${dst}/_astro`,`${dst}/start`])for(const f of fs.readdirSync(base))if(/\.(js|html)$/.test(f)){const q=`${base}/${f}`;const t=fs.readFileSync(q,'utf8'),n=t.replace(/await fetch\(["'`]\/api\/brief\/["'`],\{[\s\S]*?\}\)\}\)/,'await Promise.resolve({ok:true,json:async()=>({reference:"REVIEW-COPY",mode:"test"})})');if(n!==t)fs.writeFileSync(q,n)}
}
for(const f of media)if(fs.existsSync(`shared-content/media/${f}`))fs.copyFileSync(`shared-content/media/${f}`,`${OUT}/media/${f}`);else console.log('no media',f);
fs.copyFileSync('tools/review-index.html',`${OUT}/index.html`);
// review copy only: a switcher on every page, so a reader can move between the three designs and back to the start
const NAMES={g1:'The Future of Business',g2:'The Quiet Revolution',g3:'Beyond the Screen'};
const CSS='<style>.rvw{position:fixed;right:0;top:50%;transform:translateY(-50%);z-index:2147483000;display:grid;background:#fff;box-shadow:0 0 0 1px #0e1a1b;font:600 15px/1 system-ui,sans-serif;letter-spacing:0}.rvw a{display:grid;place-items:center;width:46px;height:46px;color:#0e1a1b;text-decoration:none}.rvw a+a{border-top:1px solid #0e1a1b}.rvw a:hover{background:#e6eae8}.rvw a[aria-current]{background:#0e1a1b;color:#fff}.rvw a:focus-visible{outline:3px solid #0b3b40;outline-offset:-5px}@media(max-width:700px){.rvw{font-size:14px}.rvw a{width:36px;height:44px}}</style>';
const sw=(dir,k)=>{for(const e of fs.readdirSync(dir,{withFileTypes:true})){const f=`${dir}/${e.name}`;if(e.isDirectory()){sw(f,k);continue}if(!e.name.endsWith('.html'))continue;
  const rel=path.relative(`${OUT}/${k}`,f),up='../'.repeat(rel.split('/').length);
  const nav=`${CSS}<nav class="rvw" aria-label="Review: switch design"><a href="${up}index.html" title="All three designs" aria-label="All three designs">All</a>${Object.keys(gens).map(g=>`<a href="${up}${g}/${rel}" title="${NAMES[g]}" aria-label="Design ${g[1]}: ${NAMES[g]}"${g===k?' aria-current="true"':''}>${g[1]}</a>`).join('')}</nav>`;
  fs.writeFileSync(f,fs.readFileSync(f,'utf8').replace('</body>',()=>nav+'</body>'))}};
for(const k of Object.keys(gens))sw(`${OUT}/${k}`,k);
const list=[];const walk=d=>{for(const e of fs.readdirSync(d,{withFileTypes:true})){const p=`${d}/${e.name}`;e.isDirectory()?walk(p):list.push(p)}};walk(OUT);
console.log('files',list.length,'MB',(list.reduce((a,f)=>a+fs.statSync(f).size,0)/1e6).toFixed(1));fs.writeFileSync(OUT+'.list.json',JSON.stringify(list.map(p=>p.slice(OUT.length+1))));
