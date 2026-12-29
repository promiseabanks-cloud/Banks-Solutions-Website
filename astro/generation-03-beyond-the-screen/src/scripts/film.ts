// A scroll film made of pre-rendered frames on a canvas. Native scrolling; the poster below is the page without it.
export interface Film{el:HTMLElement;canvas:HTMLCanvasElement;src:(i:number)=>string;count:number;onframe?:(p:number)=>void;focus?:(p:number)=>number}
export function film({el,canvas,src,count,onframe,focus}:Film){
  const ctx=canvas.getContext('2d',{alpha:false});if(!ctx)return;
  const imgs:(HTMLImageElement|undefined)[]=new Array(count);let cur=0,last=-1,raf=0,on=false;
  const progress=()=>{const r=el.getBoundingClientRect();return Math.max(0,Math.min(1,-r.top/Math.max(1,r.height-innerHeight)))};
  const near=(i:number)=>{for(let d=0;d<count;d++){if(imgs[i-d])return i-d;if(imgs[i+d])return i+d}return -1};
  const draw=(force=false)=>{const f=near(Math.round(cur*(count-1)));if(f<0||(f===last&&!force))return;last=f;const m=imgs[f]!,W=canvas.width,H=canvas.height,s=Math.max(W/m.naturalWidth,H/m.naturalHeight),w=m.naturalWidth*s,h=m.naturalHeight*s;const fx=focus?Math.max(W-w,Math.min(0,W/2-w*focus(f/(count-1)))):(W-w)/2;ctx.drawImage(m,fx,(H-h)/2,w,h);if(cur>.003)canvas.style.opacity='1'};
  const size=()=>{const r=canvas.getBoundingClientRect(),d=Math.min(devicePixelRatio||1,1.25);canvas.width=Math.round(r.width*d);canvas.height=Math.round(r.height*d);draw(true)};
  const tick=()=>{raf=0;const t=progress();cur+=(t-cur)*.2;if(Math.abs(t-cur)<.0004)cur=t;draw(cur<.004);if(cur<=.003)canvas.style.opacity='0';onframe?.(cur);if(cur!==t)raf=requestAnimationFrame(tick)};
  const kick=()=>{raf||=requestAnimationFrame(tick)};
  const order=[...new Set([12,6,3,1].flatMap(s=>Array.from({length:Math.ceil(count/s)},(_,i)=>i*s)))];
  let k=0;const next=()=>{if(k>=order.length)return;const i=order[k++],m=new Image();m.decoding='async';m.onload=()=>{(m.decode?.()??Promise.resolve()).catch(()=>{}).then(()=>{imgs[i]=m;if(!raf)draw();next()})};m.onerror=next;m.src=src(i)};
  const start=()=>{if(on)return;on=true;size();for(let j=0;j<4;j++)next()};
  let w=innerWidth;addEventListener('resize',()=>{if(innerWidth!==w||matchMedia('(pointer:fine)').matches){w=innerWidth;size()}},{passive:true});addEventListener('scroll',kick,{passive:true});
  const idle=(window as any).requestIdleCallback||((f:()=>void)=>setTimeout(f,400));
  if(document.readyState==='complete')idle(start);else addEventListener('load',()=>idle(start),{once:true});
  cur=progress();kick();
}
