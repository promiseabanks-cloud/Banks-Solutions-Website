/**
 * "The Engine": a machined sculpture of six modules (one per service) on a glass core.
 * PBR materials lit by a procedural studio environment. Loaded only on the home page, after first paint.
 */
import * as THREE from 'three';
import {RoomEnvironment} from 'three/examples/jsm/environments/RoomEnvironment.js';

export type EngineState={progress:number}; // 0..1 across the hero scroll
export type EngineOptions={canvas:HTMLCanvasElement;lite:boolean;poster:boolean;onReady:()=>void;onLost:()=>void};

const lathe=(pts:[number,number][],seg:number)=>new THREE.LatheGeometry(pts.map(([x,y])=>new THREE.Vector2(x,y)),seg);
const ringProfile=(rIn:number,rOut:number,h:number,c=0.035):[number,number][]=>[[rIn,-h],[rOut-c,-h],[rOut,-h+c],[rOut,h-c],[rOut-c,h],[rIn,h],[rIn,-h]];

export function mountEngine(o:EngineOptions){
  const {canvas,lite,poster}=o;
  const renderer=new THREE.WebGLRenderer({canvas,antialias:!lite,alpha:false,powerPreference:'high-performance'});
  renderer.setPixelRatio(poster?1:Math.min(window.devicePixelRatio,lite?1.25:1.75));
  renderer.outputColorSpace=THREE.SRGBColorSpace;
  renderer.toneMapping=THREE.ACESFilmicToneMapping;renderer.toneMappingExposure=0.95;
  renderer.shadowMap.enabled=!lite;renderer.shadowMap.type=THREE.PCFShadowMap;
  const scene=new THREE.Scene();scene.background=new THREE.Color(0x0a0b0c);
  const pm=new THREE.PMREMGenerator(renderer);
  scene.environment=pm.fromScene(new RoomEnvironment(),0.04).texture;scene.environmentIntensity=1.15;scene.fog=new THREE.Fog(0x0a0b0c,13,26);
  const cam=new THREE.PerspectiveCamera(28,1,0.1,60);
  const key=new THREE.SpotLight(0xfff3e4,130,34,0.5,0.7,1.5);key.position.set(-4.5,7,5);key.castShadow=!lite;key.shadow.mapSize.set(1024,1024);key.shadow.bias=-0.0004;scene.add(key);
  const rim=new THREE.DirectionalLight(0x9fd6ca,1.1);const fill=new THREE.DirectionalLight(0xffffff,0.5);fill.position.set(-6,1,3);scene.add(fill);rim.position.set(5,2,-4);scene.add(rim);

  const graphite=new THREE.MeshStandardMaterial({color:0x4a4f56,metalness:1,roughness:0.36});
  const steel=new THREE.MeshStandardMaterial({color:0xa9aeb4,metalness:1,roughness:0.24});
  const dark=new THREE.MeshStandardMaterial({color:0x121315,metalness:0.9,roughness:0.5});
  const brass=new THREE.MeshStandardMaterial({color:0xb89458,metalness:1,roughness:0.3});
  const glass=lite
    ?new THREE.MeshPhysicalMaterial({color:0xcfe3e0,metalness:0,roughness:0.08,transparent:true,opacity:0.28,clearcoat:1})
    :new THREE.MeshPhysicalMaterial({color:0xffffff,metalness:0,roughness:0.04,transmission:1,thickness:0.9,ior:1.46,attenuationColor:new THREE.Color(0x9fd6ca),attenuationDistance:2.2,clearcoat:1,clearcoatRoughness:0.05});
  const signal=new THREE.MeshStandardMaterial({color:0xf5b72e,metalness:0.2,roughness:0.28});

  const engine=new THREE.Group();scene.add(engine);
  const N=6,pitch=0.66,seg=lite?64:128;
  const modules:THREE.Group[]=[];
  for(let i=0;i<N;i++){
    const g=new THREE.Group();const y=(i-(N-1)/2)*pitch;g.position.y=y;g.userData.base=y;
    const rOut=1.38-(i%3)*0.07,h=0.13;
    const body=new THREE.Mesh(lathe(ringProfile(0.62,rOut,h),seg),graphite);body.castShadow=body.receiveShadow=!lite;g.add(body);
    const inset=new THREE.Mesh(lathe(ringProfile(rOut-0.16,rOut-0.07,h*0.55,0.012),seg),steel);inset.position.y=h*0.5;g.add(inset);
    // per-module detail so each reads as a different machined part
    if(i===0){const disc=new THREE.Mesh(new THREE.CylinderGeometry(0.58,0.58,0.05,seg),dark);disc.position.y=h*0.9;g.add(disc)}
    if(i===1||i===5){const n=i===1?24:36;const im=new THREE.InstancedMesh(new THREE.BoxGeometry(0.05,h*1.5,i===1?0.14:0.26),i===1?steel:graphite,n);const m=new THREE.Matrix4(),q=new THREE.Quaternion(),e=new THREE.Euler();
      for(let k=0;k<n;k++){const a=k/n*Math.PI*2;e.set(0,-a,0);q.setFromEuler(e);m.compose(new THREE.Vector3(Math.cos(a)*(rOut+0.02),0,Math.sin(a)*(rOut+0.02)),q,new THREE.Vector3(1,1,1));im.setMatrixAt(k,m)}g.add(im)}
    if(i===2){const n=40;const im=new THREE.InstancedMesh(new THREE.BoxGeometry(0.09,h*1.7,0.07),steel,n);const m=new THREE.Matrix4(),q=new THREE.Quaternion(),e=new THREE.Euler();
      for(let k=0;k<n;k++){const a=k/n*Math.PI*2;e.set(0,-a,0);q.setFromEuler(e);m.compose(new THREE.Vector3(Math.cos(a)*(rOut+0.045),0,Math.sin(a)*(rOut+0.045)),q,new THREE.Vector3(1,1,1));im.setMatrixAt(k,m)}g.add(im)}
    if(i===3){const r2=new THREE.Mesh(lathe(ringProfile(rOut+0.06,rOut+0.2,h*0.5,0.02),seg),steel);g.add(r2)}
    if(i===4){const r2=new THREE.Mesh(lathe(ringProfile(0.62,0.8,h*1.25,0.02),seg),brass);g.add(r2)}
    g.userData.spin=(i%2?1:-1)*(0.02+i*0.006);
    engine.add(g);modules.push(g);
  }
  const core=new THREE.Mesh(new THREE.CylinderGeometry(0.46,0.46,N*pitch+0.5,seg,1),glass);engine.add(core);
  const rod=new THREE.Mesh(new THREE.CylinderGeometry(0.035,0.035,N*pitch+0.9,24),brass);engine.add(rod);
  const struts:THREE.Mesh[]=[];
  for(let k=0;k<4;k++){const a=k*Math.PI/2+Math.PI/4;const s=new THREE.Mesh(new THREE.CylinderGeometry(0.022,0.022,N*pitch+0.55,16),steel);s.position.set(Math.cos(a)*0.95,0,Math.sin(a)*0.95);engine.add(s);struts.push(s);
    for(const sy of [-1,1]){const cap=new THREE.Mesh(new THREE.SphereGeometry(0.05,24,16),steel);cap.position.set(s.position.x,sy*(N*pitch+0.55)/2,s.position.z);engine.add(cap)}}
  // the enquiry: one bright sphere that travels up through the modules as you scroll
  const dot=new THREE.Mesh(new THREE.SphereGeometry(0.075,32,24),signal);dot.castShadow=!lite;engine.add(dot);
  const floor=new THREE.Mesh(new THREE.CircleGeometry(40,96),new THREE.MeshStandardMaterial({color:0x060607,metalness:0.3,roughness:0.55}));
  floor.rotation.x=-Math.PI/2;floor.position.y=-(N*pitch)/2-0.55;floor.receiveShadow=!lite;scene.add(floor);
  engine.rotation.y=0.55;engine.rotation.z=-0.04;

  const state:EngineState={progress:0};const ptr={x:0,y:0,sx:0,sy:0};
  let w=1,h=1,running=false,raf=0,t0=performance.now(),visible=true,lost=false;
  const frame=(now:number)=>{
    if(!running)return;raf=requestAnimationFrame(frame);
    const t=poster?0:(now-t0)/1000,p=poster?0:state.progress;
    ptr.sx+=(ptr.x-ptr.sx)*0.05;ptr.sy+=(ptr.y-ptr.sy)*0.05;
    const ex=THREE.MathUtils.smoothstep(p,0.12,0.72);
    modules.forEach((m,i)=>{m.position.y=m.userData.base+(i-(N-1)/2)*ex*0.5;m.rotation.y=t*m.userData.spin+ex*(i%2?1:-1)*0.5});
    engine.rotation.y=0.55+t*0.03+p*1.1+ptr.sx*0.14;engine.rotation.x=ptr.sy*0.06;
    const span=(N*pitch)/2;const q=THREE.MathUtils.smoothstep(p,0.05,0.95);
    const dy=-span+q*span*2;dot.position.set(Math.cos(q*9)*0.62,dy*(1+ex*0.25),Math.sin(q*9)*0.62);
    const wide=w/h>1.15;const dist=wide?(11.6-p*1.3):(18.5-p*2);
    cam.position.set(wide?3.6:2.4,wide?1.3-p*0.3:2.2-p*0.4,dist);cam.lookAt(wide?-0.15-(0):0,0,0);
    renderer.render(scene,cam);
    if(poster&&!(window as any).__ready){(window as any).__ready=true}
  };
  const place=()=>{const r=canvas.parentElement!.getBoundingClientRect();w=Math.max(1,r.width);h=Math.max(1,r.height);renderer.setSize(w,h,false);cam.aspect=w/h;
    const wide=w/h>1.15;cam.setViewOffset(w,h,wide?-w*0.17:0,wide?-h*0.02:-h*0.2,w,h);cam.updateProjectionMatrix()};
  place();addEventListener('resize',place);
  const onMove=(e:PointerEvent)=>{ptr.x=e.clientX/innerWidth-0.5;ptr.y=e.clientY/innerHeight-0.5};
  if(!poster&&!lite)addEventListener('pointermove',onMove,{passive:true});
  const io=new IntersectionObserver(es=>{visible=es[0].isIntersecting;sync()});io.observe(canvas);
  const sync=()=>{const should=visible&&!document.hidden&&!lost;if(should&&!running){running=true;raf=requestAnimationFrame(frame)}else if(!should){running=false;cancelAnimationFrame(raf)}};
  document.addEventListener('visibilitychange',sync);
  canvas.addEventListener('webglcontextlost',e=>{e.preventDefault();lost=true;sync();o.onLost()});
  sync();
  requestAnimationFrame(()=>requestAnimationFrame(o.onReady));
  const dispose=()=>{running=false;cancelAnimationFrame(raf);io.disconnect();removeEventListener('resize',place);removeEventListener('pointermove',onMove);document.removeEventListener('visibilitychange',sync);
    scene.traverse(n=>{const m=n as THREE.Mesh;if(m.geometry)m.geometry.dispose()});[graphite,steel,dark,brass,glass,signal].forEach(m=>m.dispose());pm.dispose();renderer.dispose()};
  addEventListener('pagehide',dispose,{once:true});
  return {state,dispose};
}
