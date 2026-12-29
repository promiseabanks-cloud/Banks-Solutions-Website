/**
 * "The Quiet Revolution" sculpture: thirty porcelain discs, each with an offset aperture, on three brass rods.
 * Turning the discs slightly opens and closes a helical channel. Transparent canvas: the page itself is the room,
 * and only the shadows on an invisible floor and wall draw the architecture.
 */
import * as THREE from 'three';
import {RoomEnvironment} from 'three/examples/jsm/environments/RoomEnvironment.js';

export type EngineOptions={canvas:HTMLCanvasElement;lite:boolean;poster:boolean;onReady:()=>void;onLost:()=>void};
export type EngineState={progress:number};

export function mountEngine(o:EngineOptions){
  const {canvas,lite,poster}=o;
  const renderer=new THREE.WebGLRenderer({canvas,antialias:!lite,alpha:true,premultipliedAlpha:true,powerPreference:'high-performance'});
  renderer.setClearColor(0x000000,0);
  renderer.setPixelRatio(poster?1:Math.min(devicePixelRatio,lite?1.25:1.75));
  renderer.outputColorSpace=THREE.SRGBColorSpace;renderer.toneMapping=THREE.NeutralToneMapping;renderer.toneMappingExposure=0.92;
  renderer.shadowMap.enabled=true;renderer.shadowMap.type=THREE.PCFShadowMap;
  const scene=new THREE.Scene();
  const pm=new THREE.PMREMGenerator(renderer);scene.environment=pm.fromScene(new RoomEnvironment(),0.04).texture;scene.environmentIntensity=0.45;
  const cam=new THREE.PerspectiveCamera(24,1,0.1,60);
  const sun=new THREE.DirectionalLight(0xfff0dc,2.6);sun.position.set(-6.5,7,4);sun.castShadow=true;
  sun.shadow.mapSize.set(lite?1024:2048,lite?1024:2048);sun.shadow.camera.left=-7;sun.shadow.camera.right=7;sun.shadow.camera.top=7;sun.shadow.camera.bottom=-7;sun.shadow.camera.near=1;sun.shadow.camera.far=24;sun.shadow.radius=6;sun.shadow.bias=-0.0003;sun.shadow.normalBias=0.02;
  scene.add(sun);scene.add(new THREE.HemisphereLight(0xffffff,0xd9d2c4,0.55));

  const porcelain=new THREE.MeshPhysicalMaterial({color:0xe8e3d6,roughness:0.6,metalness:0,clearcoat:0.15,clearcoatRoughness:0.5,sheen:0.4,sheenRoughness:0.6,sheenColor:new THREE.Color(0xffffff)});
  const brass=new THREE.MeshStandardMaterial({color:0xb8975a,metalness:1,roughness:0.28});
  const N=lite?22:30,pitch=lite?0.17:0.125,seg=lite?64:112;
  const discs:THREE.Mesh[]=[];const sculpture=new THREE.Group();scene.add(sculpture);
  for(let i=0;i<N;i++){
    const R=1.12+0.1*Math.sin(i*0.36),s=new THREE.Shape();s.absarc(0,0,R,0,Math.PI*2,false);
    const hole=new THREE.Path();hole.absarc(0.4,0,0.5,0,Math.PI*2,true);s.holes.push(hole);
    const g=new THREE.ExtrudeGeometry(s,{depth:0.045,bevelEnabled:true,bevelThickness:0.012,bevelSize:0.012,bevelSegments:2,curveSegments:seg});
    g.rotateX(-Math.PI/2);g.translate(0,-0.03,0);
    const m=new THREE.Mesh(g,i%6===5?brass:porcelain);m.castShadow=true;m.receiveShadow=true;m.position.y=(i-(N-1)/2)*pitch;sculpture.add(m);discs.push(m);
  }
  const H=N*pitch+0.3;
  for(let k=0;k<3;k++){const a=k*Math.PI*2/3+0.4;const r=new THREE.Mesh(new THREE.CylinderGeometry(0.018,0.018,H,16),brass);r.position.set(Math.cos(a)*1.38,0,Math.sin(a)*1.38);r.castShadow=true;sculpture.add(r);
    for(const sy of [-1,1]){const c=new THREE.Mesh(new THREE.SphereGeometry(0.04,20,14),brass);c.position.set(r.position.x,sy*H/2,r.position.z);c.castShadow=true;sculpture.add(c)}}
  const baseY=-(N*pitch)/2-0.25;
  const shadowMat=new THREE.ShadowMaterial({opacity:0.22,color:0x2a2418});
  const floor=new THREE.Mesh(new THREE.PlaneGeometry(40,40),shadowMat);floor.rotation.x=-Math.PI/2;floor.position.y=baseY;floor.receiveShadow=true;scene.add(floor);
  const wall=new THREE.Mesh(new THREE.PlaneGeometry(40,24),shadowMat);wall.position.set(0,baseY+10,-3.4);wall.receiveShadow=true;scene.add(wall);

  const state:EngineState={progress:0};const ptr={x:0,y:0,sx:0,sy:0};
  let w=1,h=1,running=false,raf=0,visible=true,lost=false;const t0=performance.now();
  const frame=(now:number)=>{
    if(!running)return;raf=requestAnimationFrame(frame);
    const t=poster?0:(now-t0)/1000,p=poster?0:state.progress;
    ptr.sx+=(ptr.x-ptr.sx)*0.04;ptr.sy+=(ptr.y-ptr.sy)*0.04;
    // slow twist, plus the scroll opening and re-closing the channel: small changes, deliberate
    const twist=0.3+Math.sin(p*Math.PI)*0.3+Math.sin(t*0.12)*0.02;
    discs.forEach((d,i)=>{d.rotation.y=i*twist});
    sculpture.rotation.y=-0.35+p*0.9+ptr.sx*0.12;
    const wide=w/h>1.15;
    cam.position.set(wide?1.6:1.4,wide?3.1+ptr.sy*0.2:4.2,wide?11.2-p*0.8:17);
    cam.lookAt(0,wide?-0.1:0.4,0);
    renderer.render(scene,cam);
    if(poster&&!(window as any).__ready)(window as any).__ready=true;
  };
  const place=()=>{const r=canvas.parentElement!.getBoundingClientRect();w=Math.max(1,r.width);h=Math.max(1,r.height);renderer.setSize(w,h,false);cam.aspect=w/h;
    const wide=w/h>1.15;cam.setViewOffset(w,h,wide?-w*0.14:0,wide?0:-h*0.2,w,h);cam.updateProjectionMatrix()};
  place();addEventListener('resize',place);
  const onMove=(e:PointerEvent)=>{ptr.x=e.clientX/innerWidth-0.5;ptr.y=e.clientY/innerHeight-0.5};
  if(!poster&&!lite)addEventListener('pointermove',onMove,{passive:true});
  const io=new IntersectionObserver(es=>{visible=es[0].isIntersecting;sync()});io.observe(canvas);
  const sync=()=>{const should=visible&&!document.hidden&&!lost;if(should&&!running){running=true;raf=requestAnimationFrame(frame)}else if(!should){running=false;cancelAnimationFrame(raf)}};
  document.addEventListener('visibilitychange',sync);
  canvas.addEventListener('webglcontextlost',e=>{e.preventDefault();lost=true;sync();o.onLost()});
  sync();requestAnimationFrame(()=>requestAnimationFrame(o.onReady));
  const dispose=()=>{running=false;cancelAnimationFrame(raf);io.disconnect();removeEventListener('resize',place);removeEventListener('pointermove',onMove);document.removeEventListener('visibilitychange',sync);
    scene.traverse(n=>{const m=n as THREE.Mesh;if(m.geometry)m.geometry.dispose()});[porcelain,brass,shadowMat].forEach(m=>m.dispose());pm.dispose();renderer.dispose()};
  addEventListener('pagehide',dispose,{once:true});
  return {state,dispose};
}
