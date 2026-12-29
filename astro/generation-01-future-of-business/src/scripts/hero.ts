import {gsap} from 'gsap';
import {ScrollTrigger} from 'gsap/ScrollTrigger';
gsap.registerPlugin(ScrollTrigger);

const stage=document.querySelector<HTMLElement>('[data-hero]');
const canvas=document.querySelector<HTMLCanvasElement>('[data-engine]');
if(stage&&canvas){
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  const conn=(navigator as any).connection||{};
  const weak=conn.saveData||/2g/.test(conn.effectiveType||'')||((navigator as any).deviceMemory&&(navigator as any).deviceMemory<=2);
  const hasGL=(()=>{try{const c=document.createElement('canvas');return !!(c.getContext('webgl2')||c.getContext('webgl'))}catch{return false}})();
  const poster=new URLSearchParams(location.search).has('poster');
  if(hasGL&&(!weak||poster)){
    const go=async()=>{
      const {mountEngine}=await import('./engine-scene');
      const lite=!poster&&(innerWidth<760||(navigator.hardwareConcurrency||4)<=4);
      const eng=mountEngine({canvas,lite,poster,onReady:()=>stage.classList.add('is-live'),onLost:()=>stage.classList.remove('is-live')});
      if(!reduce&&!poster){
        stage.parentElement?.classList.add('is-film');
        ScrollTrigger.create({trigger:stage,start:'top top',end:'bottom bottom',scrub:0.6,onUpdate:s=>{eng.state.progress=s.progress}});
        // copy fades out as the sculpture separates; native scrolling throughout
        gsap.to('[data-hero-copy]',{opacity:0,y:-24,ease:'none',scrollTrigger:{trigger:stage,start:'12% top',end:'38% top',scrub:true}});
      }
    };
    // after first paint, when the browser is idle
    (window as any).requestIdleCallback?requestIdleCallback(go,{timeout:1200}):setTimeout(go,300);
  }
}
