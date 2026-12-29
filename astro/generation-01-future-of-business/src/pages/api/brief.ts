import type {APIRoute} from 'astro';
import fs from 'node:fs';
import form from '../../../../shared-content/brief-form.json';
export const prerender=false;
const json=(o:unknown,s=200)=>new Response(JSON.stringify(o),{status:s,headers:{'content-type':'application/json'}});
const clean=(v:unknown,max=2000)=>String(v??'').replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F]/g,'').trim().slice(0,max);
const hits=new Map<string,number[]>();
export const POST:APIRoute=async({request,clientAddress})=>{
  // basic per-IP rate limit: 5 briefs per 10 minutes
  const ip=clientAddress||'x',now=Date.now();const h=(hits.get(ip)||[]).filter(t=>now-t<600000);if(h.length>=5)return json({error:'Too many submissions. Please wait a few minutes.'},429);hits.set(ip,[...h,now]);
  let b:Record<string,any>;
  const ct=request.headers.get('content-type')||'';
  try{b=ct.includes('json')?await request.json():Object.fromEntries(await request.formData())}catch{return json({error:'Invalid request.'},400)}
  if(clean(b.hp))return json({ok:true,reference:'BS-000000-0000',mode:'test'}); // honeypot: pretend success
  const needs=(Array.isArray(b.needs)?b.needs:[b.needs]).map(x=>clean(x,80)).filter(x=>form.needs.includes(x));
  const v={needs,business:clean(b.business,200),industry:clean(b.industry,80),website:clean(b.website,300),problem:clean(b.problem),success:clean(b.success),budget:clean(b.budget,80),timeline:clean(b.timeline,80),name:clean(b.name,120),email:clean(b.email,200),phone:clean(b.phone,40),consent:clean(b.consent,5)};
  const errs:string[]=[];
  if(!needs.length)errs.push('Choose what you need.');
  if(!v.business)errs.push('Add your business name.');
  if(!form.industries.includes(v.industry))errs.push('Choose an industry.');
  if(!v.problem)errs.push('Describe the problem.');
  if(!form.budgets.includes(v.budget))errs.push('Choose a budget.');
  if(!form.timelines.includes(v.timeline))errs.push('Choose a timeline.');
  if(!v.name)errs.push('Add your name.');
  if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v.email))errs.push('Add a valid email.');
  if(v.consent!=='yes'&&v.consent!=='on')errs.push('Please agree to the consent line.');
  if(errs.length)return json({error:errs.join(' ')},422);
  const d=new Date();const ref=`BS-${String(d.getUTCFullYear()).slice(2)}${String(d.getUTCMonth()+1).padStart(2,'0')}${String(d.getUTCDate()).padStart(2,'0')}-${Math.floor(1000+Math.random()*9000)}`;
  const sink=process.env.BRIEF_SINK||'test';
  if(sink==='file'){fs.mkdirSync('data',{recursive:true});fs.appendFileSync('data/briefs.jsonl',JSON.stringify({reference:ref,at:d.toISOString(),...v})+'\n')}
  else if(sink==='webhook'&&process.env.BRIEF_WEBHOOK_URL){
    const r=await fetch(process.env.BRIEF_WEBHOOK_URL,{method:'POST',headers:{'content-type':'application/json','x-banks-secret':process.env.BRIEF_WEBHOOK_SECRET||''},body:JSON.stringify({reference:ref,...v})});
    if(!r.ok)return json({error:'We could not save your brief. Please email contact@bankssolution.ng.'},502);
  }
  return json({ok:true,reference:ref,mode:sink});
};
