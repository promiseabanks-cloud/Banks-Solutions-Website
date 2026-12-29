// "The Passage": layered architectural planes in a dark hall. Each plane carries a real client site.
// The camera dollies down the hall with scroll. Procedural Three.js, no external models.
import {WebGLRenderer,Scene,PerspectiveCamera,Color,Fog,PlaneGeometry,BoxGeometry,Mesh,MeshStandardMaterial,MeshBasicMaterial,TextureLoader,SRGBColorSpace,ACESFilmicToneMapping,PMREMGenerator,SpotLight,PCFShadowMap,Group,MathUtils,Texture} from 'three';
import {RoomEnvironment} from 'three/examples/jsm/environments/RoomEnvironment.js';
export interface Opts{canvas:HTMLCanvasElement;lite:boolean;poster:boolean;slabs:{src:string;w:number;h:number}[];onReady:()=>void;onLost:()=>void}
export function mountEngine(o:Opts){
  const state={progress:0};
  const r=new WebGLRenderer({canvas:o.canvas,antialias:!o.lite,alpha:false,powerPreference:'high-performance'});
  r.setPixelRatio(o.poster?1:Math.min(devicePixelRatio,o.lite?1.5:2));
  r.outputColorSpace=SRGBColorSpace;r.toneMapping=ACESFilmicToneMapping;r.toneMappingExposure=1;
  r.shadowMap.enabled=!o.lite;r.shadowMap.type=PCFShadowMap;
  const sc=new Scene();sc.background=new Color(0x07080a);sc.fog=new Fog(0x07080a,9,34);
  const pm=new PMREMGenerator(r);sc.environment=pm.fromScene(new RoomEnvironment(),0.04).texture;sc.environmentIntensity=0.35;
  const cam=new PerspectiveCamera(34,1,0.1,80);
  // floor: dark, slightly glossy so the planes are faintly reflected in its sheen
  const floor=new Mesh(new PlaneGeometry(60,90),new MeshStandardMaterial({color:0x030304,roughness:0.42,metalness:0.1}));
  floor.rotation.x=-Math.PI/2;floor.position.set(0,-1.6,-30);floor.receiveShadow=true;sc.add(floor);
  const key=new SpotLight(0xffffff,150,40,0.5,0.7,1.4);key.position.set(-5,8,6);key.castShadow=!o.lite;key.shadow.mapSize.set(1024,1024);key.shadow.bias=-0.0004;sc.add(key,key.target);
  const loader=new TextureLoader();const planes=new Group();sc.add(planes);
  const ink=new MeshStandardMaterial({color:0x14171a,roughness:0.5,metalness:0.2});
  const brass=new MeshStandardMaterial({color:0x9a8156,roughness:0.28,metalness:1});
  const N=o.slabs.length;const dz=7.2;let pending=N;const texs:Texture[]=[];
  o.slabs.forEach((s,i)=>{
    const w=4.4,h=w*s.h/s.w;const side=i%2===0?1:-1;
    const g=new Group();g.position.set(side>0?2.1:1.3,-1.6+h/2+0.5,-i*dz);g.rotation.y=side>0?-0.3:0.22;
    const body=new Mesh(new BoxGeometry(w+0.12,h+0.12,0.1),ink);body.castShadow=!o.lite;body.receiveShadow=true;g.add(body);
    const m=new MeshBasicMaterial({color:0x888888});
    const face=new Mesh(new PlaneGeometry(w,h),m);face.position.z=0.056;g.add(face);
    loader.load(s.src,t=>{t.colorSpace=SRGBColorSpace;t.anisotropy=4;m.map=t;m.color.set(0xffffff);m.needsUpdate=true;texs.push(t);if(--pending===0)ready()},undefined,()=>{if(--pending===0)ready()});
    // thin brass foot rail: the "architecture"
    const rail=new Mesh(new BoxGeometry(w*0.7,0.04,0.14),brass);rail.position.set(0,-h/2-0.12,0.05);g.add(rail);
    planes.add(g);
    // a tall dark rib on the opposite side, for depth
    const rib=new Mesh(new BoxGeometry(0.3,7,0.3),ink);rib.position.set(side>0?6.2:-7.5,1.9,-i*dz-2.6);rib.castShadow=!o.lite;planes.add(rib);
  });
  let isReady=false;function ready(){if(isReady)return;isReady=true;(window as any).__ready=o.poster?true:(window as any).__ready;o.onReady()}
  function size(){const w=o.canvas.clientWidth||innerWidth,h=o.canvas.clientHeight||innerHeight;r.setSize(w,h,false);cam.aspect=w/h;cam.updateProjectionMatrix()}
  size();addEventListener('resize',size);
  const total=(N-1)*dz;
  function pose(p:number,t:number){
    const wide=cam.aspect>1;const e=p<0.5?2*p*p:1-Math.pow(-2*p+2,2)/2;
    const z=7.5-e*(total+3);
    cam.position.set(wide?-1.2:0,wide?0.2:0.4,z);
    cam.lookAt(wide?-0.4:0.6,-0.2+Math.sin(t*0.2)*0.02,z-9);
    cam.rotation.z=0;
  }
  let vis=true,tabVis=true,raf=0,alive=true;
  const io=new IntersectionObserver(es=>{vis=es[0].isIntersecting;kick()});io.observe(o.canvas);
  const dv=()=>{tabVis=!document.hidden;kick()};document.addEventListener('visibilitychange',dv);
  let cur=0;const t0=performance.now();
  function frame(){raf=0;if(!alive||!vis||!tabVis)return;const t=(performance.now()-t0)/1000;
    cur+=(state.progress-cur)*0.08;pose(o.poster?0:cur,t);r.render(sc,cam);
    if(Math.abs(state.progress-cur)>0.0005)raf=requestAnimationFrame(frame)}
  function kick(){if(!raf&&alive)raf=requestAnimationFrame(frame)}
  const tick=setInterval(()=>kick(),o.poster?300:900);
  addEventListener('scroll',kick,{passive:true});
  o.canvas.addEventListener('webglcontextlost',e=>{e.preventDefault();alive=false;o.onLost()});
  const dispose=()=>{alive=false;clearInterval(tick);io.disconnect();texs.forEach(t=>t.dispose());r.dispose()};
  addEventListener('pagehide',dispose);
  kick();return {state,dispose};
}
