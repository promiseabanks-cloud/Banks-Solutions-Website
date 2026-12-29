// Builds a static, relative-path review copy of all three generations into /tmp/pv (one folder, shared media).
// Only a chosen subset of pages is included; forms send nothing. Run after each generation is built.
import fs from 'node:fs';import path from 'node:path';
const OUT=process.argv[2]||'/tmp/pv';const gens={g1:'generation-01-future-of-business',g2:'generation-02-quiet-revolution',g3:'generation-03-beyond-the-screen'};
const site=JSON.parse(fs.readFileSync('shared-content/site.json','utf8'));
const pages=['/','/solutions/','/solutions/websites/','/solutions/automation-crm/','/work/',...site.cases.slice(0,4).map(c=>c.path),'/start/','/about/'];
fs.rmSync(OUT,{recursive:true,force:true});fs.mkdirSync(OUT+'/media',{recursive:true});
const media=new Set();
for(const [k,dir] of Object.entries(gens)){
  const src=`${dir}/dist/client`;const dst=`${OUT}/${k}`;const assets=new Set();
  const fix=(txt,d,isHtml)=>{
    const up='../'.repeat(d);const pre=up||'./';
    txt=txt.replace(/([\s"'(,;=])\/media\//g,(m,c)=>`${c}${'../'.repeat(d+1)}media/`);
    txt=txt.replace(/([\s"'(,;=])\/(_astro|poster|logo|fonts)\//g,(m,c,a)=>`${c}${pre}${a}/`);
    if(isHtml){
      txt=txt.replace(/href="\/"/g,`href="${pre}index.html"`);
      txt=txt.replace(/href="\/([^"#?]*\/)"/g,(m,p)=>`href="${pre}${p}index.html"`);
      txt=txt.replace(/href="\/favicon\.ico"/g,'href="data:,"');
    }
    return txt;
  };
  for(const p of pages){
    const f=`${src}${p}index.html`;if(!fs.existsSync(f)){console.log('missing',k,p);continue}
    const d=p==='/'?0:p.split('/').filter(Boolean).length;
    const out=`${dst}${p}index.html`;fs.mkdirSync(path.dirname(out),{recursive:true});
    let h=fix(fs.readFileSync(f,'utf8'),d,true);
    h=h.replace('<head>','<head><base target="_self">');
    fs.writeFileSync(out,h);
    for(const m of h.matchAll(/(?:\.\.\/)+media\/([\w.\-]+)/g))media.add(m[1]);
    for(const m of h.matchAll(/(?:\.\.\/|\.\/)(?:_astro|poster|logo)\/[\w.\-]+/g)){}
  }
  // copy gen assets referenced: whole _astro (js/css), poster, logo; fonts pruned
  const cp=(rel)=>{fs.mkdirSync(path.dirname(`${dst}/${rel}`),{recursive:true});fs.copyFileSync(`${src}/${rel}`,`${dst}/${rel}`)};
  for(const rel of ['poster','logo'])if(fs.existsSync(`${src}/${rel}`))for(const f of fs.readdirSync(`${src}/${rel}`))cp(`${rel}/${f}`);
  fs.mkdirSync(`${dst}/_astro`,{recursive:true});
  const used=new Set();
  for(const f of fs.readdirSync(`${src}/_astro`)){
    if(f.endsWith('.css')){let c=fs.readFileSync(`${src}/_astro/${f}`,'utf8');
      c=c.replace(/@font-face\s*\{[^}]*\}/g,b=>/(cyrillic|vietnamese|greek|math|symbols|hebrew)/.test(b)?'':b);
      for(const m of c.matchAll(/url\(([^)]+\.woff2?)\)/g))used.add(m[1].replace(/['"]/g,'').split('/').pop());
      c=c.replace(/url\((['"]?)\/_astro\//g,'url($1./').replace(/url\((['"]?)\/media\//g,'url($1../../media/').replace(/url\((['"]?)\/(poster|logo|fonts)\//g,'url($1../$2/');
      fs.writeFileSync(`${dst}/_astro/${f}`,c)}
    else if(f.endsWith('.js'))fs.writeFileSync(`${dst}/_astro/${f}`,fix(fs.readFileSync(`${src}/_astro/${f}`,'utf8'),0,false).replace(/fetch\(["'`]\/api\/brief\/?["'`]/g,'fetch("about:blank"'));
  }
  for(const f of used)if(fs.existsSync(`${src}/_astro/${f}`))fs.copyFileSync(`${src}/_astro/${f}`,`${dst}/_astro/${f}`);
}
for(const f of media)fs.copyFileSync(`shared-content/media/${f}`,`${OUT}/media/${f}`);
// list for publishing
const list=[];const walk=(d)=>{for(const e of fs.readdirSync(d,{withFileTypes:true})){const p=`${d}/${e.name}`;e.isDirectory()?walk(p):list.push(p)}};walk(OUT);
console.log('files',list.length,'bytes',list.reduce((a,f)=>a+fs.statSync(f).size,0));
fs.writeFileSync(OUT+'.list.json',JSON.stringify(list.map(p=>({as:p.slice(OUT.length+1),path:p}))));
