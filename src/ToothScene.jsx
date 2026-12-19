import { useEffect, useRef } from 'react';
import * as THREE from 'three';

export default function ToothScene({zoom, setZoom}) {
  const mount = useRef(null), drag = useRef(false), last = useRef([0,0]), groupRef = useRef(null);
  useEffect(() => {
    if (!mount.current) return;
    const host=mount.current, scene=new THREE.Scene();
    const camera=new THREE.PerspectiveCamera(34, host.clientWidth/host.clientHeight, .1, 100); camera.position.set(0,0,6.7);
    const renderer=new THREE.WebGLRenderer({antialias:true, alpha:true}); renderer.setPixelRatio(Math.min(devicePixelRatio,2)); renderer.setSize(host.clientWidth,host.clientHeight); renderer.outputColorSpace=THREE.SRGBColorSpace; renderer.toneMapping=THREE.ACESFilmicToneMapping; renderer.toneMappingExposure=1.2; host.appendChild(renderer.domElement);
    scene.add(new THREE.AmbientLight(0xd8eaff,2.5)); const key=new THREE.DirectionalLight(0xffffff,4.2); key.position.set(-3,5,6); scene.add(key); const blue=new THREE.PointLight(0x42bfff,45,18); blue.position.set(3,0,2); scene.add(blue); const fill=new THREE.PointLight(0x9ab9ff,15,20); fill.position.set(-4,-2,1); scene.add(fill);
    const group=new THREE.Group(); groupRef.current=group; scene.add(group);
    const ivory=new THREE.MeshPhysicalMaterial({color:0xfff5e9, roughness:.19, metalness:.02, clearcoat:.8, clearcoatRoughness:.12});
    // A softly sculpted crown, formed as a rotational dental silhouette.
    const points=[[0,-1.22],[.23,-1.2],[.36,-1.06],[.39,-.78],[.48,-.54],[.65,-.37],[.75,-.13],[.75,.18],[.68,.46],[.54,.66],[.34,.78],[0,.82]].map(([x,y])=>new THREE.Vector2(x,y));
    const tooth=new THREE.Mesh(new THREE.LatheGeometry(points,64),ivory); tooth.position.y=.15; tooth.scale.set(1.18,1.12,1.18); group.add(tooth);
    // Small scalloped cusp forms give the crown a recognizable, soft silhouette.
    for(let i=0;i<3;i++){const cusp=new THREE.Mesh(new THREE.SphereGeometry(.27,28,22),ivory); cusp.scale.set(.72,.72,.8); cusp.position.set((i-1)*.34,.67,(i===1?.04:-.02)); group.add(cusp);}
    const metal=new THREE.MeshStandardMaterial({color:0x99c9e7,metalness:.88,roughness:.2}); const implant=new THREE.Mesh(new THREE.CylinderGeometry(.19,.24,.72,40),metal); implant.position.y=-1.08; group.add(implant);
    for(let i=0;i<5;i++){const ring=new THREE.Mesh(new THREE.TorusGeometry(.205-i*.009,.025,10,40),metal);ring.rotation.x=Math.PI/2;ring.position.y=-.82-i*.12;group.add(ring);}
    const base=new THREE.Mesh(new THREE.CylinderGeometry(.31,.34,.12,48),metal);base.position.y=-.68;group.add(base);
    const floor=new THREE.Mesh(new THREE.CircleGeometry(1.7,64),new THREE.MeshBasicMaterial({color:0x2c83c8,transparent:true,opacity:.09}));floor.rotation.x=-Math.PI/2;floor.position.y=-1.58;group.add(floor);
    let frame; const render=()=>{frame=requestAnimationFrame(render); if(!drag.current&&groupRef.current) groupRef.current.rotation.y+=.0035; renderer.render(scene,camera)}; render();
    const resize=()=>{if(!host.clientWidth)return;camera.aspect=host.clientWidth/host.clientHeight;camera.updateProjectionMatrix();renderer.setSize(host.clientWidth,host.clientHeight)}; window.addEventListener('resize',resize);
    const down=e=>{drag.current=true;last.current=[e.clientX,e.clientY];host.setPointerCapture?.(e.pointerId)};
    const move=e=>{if(!drag.current)return;const dx=e.clientX-last.current[0],dy=e.clientY-last.current[1];group.rotation.y+=dx*.009;group.rotation.x=Math.max(-.7,Math.min(.7,group.rotation.x+dy*.006));last.current=[e.clientX,e.clientY]};
    const up=()=>drag.current=false; const wheel=e=>{e.preventDefault();setZoom(v=>Math.max(0,Math.min(100,v+(e.deltaY<0?8:-8))))}; const reset=()=>group.rotation.set(0,0,0);
    host.addEventListener('pointerdown',down);host.addEventListener('pointermove',move);host.addEventListener('pointerup',up);host.addEventListener('pointerleave',up);host.addEventListener('wheel',wheel,{passive:false});host.addEventListener('reset-model',reset);
    return()=>{cancelAnimationFrame(frame);window.removeEventListener('resize',resize);host.removeEventListener('pointerdown',down);host.removeEventListener('pointermove',move);host.removeEventListener('pointerup',up);host.removeEventListener('pointerleave',up);host.removeEventListener('wheel',wheel);host.removeEventListener('reset-model',reset);renderer.dispose();host.removeChild(renderer.domElement)};
  },[setZoom]);
  useEffect(()=>{if(groupRef.current){const s=1+zoom/130;groupRef.current.scale.setScalar(s)}},[zoom]);
  return <div className="tooth-canvas" ref={mount} aria-label="Modelo 3D de uma coroa protética sobre implante, arraste para girar"/>;
}

