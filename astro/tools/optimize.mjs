import sharp from 'sharp';import fs from 'node:fs';import path from 'node:path';
const src='/tmp/orig',dst='../shared-content/media';fs.mkdirSync(dst,{recursive:true});
const urls=fs.readFileSync('/tmp/imgs.txt','utf8').split('\n').filter(Boolean);
const man={};
for(const u of urls){const k=u.replace('https://bankssolution.ng/wp-content/uploads/','').replace(/\//g,'__');const f=path.join(src,k);
 if(!fs.existsSync(f)||fs.statSync(f).size<100)continue;
 try{const out=k.replace(/\.[a-z]+$/,'')+'.webp';const info=await sharp(f).resize({width:1800,withoutEnlargement:true}).webp({quality:78}).toFile(path.join(dst,out));
 man[u]={file:out,w:info.width,h:info.height,bytes:info.size}}catch(e){console.log('skip',k,e.message)}}
fs.writeFileSync('../shared-content/media-manifest.json',JSON.stringify(man,null,1));
console.log(Object.keys(man).length,'optimised',(Object.values(man).reduce((a,b)=>a+b.bytes,0)/1e6).toFixed(1)+'MB');
