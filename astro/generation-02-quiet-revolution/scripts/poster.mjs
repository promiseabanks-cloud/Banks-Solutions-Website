// Renders the static hero posters from the real WebGL scene (poster mode: frozen pose). Needs the site running: BASE=http://localhost:4321 npm run poster
import {chromium} from 'playwright';import sharp from 'sharp';import fs from 'node:fs';
const BASE=process.env.BASE||'http://localhost:4321';fs.mkdirSync('public/poster',{recursive:true});
const b=await chromium.launch({executablePath:process.env.CHROMIUM||undefined,args:['--use-gl=swiftshader','--enable-unsafe-swiftshader','--ignore-gpu-blocklist']});
for(const [w,h,name] of [[1920,1080,'sculpture-1920'],[1000,1250,'sculpture-1000']]){
  const p=await b.newPage({viewport:{width:w,height:h}});
  p.on('console',m=>m.type()==='error'&&console.log('console:',m.text()));p.on('pageerror',e=>console.log('pageerror',String(e)));
  await p.goto(BASE+'/?poster=1');await p.waitForFunction(()=>window.__ready===true,null,{timeout:90000});await p.waitForTimeout(1500);
  await p.addStyleTag({content:'.hero-grid,.site-head{visibility:hidden!important}.hero .poster{display:none}.hero canvas{opacity:1!important}html,body{background:transparent!important}'});
  await p.waitForTimeout(400);
  const png=await p.locator('[data-engine]').screenshot({omitBackground:true});
  await sharp(png).resize({width:w}).webp({quality:82}).toFile(`public/poster/${name}.webp`);console.log(name,fs.statSync(`public/poster/${name}.webp`).size);
  await p.close();
}
await b.close();
