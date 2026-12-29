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
  if(gl&&(!weak||poster)){
    const go=async()=>{
      const {mountEngine}=await import('./engine-scene');
      const lite=!poster&&(innerWidth<760||(navigator.hardwareConcurrency||4)<=4);
      const eng=mountEngine({canvas,lite,poster,onReady:()=>hero.classList.add('is-live'),onLost:()=>hero.classList.remove('is-live')});
      if(!reduce&&!poster)ScrollTrigger.create({trigger:hero,start:'top top',end:'bottom top',scrub:0.8,onUpdate:s=>{eng.state.progress=s.progress}});
    };
    (window as any).requestIdleCallback?requestIdleCallback(go,{timeout:1200}):setTimeout(go,300);
  }
}
