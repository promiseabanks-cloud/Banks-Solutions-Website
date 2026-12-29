// Scroll film: pre-rendered frames drawn to a canvas. Native scrolling, no library.
// The poster image stays underneath, so the page is complete before (and without) any of this.
export interface Film{el:HTMLElement;canvas:HTMLCanvasElement;src:(i:number)=>string;count:number;fit:'cover'|'contain';onframe?:(p:number)=>void}
export function film({el,canvas,src,count,fit,onframe}:Film){
  const ctx=canvas.getContext('2d');if(!ctx)return;
  const imgs:(HTMLImageElement|undefined)[]=new Array(count);let cur=0,target=0,last=-1,raf=0,near=false;
  const progress=()=>{const r=el.getBoundingClientRect();return Math.max(0,Math.min(1,-r.top/Math.max(1,r.height-innerHeight)))};
  const best=(i:number)=>{for(let d=0;d<count;d++){if(imgs[i-d])return i-d;if(imgs[i+d])return i+d}return -1};
  const draw=(force=false)=>{const f=best(Math.round(cur*(count-1)));if(f<0||(f===last&&!force))return;last=f;const im=imgs[f]!,W=canvas.width,H=canvas.height;
    const s=(fit==='cover'?Math.max:Math.min)(W/im.naturalWidth,H/im.naturalHeight),w=im.naturalWidth*s,h=im.naturalHeight*s;ctx.clearRect(0,0,W,H);ctx.drawImage(im,(W-w)/2,(H-h)/2,w,h);canvas.style.opacity='1'};
  const size=()=>{const d=Math.min(devicePixelRatio||1,1.5),r=canvas.getBoundingClientRect();canvas.width=Math.round(r.width*d);canvas.height=Math.round(r.height*d);draw(true)};
  const tick=()=>{raf=0;target=progress();cur+=(target-cur)*.22;if(Math.abs(target-cur)<.0004)cur=target;draw();onframe?.(cur);if(cur!==target)raf=requestAnimationFrame(tick)};
  const kick=()=>{raf||=requestAnimationFrame(tick)};
  // coarse pass first, then fill in, so an early scroll already has something to show
  const order:number[]=[];for(const step of [12,6,3,1])for(let i=0;i<count;i+=step)if(!order.includes(i))order.push(i);
  let k=0;const next=()=>{if(k>=order.length)return;const i=order[k++],im=new Image();im.decoding='async';im.onload=()=>{im.decode?.().catch(()=>{}).then(()=>{imgs[i]=im;if(!raf)draw();next()})};im.onerror=next;im.src=src(i)};
  const start=()=>{if(near)return;near=true;size();for(let j=0;j<4;j++)next()};
  addEventListener('resize',size,{passive:true});addEventListener('scroll',kick,{passive:true});
  const idle=(window as any).requestIdleCallback||((f:()=>void)=>setTimeout(f,400));
  if(document.readyState==='complete')idle(start);else addEventListener('load',()=>idle(start),{once:true});
  cur=progress();kick();
}
