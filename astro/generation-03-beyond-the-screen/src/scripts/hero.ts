import {gsap} from 'gsap';
import {ScrollTrigger} from 'gsap/ScrollTrigger';
gsap.registerPlugin(ScrollTrigger);
const hero=document.querySelector<HTMLElement>('[data-hero]');
const canvas=document.querySelector<HTMLCanvasElement>('[data-engine]');
if(hero&&canvas){
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  const conn=(navigator as any).connection||{};
  const weak=conn.saveData||/2g/.test(conn.effectiveType||'')||((navigator as any).deviceMemory&&(navigator as any).deviceMemory<=2);
  const gl=(()=>{try{const c=document.createElement('canvas');return !!(c.getContext('webgl2')||c.getContext('webgl'))}catch{return false}})();
  const poster=new URLSearchParams(location.search).has('poster');
  const slabs=JSON.parse(canvas.dataset.slabs||'[]');
  if(gl&&(!weak||poster)&&slabs.length){
    const film=!reduce&&!poster;
    const go=async()=>{
      const {mountEngine}=await import('./engine-scene');
      const lite=!poster&&(innerWidth<760||(navigator.hardwareConcurrency||4)<=4);
      const eng=mountEngine({canvas,lite,poster,slabs,onReady:()=>hero.classList.add('is-live'),onLost:()=>hero.classList.remove('is-live')});
      if(film){
        hero.classList.add('is-film');
        const st=[...hero.querySelectorAll<HTMLElement>('[data-station]')];
        const lead=hero.querySelector<HTMLElement>('[data-lead]');
        st.forEach(s=>{s.hidden=false;s.style.opacity='0'});
        ScrollTrigger.create({trigger:hero,start:'top top',end:'bottom bottom',scrub:0.8,onUpdate:s=>{
          const p=s.progress;eng.state.progress=p;
          if(lead){const k=Math.max(0,Math.min(1,1-(p-0.05)/0.1));lead.style.opacity=String(k);lead.style.pointerEvents=k<0.1?'none':'auto'}
          st.forEach((el,i)=>{const a=0.2+i*0.27,b=a+0.22;const k=p<a||p>b?0:Math.min(1,(p-a)/0.05,(b-p)/0.05);el.style.opacity=String(k);el.style.transform=`translateY(${(1-k)*10}px)`});
        }});
      }
    };
    (window as any).requestIdleCallback?requestIdleCallback(go,{timeout:1200}):setTimeout(go,300);
  }
}
