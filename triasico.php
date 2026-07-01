<?php
require __DIR__ . '/config.php';

if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$displayName = $_SESSION['display_name'] ?? 'Visitante';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Museu das Eras 3D - Sala Triásico</title>
<link rel="stylesheet" href="styles/style.css">
<link rel="icon" type="image/png" sizes="32x32" href="img/Carga/DinoVerse.png">

<style>
#hud-mini{
  position:fixed;
  right:20px;
  bottom:20px;
  min-width:200px;
  max-width:260px;
  padding:10px 16px;
  border-radius:14px;
  background:linear-gradient(135deg,rgba(8,40,24,0.9),rgba(4,20,12,0.95));
  border:1px solid rgba(0,255,150,0.25);
  box-shadow:0 0 12px rgba(0,0,0,0.6);
  color:#e6fff7;
  font-family:Arial,sans-serif;
  z-index:1000;
  display:flex;
  flex-direction:column;
  gap:2px;
}
#hud-mini-title{
  font-size:12px;
  letter-spacing:2px;
  text-transform:uppercase;
  color:#7fffd4;
}
#hud-mini-room{
  font-size:14px;
  font-weight:bold;
  color:#c3ffe0;
}
#hud-mini-user{
  font-size:11px;
  opacity:0.85;
}
</style>
</head>
<body>

<div id="loading-screen">
  <img src="img/Carga/DinoVerse.png" alt="DINOVERSE">
  <h1>DINOVERSE</h1>
  <h3>Museu Virtual dos Dinossauros</h3>
  <div class="progress-wrapper">
    <div id="progress-bar"></div>
  </div>
  <span id="loading-percent">0%</span>
</div>

<div id="blocker">
  <h1 style="color:#ffd700;letter-spacing:4px">SALA TRIÁSICO</h1>
  <p>Clica para entrar</p>
  <small>W A S D · Rato · CLIC nas setas</small>
</div>

<div id="crosshair"></div>

<div id="hud-mini">
  <span id="hud-mini-title">DINOVERSE</span>
  <span id="hud-mini-room">Sala Triásico</span>
  <span id="hud-mini-user"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></span>
</div>

<div id="info-panel">
  <h3 id="dino-name"></h3>
  <p id="dino-desc"></p>
</div>

<div id="hud">
  <p><strong>Controlo</strong></p>
  <p>W A S D – mover · Rato – olhar</p>
  <p>M – silenciar / ativar música · R – voltar à entrada · ESC – fechar painel</p>
  <p>Aponta para um quadro ou seta para ver informação e clicar.</p>
  <div id="coords">X: 0 | Y: 0 | Z: 0</div>
</div>

<div id="tour-panel">
  <button id="btn-tour-triasico">Percurso Triásico</button>
</div>



<div id="hover-icon">i</div>

<div id="tablet-panel">
  <div class="tablet-header">
    <span>DINOVERSE DATABASE</span>
    <button id="close-tablet">✕</button>
  </div>
  <div class="tablet-body">
    <div class="tablet-image">
      <img id="tablet-image" src="img/dinossauros/trex.jpg" alt="">
    </div>
    <div class="tablet-info">
      <h2 id="tablet-title">Dinossauro</h2>
      <div class="info-row">
        <span>PERÍODO</span>
        <span id="tablet-periodo">Triásico</span>
      </div>
      <div class="info-row">
        <span>DIETA</span>
        <span id="tablet-dieta">—</span>
      </div>
      <div class="info-row">
        <span>TAMANHO</span>
        <span id="tablet-tamanho">—</span>
      </div>
      <div id="tablet-text">
        Informação detalhada sobre o dinossauro seleccionado.
      </div>
    </div>
  </div>
</div>

<div id="room-menu">
  <div class="room-menu-inner">
    <h2>Escolhe uma sala</h2>
    <p>Seleciona para onde queres ir:</p>
    <div class="room-menu-buttons">
      <button id="btn-sala-principal" data-label="Principal"></button>
      <button id="btn-sala-jurasico" data-label="Jurássico"></button>
      <button id="btn-sala-cretacico" data-label="Cretácico"></button>
    </div>
    <button id="btn-cancelar-menu">Cancelar</button>
  </div>
</div>

<script type="importmap">
{
  "imports":{
    "three":"https://unpkg.com/three@0.150.1/build/three.module.js",
    "three/addons/":"https://unpkg.com/three@0.150.1/examples/jsm/"
  }
}
</script>

<script type="module">
import * as THREE from 'three';
import { PointerLockControls } from 'three/addons/controls/PointerLockControls.js';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';

const ROOM_ID = "triasico";
const MUSEUM_KEY = "museoEstadisticas";

function loadStats(){
  const raw = localStorage.getItem(MUSEUM_KEY);
  if(!raw) return { sessions: {}, lastSessionId: 0 };
  try{
    return JSON.parse(raw);
  }catch(e){
    console.error("Erro ao ler estatísticas do museu", e);
    return { sessions: {}, lastSessionId: 0 };
  }
}
function saveStats(stats){
  localStorage.setItem(MUSEUM_KEY, JSON.stringify(stats));
}
function getOrCreateSession(){
  let stats = loadStats();
  let sessionId = sessionStorage.getItem("museumSessionId");
  if(!sessionId){
    sessionId = String((stats.lastSessionId || 0) + 1);
    stats.lastSessionId = Number(sessionId);
    saveStats(stats);
    sessionStorage.setItem("museumSessionId", sessionId);
  }
  if(!stats.sessions[sessionId]){
    stats.sessions[sessionId] = {
      startedAt: Date.now(),
      totalTime: 0,
      rooms: {}
    };
    saveStats(stats);
  }
  return sessionId;
}
function markRoomEnter(roomId){
  const sessionId = getOrCreateSession();
  sessionStorage.setItem("museumCurrentRoom", roomId);
  sessionStorage.setItem("museumRoomEnterTime", String(Date.now()));
}

function markRoomExit(){
  const sessionId = sessionStorage.getItem("museumSessionId");
  const roomId = sessionStorage.getItem("museumCurrentRoom");
  const enterRaw = sessionStorage.getItem("museumRoomEnterTime");
  if(!sessionId || !roomId || !enterRaw) return;
  const enterTime = Number(enterRaw);
  const delta = Date.now() - enterTime;
  if (delta <= 0) return;
  const stats = loadStats();
  const sess = stats.sessions[sessionId];
  if(sess){
    sess.totalTime += delta;
    if(!sess.rooms[roomId]) sess.rooms[roomId] = 0;
    sess.rooms[roomId] += delta;
    saveStats(stats);
  }
  try {
    const payload = JSON.stringify({ sessionId, sala: roomId, duracionMs: delta });
    if (navigator.sendBeacon) {
      const blob = new Blob([payload], { type: "application/json" });
      navigator.sendBeacon("log_stats.php", blob);
    } else {
      fetch("log_stats.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: payload,
        keepalive: true
      }).catch(e => console.error("Erro ao enviar estatística remota", e));
    }
  } catch (e) {
    console.error("Erro ao enviar estatística remota", e);
  }
  sessionStorage.removeItem("museumCurrentRoom");
  sessionStorage.removeItem("museumRoomEnterTime");
}
markRoomEnter(ROOM_ID);

const texturas = {};
const scene = new THREE.Scene();
scene.background = new THREE.Color(0x050505);
scene.fog = new THREE.Fog(0x050505,2,60);

const camera = new THREE.PerspectiveCamera(75,innerWidth/innerHeight,.1,500);
const cameraStartPosition = new THREE.Vector3(25,3,8);
camera.position.copy(cameraStartPosition);
camera.lookAt(new THREE.Vector3(20.3,4,8.5));

const renderer = new THREE.WebGLRenderer({antialias:true});
renderer.setSize(innerWidth,innerHeight);
renderer.setPixelRatio(Math.min(devicePixelRatio,2));
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;
renderer.outputColorSpace = THREE.SRGBColorSpace;
document.body.appendChild(renderer.domElement);
const LIGHTS = {
  hemi: { sky: 0xfff3dd, ground: 0x1b221f, intensity: 0.32 },
  ambient: { color: 0xffe4c4, intensity: 0.16 },
  dir: { color: 0xfff1d6, intensity: 0.26, position: [5,15,5], shadowMapSize:512, shadowArea:25, near:1, far:60 },
  spot: { color: 0xfff4d6, cuadroIntensity: 0.55, cuadroDistance: 11, cuadroAngle: Math.PI/4, cuadroPenumbra: 0.65, cuadroDecay: 1.5, reflectorIntensity: 0.42 }
};

const hemiLight = new THREE.HemisphereLight(LIGHTS.hemi.sky, LIGHTS.hemi.ground, LIGHTS.hemi.intensity);
scene.add(hemiLight);
const ambient = new THREE.AmbientLight(LIGHTS.ambient.color, LIGHTS.ambient.intensity);
scene.add(ambient);
const dirLight = new THREE.DirectionalLight(LIGHTS.dir.color, LIGHTS.dir.intensity);
dirLight.position.set(...LIGHTS.dir.position);
dirLight.castShadow = true;
dirLight.shadow.mapSize.set(LIGHTS.dir.shadowMapSize, LIGHTS.dir.shadowMapSize);
dirLight.shadow.camera.left = -LIGHTS.dir.shadowArea;
dirLight.shadow.camera.right = LIGHTS.dir.shadowArea;
dirLight.shadow.camera.top = LIGHTS.dir.shadowArea;
dirLight.shadow.camera.bottom = -LIGHTS.dir.shadowArea;
dirLight.shadow.camera.near = LIGHTS.dir.near;
dirLight.shadow.camera.far = LIGHTS.dir.far;
scene.add(dirLight);

const specimenLight = new THREE.PointLight(0xfff0d2, 0.85, 20, 2);
specimenLight.position.set(35, 6.2, 0);
scene.add(specimenLight);


const controls = new PointerLockControls(camera,document.body);
const blocker = document.getElementById("blocker");
if(blocker){
  blocker.onclick = () => controls.lock();
}
controls.addEventListener("lock",()=>{
  if(blocker) blocker.style.display = "none";
  if(!tabletOpen) document.body.style.cursor = 'none';
});
controls.addEventListener("unlock",()=>{
  if(blocker) blocker.style.display = "flex";
  if(!tabletOpen) document.body.style.cursor = 'auto';
});
document.addEventListener('pointerlockchange', () => {
  const locked = document.pointerLockElement === document.body;
  if (locked) {
    if(blocker) blocker.style.display = "none";
    if(!tabletOpen) document.body.style.cursor = 'none';
  } else {
    if(blocker) blocker.style.display = "flex";
    if(!tabletOpen) document.body.style.cursor = 'auto';
  }
});
document.addEventListener('pointerlockerror', () => {
  if(blocker) blocker.style.display = "flex";
  if(!tabletOpen) document.body.style.cursor = 'auto';
});

const manager = new THREE.LoadingManager();
const gltfLoader = new GLTFLoader(manager);
const textureLoader = new THREE.TextureLoader(manager);


const sueloGranito = textureLoader.load("texturas/Chão_T.jpg");
sueloGranito.wrapS = sueloGranito.wrapT = THREE.RepeatWrapping;
sueloGranito.repeat.set(4,4);
const wallTexture = textureLoader.load("img/Chão/Pared.jpg");
wallTexture.wrapS = wallTexture.wrapT = THREE.RepeatWrapping;
wallTexture.repeat.set(4,2);
wallTexture.colorSpace = THREE.SRGBColorSpace;

const walls = [];
const interactiveObjects = [];
const mixers = [];
const clock = new THREE.Clock();
const exhibicionesActuales = {};
const indicesActuales = {};
const dinosRotando = [];

let keys = {};
let velocity = new THREE.Vector3(0,0,0);
const acceleration = 150;
const damping = 8;
const worldUp = new THREE.Vector3(0,1,0);
const forwardVector = new THREE.Vector3();
const movementRight = new THREE.Vector3();
const desiredMovement = new THREE.Vector3();
const nextPosition = new THREE.Vector3();
const oldPosition = new THREE.Vector3();
const playerBox = new THREE.Box3();
const playerSize = new THREE.Vector3(0.8,1.8,0.8);
const raycastPointer = new THREE.Vector2();
const moveDir = new THREE.Vector3();
let hoveredArrow = null;

const raycaster = new THREE.Raycaster();

addEventListener("keydown",e=>{
  keys[e.code]=true;
  if(e.code === "KeyR"){
    camera.position.copy(cameraStartPosition);
    camera.lookAt(new THREE.Vector3(20.3,4,8.5));
  }
  if(e.code === "KeyM") toggleMusic();
  if(e.code === "Escape"){
    if(typeof closeTablet === 'function' && tabletPanel && tabletPanel.style.display === 'block'){
      closeTablet();
    }
  }
});
addEventListener("keyup",e=>keys[e.code]=false);

addEventListener('pointermove', (ev) => {
  raycastPointer.x = (ev.clientX / innerWidth) * 2 - 1;
  raycastPointer.y = - (ev.clientY / innerHeight) * 2 + 1;
  raycaster.setFromCamera(raycastPointer, camera);
  const hits = raycaster.intersectObjects(interactiveObjects, true);
  if (hits.length > 0 && hits[0].object.userData && hits[0].object.userData.esFlecha) {
    const arrow = hits[0].object;
    if (hoveredArrow !== arrow) {
      if (hoveredArrow) {
        hoveredArrow.scale.set(1,1,1);
        if (hoveredArrow.material && hoveredArrow.material.emissive) hoveredArrow.material.emissiveIntensity = 0.06;
      }
      hoveredArrow = arrow;
      hoveredArrow.scale.set(1.15,1.15,1.15);
      if (hoveredArrow.material && hoveredArrow.material.emissive) hoveredArrow.material.emissiveIntensity = 0.5;
      document.body.style.cursor = 'pointer';
    }
  } else {
    if (hoveredArrow) {
      hoveredArrow.scale.set(1,1,1);
      if (hoveredArrow.material && hoveredArrow.material.emissive) hoveredArrow.material.emissiveIntensity = 0.06;
      hoveredArrow = null;
    }
    if(!tabletOpen && !menuOpen) document.body.style.cursor = 'none';
  }
});

function crearPared(w,h,d,x,z){
  const wall = new THREE.Mesh(
    new THREE.BoxGeometry(w,h,d),
    new THREE.MeshStandardMaterial({
      map: wallTexture,
      roughness: 0.9
    })
  );
  wall.position.set(x,h/2,z);
  wall.receiveShadow = true;
  scene.add(wall);
  wall.userData.collider = new THREE.Box3().setFromObject(wall);
  walls.push(wall);
}

function crearTecho(ancho,largo,x,z,y){
  const techoMaterial = new THREE.MeshStandardMaterial({
    color: 0x2b2b2b,
    roughness: 0.88,
    metalness: 0.06
  });
  const techo = new THREE.Mesh(new THREE.BoxGeometry(ancho, 0.2, largo), techoMaterial);
  techo.position.set(x, y - 0.1, z);
  techo.castShadow = true;
  techo.receiveShadow = true;
  scene.add(techo);

  const corniceMaterial = new THREE.MeshStandardMaterial({
    color: 0x1f1f1f,
    roughness: 0.85,
    metalness: 0.08
  });
  const corniceThickness = 0.2;
  const corniceHeight = 0.22;
  const corniceInset = 0.05;
  const corniceA = new THREE.Mesh(new THREE.BoxGeometry(ancho + corniceThickness * 2, corniceHeight, corniceThickness), corniceMaterial);
  corniceA.position.set(x, y - corniceHeight / 2 - 0.1, z - largo / 2 - corniceInset);
  corniceA.castShadow = true;
  corniceA.receiveShadow = true;
  scene.add(corniceA);
  const corniceB = corniceA.clone();
  corniceB.position.set(x, y - corniceHeight / 2 - 0.1, z + largo / 2 + corniceInset);
  scene.add(corniceB);
  const corniceC = new THREE.Mesh(new THREE.BoxGeometry(corniceThickness, corniceHeight, largo + corniceThickness * 2), corniceMaterial);
  corniceC.position.set(x - ancho / 2 - corniceInset, y - corniceHeight / 2 - 0.1, z);
  corniceC.castShadow = true;
  corniceC.receiveShadow = true;
  scene.add(corniceC);
  const corniceD = corniceC.clone();
  corniceD.position.set(x + ancho / 2 + corniceInset, y - corniceHeight / 2 - 0.1, z);
  scene.add(corniceD);

  const beamMaterial = new THREE.MeshStandardMaterial({
    color: 0x252525,
    roughness: 0.7,
    metalness: 0.05
  });
  const beamThickness = 0.18;
  const beamHeight = 0.18;
  const beamCount = 4;
  const spacing = largo / (beamCount + 1);
  for(let i = 1; i <= beamCount; i++){
    const viga = new THREE.Mesh(
      new THREE.BoxGeometry(ancho - 0.6, beamHeight, beamThickness),
      beamMaterial
    );
    viga.position.set(x, y - beamHeight / 2 - 0.05, z - largo/2 + spacing * i);
    viga.castShadow = true;
    viga.receiveShadow = true;
    scene.add(viga);
  }

  const luzCentral = new THREE.PointLight(0xfff1d2, 0.45, 22, 2);
  luzCentral.position.set(x, y - 0.15, z);
  luzCentral.castShadow = true;
  luzCentral.shadow.mapSize.set(512, 512);
  luzCentral.shadow.camera.near = 0.5;
  luzCentral.shadow.camera.far = 40;
  scene.add(luzCentral);

  const placaLuz = new THREE.Mesh(
    new THREE.CylinderGeometry(0.22, 0.22, 0.06, 16),
    new THREE.MeshStandardMaterial({ color: 0x222222, roughness: 0.3, metalness: 0.2 })
  );
  placaLuz.position.set(x, y - 0.1, z);
  scene.add(placaLuz);
}

function crearHabitacion(
  ancho,
  largo,
  x,
  z,
  color,
  pN = false,
  pS = false,
  pE = false,
  pO = false,
  texturaSuelo = null
){
  const materialSuelo = texturaSuelo
    ? new THREE.MeshStandardMaterial({ map: texturaSuelo })
    : new THREE.MeshStandardMaterial({ color });

  const suelo = new THREE.Mesh(
    new THREE.PlaneGeometry(ancho, largo),
    materialSuelo
  );
  suelo.rotation.x = -Math.PI / 2;
  suelo.position.set(x, 0, z);
  suelo.receiveShadow = true;
  scene.add(suelo);

  const h = 10.5, g = 0.5, ap = 4;

  const pared = (zAxis, posC, posV, len, door) => {
    if (door) {
      let seg = (len - ap) / 2;
      if (zAxis) {
        crearPared(seg, h, g, posV - (len/2 - seg/2), posC);
        crearPared(seg, h, g, posV + (len/2 - seg/2), posC);
      } else {
        crearPared(g, h, seg, posC, posV - (len/2 - seg/2));
        crearPared(g, h, seg, posC, posV + (len/2 - seg/2));
      }
    } else {
      zAxis
        ? crearPared(len, h, g, posV, posC)
        : crearPared(g, h, len, posC, posV);
    }
  };

  pared(true,  z - largo/2, x, ancho, pN);
  pared(true,  z + largo/2, x, ancho, pS);
  pared(false, x + ancho/2, z, largo, pE);
  pared(false, x - ancho/2, z, largo, pO);
}

function crearCuadro(x,y,z,ancho,alto,ruta,name,desc,rotY=0){
  const group=new THREE.Group();
  const marco = new THREE.Mesh(
    new THREE.BoxGeometry(ancho+0.2,alto+0.2,0.1),
    new THREE.MeshBasicMaterial({color:0x111111})
  );

  const lienzo = new THREE.Mesh(
    new THREE.PlaneGeometry(ancho,alto),
    new THREE.MeshBasicMaterial({
      map: (!texturas[ruta] ? texturas[ruta]=textureLoader.load(ruta) : texturas[ruta])
    })
  );
  lienzo.position.z=0.06;
  lienzo.name=name;
  lienzo.userData = { desc, image:ruta, tipo:"cuadro" };
  interactiveObjects.push(lienzo);
  group.add(marco,lienzo);
  group.position.set(x,y,z);
  group.rotation.y=rotY;
  scene.add(group);
  crearLuzCuadro(x,y,z,rotY);
}

function crearLuzCuadro(x,y,z,rotY=0){
  const params = LIGHTS.spot;
  const luz = new THREE.SpotLight(params.color, params.cuadroIntensity, params.cuadroDistance, params.cuadroAngle, params.cuadroPenumbra, params.cuadroDecay);
  luz.castShadow = true;
  luz.shadow.mapSize.set(params.shadowMapSize || 1024, params.shadowMapSize || 1024);
  luz.shadow.radius = params.shadowRadius || 1.8;
  luz.shadow.camera.near = 0.3;
  luz.shadow.camera.far = 25;

  let offsetX = 0;
  let offsetZ = 0;
  let targetX = x;
  let targetZ = z;
  if (Math.abs(rotY) < 0.01) {
    offsetZ = 0.5;
    targetZ = z + 0.05;
  } else if (Math.abs(rotY - Math.PI) < 0.01 || Math.abs(rotY + Math.PI) < 0.01) {
    offsetZ = -0.5;
    targetZ = z - 0.05;
  } else if (Math.abs(rotY - Math.PI / 2) < 0.01) {
    offsetX = -0.5;
    targetX = x - 0.05;
    targetZ = z;
  } else if (Math.abs(rotY + Math.PI / 2) < 0.01) {
    offsetX = 0.5;
    targetX = x + 0.05;
    targetZ = z;
  }

  luz.position.set(x + offsetX, y + 2.8, z + offsetZ);
  luz.target.position.set(targetX, y, targetZ);
  scene.add(luz);
  scene.add(luz.target);

  const backPlate = new THREE.Mesh(
    new THREE.PlaneGeometry(0.24, 0.24),
    new THREE.MeshStandardMaterial({ color: 0x181818, metalness: 0.1, roughness: 0.5 })
  );
  backPlate.position.set(x + offsetX * 0.3, y + 2.9, z + offsetZ * 0.3);
  backPlate.lookAt(x, y + 2.9, z);
  scene.add(backPlate);
}

function crearReflector(x,y,z,objetivoX,objetivoY,objetivoZ){
  const params = LIGHTS.spot;
  const luz = new THREE.SpotLight(params.color, params.reflectorIntensity);
  luz.position.set(x,y,z);
  const base = new THREE.Mesh(
    new THREE.CylinderGeometry(0.3,0.35,0.4,16),
    new THREE.MeshStandardMaterial({color:0x222222, metalness:0.6, roughness:0.3})
  );
  base.position.set(x,y+0.2,z);
  base.receiveShadow = true;
  scene.add(base);
  luz.angle = Math.PI/6;
  luz.penumbra = 0.7;
  luz.decay = 2;
  luz.distance = 25;
  luz.castShadow = false;
  const target = new THREE.Object3D();
  target.position.set(objetivoX,objetivoY,objetivoZ);
  scene.add(target);
  luz.target = target;
  scene.add(luz);
}

function crearLineaTemporal(x,y,z,largo,alto,imagen,rotY=0){
  const textura = textureLoader.load(imagen);
  const geo = new THREE.PlaneGeometry(largo,alto);
  const linea = new THREE.Mesh(
    geo,
    new THREE.MeshBasicMaterial({ map:textura })
  );
  linea.position.set(x,y,z);
  linea.rotation.y = rotY;
  scene.add(linea);
}


function periodoSalaTablet(salaKey){
  return salaKey === 'triasico' ? 'Triásico' : salaKey === 'jurasico' ? 'Jurássico' : 'Cretácico';
}

function wrapCanvasLines(ctx, text, maxWidth, maxLines){
  const words = String(text || '').split(/\s+/).filter(Boolean);
  const lines = [];
  let line = '';
  words.forEach(word=>{
    const testLine = line ? line + ' ' + word : word;
    if(ctx.measureText(testLine).width > maxWidth && line){
      lines.push(line);
      line = word;
    }else{
      line = testLine;
    }
  });
  if(line) lines.push(line);
  if(lines.length > maxLines){
    lines.length = maxLines;
    lines[maxLines - 1] = lines[maxLines - 1].replace(/\s+$/, '') + '...';
  }
  return lines;
}

function drawTabletScreen(ctx, canvas, dino, salaKey){
  dino = dino || {};
  const nome = dino.name || 'Dinossauro';
  const periodo = dino.periodo || periodoSalaTablet(salaKey);
  const dieta = dino.dieta || 'Dados em estudo';
  const tamanho = dino.tamanho || dino.comprimento || 'Escala museológica';
  const descricao = dino.desc || 'Informação paleontológica disponível no painel da sala.';

  ctx.clearRect(0, 0, canvas.width, canvas.height);
  const bg = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
  bg.addColorStop(0, '#061615');
  bg.addColorStop(0.55, '#081012');
  bg.addColorStop(1, '#010304');
  ctx.fillStyle = bg;
  ctx.fillRect(0, 0, canvas.width, canvas.height);

  ctx.fillStyle = 'rgba(102,245,215,0.08)';
  ctx.fillRect(0, 0, canvas.width, 8);
  ctx.fillRect(0, canvas.height - 8, canvas.width, 8);

  ctx.textAlign = 'left';
  ctx.shadowColor = 'rgba(0,255,210,0.38)';
  ctx.shadowBlur = 18;
  ctx.fillStyle = '#f7fffb';
  ctx.font = '700 68px Segoe UI, Arial';
  wrapCanvasLines(ctx, nome, 840, 1).forEach((line, index)=>{
    ctx.fillText(line, 72, 96 + index * 72);
  });
  ctx.shadowBlur = 0;

  ctx.font = '700 22px Segoe UI, Arial';
  ctx.fillStyle = '#78f1da';
  ctx.fillText('DINOVERSE DATABASE', 72, 142);

  const chips = [
    ['PERÍODO', periodo],
    ['DIETA', dieta],
    ['TAMANHO', tamanho]
  ];
  let chipX = 72;
  chips.forEach(([label, value])=>{
    const text = label + '  ' + value;
    const width = Math.min(292, Math.max(210, ctx.measureText(text).width + 36));
    ctx.fillStyle = 'rgba(255,255,255,0.075)';
    ctx.strokeStyle = 'rgba(143,238,218,0.24)';
    ctx.lineWidth = 2;
    ctx.beginPath();
    ctx.roundRect(chipX, 178, width, 58, 12);
    ctx.fill();
    ctx.stroke();
    ctx.fillStyle = '#fff3c4';
    ctx.font = '700 20px Segoe UI, Arial';
    ctx.fillText(value, chipX + 18, 215);
    ctx.fillStyle = '#78f1da';
    ctx.font = '700 13px Segoe UI, Arial';
    ctx.fillText(label, chipX + 18, 195);
    chipX += width + 18;
  });

  ctx.fillStyle = '#dffbf7';
  ctx.font = '34px Segoe UI, Arial';
  wrapCanvasLines(ctx, descricao, 860, 4).forEach((line, index)=>{
    ctx.fillText(line, 72, 312 + index * 42);
  });

  ctx.fillStyle = 'rgba(255,215,0,0.92)';
  ctx.font = '700 24px Segoe UI, Arial';
  ctx.textAlign = 'center';
  ctx.fillText('◀  Anterior        Próximo  ▶', canvas.width / 2, canvas.height - 34);
}

function crearTabletBase(x, z, salaKey, arrayDinos){
  indicesActuales[salaKey] = 0;
  const group = new THREE.Group();

  const base = new THREE.Mesh(
    new THREE.CylinderGeometry(1.0, 1.2, 0.35, 32),
    new THREE.MeshStandardMaterial({
      color: 0x1a1a1a,
      metalness: 0.85,
      roughness: 0.15,
      side: THREE.DoubleSide
    })
  );
  base.position.y = 0.175;
  base.castShadow = true;
  base.receiveShadow = true;
  group.add(base);

  const ring = new THREE.Mesh(
    new THREE.TorusGeometry(1.15, 0.08, 16, 100),
    new THREE.MeshStandardMaterial({
      color: 0x2d2d2d,
      metalness: 0.9,
      roughness: 0.1
    })
  );
  ring.position.y = 0.05;
  ring.rotation.x = Math.PI / 2;
  ring.castShadow = true;
  group.add(ring);

  const brazo = new THREE.Mesh(
    new THREE.CylinderGeometry(0.14, 0.16, 1.35, 24),
    new THREE.MeshStandardMaterial({
      color: 0x242424,
      metalness: 0.78,
      roughness: 0.22,
    })
  );
  brazo.position.y = 0.925;
  brazo.castShadow = true;
  brazo.receiveShadow = true;
  group.add(brazo);

  const junta = new THREE.Mesh(
    new THREE.SphereGeometry(0.25, 32, 32),
    new THREE.MeshStandardMaterial({
      color: 0x1f1f1f,
      metalness: 0.95,
      roughness: 0.08
    })
  );
  junta.position.y = 1.6;
  junta.castShadow = true;
  junta.receiveShadow = true;
  group.add(junta);

  const canvas = document.createElement('canvas');
  canvas.width = 1024;
  canvas.height = 512;
  const ctx = canvas.getContext('2d');

  function actualizarPantalla(dino) {
    dino = dino || {};
    const nombre = typeof dino.name === 'string' ? dino.name : 'Desconocido';
    const descripcion = typeof dino.desc === 'string' ? dino.desc : 'Descricao nao disponivel.';
    const escala = typeof dino.escala === 'number' ? dino.escala : 1;

    ctx.fillStyle = '#000000';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    const grad = ctx.createLinearGradient(0, 0, 0, canvas.height);
    grad.addColorStop(0, '#001a0f');
    grad.addColorStop(1, '#000000');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.font = 'bold 96px Arial';
    ctx.fillStyle = '#00ffcc';
    ctx.textAlign = 'center';
    ctx.shadowColor = 'rgba(0, 255, 200, 0.6)';
    ctx.shadowBlur = 20;
    ctx.fillText(nombre, canvas.width / 2, 120);

    ctx.strokeStyle = 'rgba(0, 255, 200, 0.3)';
    ctx.lineWidth = 2;
    ctx.beginPath();
    ctx.moveTo(50, 160);
    ctx.lineTo(canvas.width - 50, 160);
    ctx.stroke();

    ctx.font = '48px Arial';
    ctx.fillStyle = '#ccffee';
    ctx.textAlign = 'center';
    ctx.shadowColor = 'rgba(0, 0, 0, 0.5)';
    ctx.shadowBlur = 8;

    const descLines = descripcion.match(/.{1,32}/g) || [descripcion];
    let yPos = 280;
    descLines.forEach(line => {
      ctx.fillText(line, canvas.width / 2, yPos);
      yPos += 70;
    });

    ctx.font = '32px Arial';
    ctx.fillStyle = '#00ffcc';
    ctx.textAlign = 'left';
    ctx.fillText('Escala: ' + escala.toFixed(2) + 'x', 80, canvas.height - 40);
  }

  actualizarPantalla = (dino) => drawTabletScreen(ctx, canvas, dino, salaKey);

  const screenTexture = new THREE.CanvasTexture(canvas);
  screenTexture.magFilter = THREE.LinearFilter;
  screenTexture.minFilter = THREE.LinearFilter;

  const screenGeo = new THREE.PlaneGeometry(2.0, 1.0);
  const screenMat = new THREE.MeshStandardMaterial({
    map: screenTexture,
    emissive: 0x001100,
    emissiveIntensity: 0.3,
    metalness: 0.2,
    roughness: 0.5
  });
  const screen = new THREE.Mesh(screenGeo, screenMat);
  screen.position.set(0, 1.8, 0.3);
  screen.rotation.x = -Math.PI / 7.5;
  screen.castShadow = true;
  screen.userData = { screenCanvas: canvas, screenTexture, screenMat, actualizarPantalla };
  group.add(screen);

  function placeOnScreenSurface(obj, localX, localY, localZ){
    const offset = new THREE.Vector3(localX, localY, localZ).applyEuler(screen.rotation);
    obj.position.copy(screen.position).add(offset);
    obj.rotation.copy(screen.rotation);
  }

  const backPanel = new THREE.Mesh(
    new THREE.BoxGeometry(2.0, 1.0, 0.06),
    new THREE.MeshStandardMaterial({
      color: 0x0a0a0a,
      roughness: 0.9,
      metalness: 0.1
    })
  );
  placeOnScreenSurface(backPanel, 0, 0, -0.04);
  backPanel.castShadow = true;
  backPanel.receiveShadow = true;
  group.add(backPanel);

  actualizarPantalla(arrayDinos[0]);
  screenTexture.needsUpdate = true;

  const frameMaterial = new THREE.MeshStandardMaterial({
    color: 0x222222,
    metalness: 0.92,
    roughness: 0.08
  });

  function addFrameBar(width, height, localX, localY){
    const bar = new THREE.Mesh(new THREE.BoxGeometry(width, height, 0.05), frameMaterial);
    placeOnScreenSurface(bar, localX, localY, 0.04);
    bar.castShadow = true;
    group.add(bar);
  }
  addFrameBar(2.16, 0.08, 0, 0.54);
  addFrameBar(2.16, 0.08, 0, -0.54);
  addFrameBar(0.08, 1.08, -1.04, 0);
  addFrameBar(0.08, 1.08, 1.04, 0);

  const barGeo = new THREE.BoxGeometry(1.8, 0.1, 0.15);
  const barMat = new THREE.MeshStandardMaterial({
    color: 0x00ffdd,
    emissive: 0x00ffcc,
    emissiveIntensity: 2.0,
    metalness: 0.7,
    roughness: 0.2
  });
  const bar = new THREE.Mesh(barGeo, barMat);
  placeOnScreenSurface(bar, 0, -0.45, 0.05);
  bar.castShadow = true;
  group.add(bar);

  function crearBotonNavegacion(posX, direccion, label) {
    const btnGroup = new THREE.Group();

    const btnGeo = new THREE.CylinderGeometry(0.22, 0.28, 0.12, 32);
    const btnMat = new THREE.MeshStandardMaterial({
      color: 0x0d3a2e,
      metalness: 0.8,
      roughness: 0.15,
      emissive: 0x00cc99,
      emissiveIntensity: 0.5
    });
    const btn = new THREE.Mesh(btnGeo, btnMat);
    btn.castShadow = true;
    btn.receiveShadow = true;
    btnGroup.add(btn);

    const iconGeo = new THREE.ConeGeometry(0.12, 0.08, 16);
    const iconMat = new THREE.MeshStandardMaterial({
      color: 0x00ffdd,
      emissive: 0x00ffcc,
      emissiveIntensity: 1.5,
      metalness: 0.6
    });
    const icon = new THREE.Mesh(iconGeo, iconMat);
    icon.position.z = 0.08;
    if (direccion < 0) icon.rotation.y = Math.PI;
    btnGroup.add(icon);

    placeOnScreenSurface(btnGroup, posX, -0.05, 0.08);

    btnGroup.userData = {
      esFlecha: true,
      direccion: direccion,
      salaKey,
      arrayDinos,
      posX: x,
      posZ: z,
      screenCanvas: canvas,
      screenTexture,
      screenMat,
      actualizarPantalla
    };
    btn.userData = btnGroup.userData;
    icon.userData = btnGroup.userData;

    return btnGroup;
  }

  const btnIzq = crearBotonNavegacion(-1.15, -1, '<');
  const btnDer = crearBotonNavegacion(1.15, 1, '>');

  interactiveObjects.push(btnIzq, btnDer);
  group.add(btnIzq, btnDer);

  const soporte = new THREE.Mesh(
    new THREE.CylinderGeometry(1.25, 1.35, 0.15, 32),
    new THREE.MeshStandardMaterial({
      color: 0x0f0f0f,
      metalness: 0.75,
      roughness: 0.25
    })
  );
  soporte.position.y = -0.075;
  soporte.castShadow = true;
  soporte.receiveShadow = true;
  group.add(soporte);

  group.position.set(x, 0, z + 7);
  scene.add(group);
}
function crearTablet(x, z, salaKey, arrayDinos){
  crearTabletBase(x, z, salaKey, arrayDinos);
}

function disposeObject3D(root){
  root.traverse(obj=>{
    if(obj.geometry) obj.geometry.dispose();
    if(obj.material){
      if(Array.isArray(obj.material)){
        obj.material.forEach(m=>m.dispose());
      }else{
        obj.material.dispose();
      }
    }
  });
}

const dinosTriasico=[
  {
    name:"Postosuchus",
    model:"models/Postosuchus.glb",
    dieta:"Carnívoro",
    tamanho:"4 a 5 m",
    desc:"Predador ágil do Triásico.",
    escala:1,
    posY:-0.1
  },
  {
    name:"Nothosaurus",
    model:"models/Nothosaurus.glb",
    dieta:"Piscívoro",
    tamanho:"3 a 4 m",
    desc:"Réptil marinho do Triásico, com membros adaptados para nadar.",
    escala:3,
    posY:-0.5
  },
  {
    name:"Herrerasaurus",
    model:"models/herrerasaurus.glb",
    dieta:"Carnívoro",
    tamanho:"3 a 6 m",
    desc:"Um dos primeiros dinossauros carnívoros conhecidos.",
    escala:0.08,
    posY:0.2,
    rotX:-Math.PI/30
  }
];

function crearArcoClasico(x, z, rotY, corAcento, label) {
  const grupo = new THREE.Group();
  const alturaArco = 5.2;
  const larguraArco = 3.8;
  const profundidade = 0.3;

  const pedraMat = new THREE.MeshStandardMaterial({
    color: 0xe8e0d0,
    roughness: 0.4,
    metalness: 0.05
  });

  const marmoreMat = new THREE.MeshStandardMaterial({
    color: 0xf0ece0,
    roughness: 0.2,
    metalness: 0.15
  });

  const ouroMat = new THREE.MeshStandardMaterial({
    color: 0xd4af37,
    metalness: 1.0,
    roughness: 0.2,
    emissive: 0x664400,
    emissiveIntensity: 0.15
  });

  const colunaEsq = new THREE.Group();

  const baseCol = new THREE.Mesh(new THREE.CylinderGeometry(0.35, 0.45, 0.25, 16), pedraMat);
  baseCol.position.y = 0.125;
  colunaEsq.add(baseCol);

  
  const fuste = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.32, alturaArco - 0.8, 18), marmoreMat);
  fuste.position.y = (alturaArco - 0.8) / 2 + 0.25;
  colunaEsq.add(fuste);

  
  const capitel = new THREE.Mesh(new THREE.CylinderGeometry(0.45, 0.28, 0.2, 16), ouroMat);
  capitel.position.y = alturaArco - 0.25;
  colunaEsq.add(capitel);

  
  const voluta = new THREE.Mesh(
    new THREE.TorusGeometry(0.12, 0.04, 8, 12, Math.PI),
    ouroMat
  );
  voluta.position.set(0.35, alturaArco - 0.15, 0);
  voluta.rotation.x = Math.PI / 2;
  voluta.rotation.z = Math.PI / 2;
  colunaEsq.add(voluta);
  const voluta2 = voluta.clone();
  voluta2.position.x = -0.35;
  colunaEsq.add(voluta2);

  colunaEsq.position.x = -larguraArco / 2 - 0.15;
  grupo.add(colunaEsq);

  
  const colunaDir = colunaEsq.clone();
  colunaDir.position.x = larguraArco / 2 + 0.15;
  grupo.add(colunaDir);

  
  const arcoShape = new THREE.Shape();
  const arcR = larguraArco / 2 + 0.3;
  const arcH = alturaArco;
  arcoShape.moveTo(-arcR, arcH - 0.6);
  arcoShape.quadraticCurveTo(-arcR, arcH + 0.8, 0, arcH + 1.0);
  arcoShape.quadraticCurveTo(arcR, arcH + 0.8, arcR, arcH - 0.6);
  arcoShape.lineTo(arcR - 0.25, arcH - 0.6);
  arcoShape.quadraticCurveTo(arcR - 0.25, arcH + 0.5, 0, arcH + 0.7);
  arcoShape.quadraticCurveTo(-arcR + 0.25, arcH + 0.5, -arcR + 0.25, arcH - 0.6);
  arcoShape.closePath();

  const extrudeSettings = {
    steps: 1,
    depth: profundidade,
    bevelEnabled: true,
    bevelThickness: 0.05,
    bevelSize: 0.03,
    bevelSegments: 4
  };
  const arcoGeo = new THREE.ExtrudeGeometry(arcoShape, extrudeSettings);
  const arcoMesh = new THREE.Mesh(arcoGeo, pedraMat);
  arcoMesh.position.z = -0.15;
  arcoMesh.castShadow = true;
  grupo.add(arcoMesh);

  
  const fileteShape = new THREE.Shape();
  fileteShape.moveTo(-arcR + 0.2, arcH - 0.4);
  fileteShape.quadraticCurveTo(-arcR + 0.2, arcH + 0.6, 0, arcH + 0.8);
  fileteShape.quadraticCurveTo(arcR - 0.2, arcH + 0.6, arcR - 0.2, arcH - 0.4);
  fileteShape.lineTo(arcR - 0.35, arcH - 0.4);
  fileteShape.quadraticCurveTo(arcR - 0.35, arcH + 0.4, 0, arcH + 0.6);
  fileteShape.quadraticCurveTo(-arcR + 0.35, arcH + 0.4, -arcR + 0.35, arcH - 0.4);
  fileteShape.closePath();
  const fileteGeo = new THREE.ExtrudeGeometry(fileteShape, { steps: 1, depth: profundidade + 0.05, bevelEnabled: false });
  const filete = new THREE.Mesh(fileteGeo, ouroMat);
  filete.position.z = -0.15;
  grupo.add(filete);

  
  const luzArco = new THREE.PointLight(corAcento, 0.35, 5, 2);
  luzArco.position.set(0, alturaArco + 0.2, 0.5);
  grupo.add(luzArco);

  const spot1 = new THREE.SpotLight(corAcento, 0.85, 7, Math.PI / 4, 0.55, 1.2);
  spot1.position.set(0, alturaArco - 0.3, 0.4);
  const target1 = new THREE.Object3D();
  target1.position.set(0, 2, -2);
  spot1.target = target1;
  grupo.add(spot1);
  grupo.add(target1);

  
  if (label) {
    const canvas = document.createElement('canvas');
    canvas.width = 768;
    canvas.height = 192;
    const ctx = canvas.getContext('2d');
    const textoPrincipal = String(label).replace(/[→←]/g, '').trim();

    function roundRect(x, y, w, h, r) {
      ctx.beginPath();
      ctx.moveTo(x + r, y);
      ctx.lineTo(x + w - r, y);
      ctx.quadraticCurveTo(x + w, y, x + w, y + r);
      ctx.lineTo(x + w, y + h - r);
      ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
      ctx.lineTo(x + r, y + h);
      ctx.quadraticCurveTo(x, y + h, x, y + h - r);
      ctx.lineTo(x, y + r);
      ctx.quadraticCurveTo(x, y, x + r, y);
      ctx.closePath();
    }

    const bg = ctx.createLinearGradient(0, 0, 0, canvas.height);
    bg.addColorStop(0, '#20130a');
    bg.addColorStop(0.48, '#070707');
    bg.addColorStop(1, '#2b190b');
    ctx.fillStyle = bg;
    roundRect(18, 18, canvas.width - 36, canvas.height - 36, 30);
    ctx.fill();

    ctx.strokeStyle = '#f7d978';
    ctx.lineWidth = 8;
    ctx.stroke();
    ctx.strokeStyle = '#7a4a16';
    ctx.lineWidth = 3;
    roundRect(38, 38, canvas.width - 76, canvas.height - 76, 20);
    ctx.stroke();

    ctx.fillStyle = 'rgba(247, 217, 120, 0.18)';
    ctx.fillRect(96, 52, canvas.width - 192, 2);
    ctx.fillRect(96, canvas.height - 54, canvas.width - 192, 2);

    ctx.fillStyle = '#f8e4aa';
    ctx.textAlign = 'center';
    ctx.font = '700 42px Segoe UI, Arial';
    ctx.fillText(textoPrincipal, canvas.width / 2, 88);

    ctx.fillStyle = '#cfa65a';
    ctx.font = '600 22px Segoe UI, Arial';
    ctx.fillText('PORTAL DE REGRESO', canvas.width / 2, 126);

    ctx.fillStyle = '#f7d978';
    ctx.font = '34px Segoe UI Symbol, Arial';
    ctx.fillText('←', 70, 108);
    ctx.fillText('→', canvas.width - 70, 108);

    const textura = new THREE.CanvasTexture(canvas);
    textura.colorSpace = THREE.SRGBColorSpace;
    const placa = new THREE.Mesh(
      new THREE.BoxGeometry(2.6, 0.65, 0.06),
      new THREE.MeshStandardMaterial({
        map: textura,
        metalness: 0.35,
        roughness: 0.32,
        emissive: corAcento,
        emissiveIntensity: 0.08
      })
    );
    placa.position.set(0, alturaArco + 1.25, -0.1);
    grupo.add(placa);
  }

  grupo.position.set(x, 0, z);
  grupo.rotation.y = rotY;
  scene.add(grupo);
  return grupo;
}

function crearTechoProfesional(ancho, largo, x, z) {
  const teto = new THREE.Group();
  const alturaTeto = 10.5;
  
  const tetoMat = new THREE.MeshStandardMaterial({ color: 0x1a1a1a, roughness: 0.9, metalness: 0.0 });
  const cornijaMat = new THREE.MeshStandardMaterial({ color: 0x2a2a2a, roughness: 0.7, metalness: 0.2 });
  const gessoMat = new THREE.MeshStandardMaterial({ color: 0x222222, roughness: 0.85, metalness: 0.0 });
  
  const base = new THREE.Mesh(new THREE.BoxGeometry(ancho - 0.6, 0.08, largo - 0.6), tetoMat);
  base.position.set(x, alturaTeto, z);
  base.receiveShadow = true;
  teto.add(base);
  
  const cornija = new THREE.Mesh(new THREE.BoxGeometry(ancho, 0.12, 0.25), cornijaMat);
  cornija.position.set(x, alturaTeto - 0.04, z - largo/2 + 0.13);
  teto.add(cornija);
  const cornija2 = cornija.clone();
  cornija2.position.z = z + largo/2 - 0.13;
  teto.add(cornija2);
  const cornija3 = new THREE.Mesh(new THREE.BoxGeometry(0.25, 0.12, largo - 0.5), cornijaMat);
  cornija3.position.set(x - ancho/2 + 0.13, alturaTeto - 0.04, z);
  teto.add(cornija3);
  const cornija4 = cornija3.clone();
  cornija4.position.x = x + ancho/2 - 0.13;
  teto.add(cornija4);
  
  const painelCentral = new THREE.Mesh(new THREE.BoxGeometry(ancho - 4, 0.04, largo - 4), gessoMat);
  painelCentral.position.set(x, alturaTeto - 0.04, z);
  teto.add(painelCentral);
  
  const oroMat = new THREE.MeshStandardMaterial({ color: 0xd4af37, metalness: 0.9, roughness: 0.2, emissive: 0x553300, emissiveIntensity: 0.1 });
  const m1 = new THREE.Mesh(new THREE.BoxGeometry(ancho - 3.6, 0.03, 0.06), oroMat);
  m1.position.set(x, alturaTeto - 0.005, z - (largo - 4)/2 - 0.1);
  teto.add(m1);
  const m2 = m1.clone();
  m2.position.z = z + (largo - 4)/2 + 0.1;
  teto.add(m2);
  const m3 = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.03, largo - 4 + 0.4), oroMat);
  m3.position.set(x - (ancho - 4)/2 - 0.1, alturaTeto - 0.005, z);
  teto.add(m3);
  const m4 = m3.clone();
  m4.position.x = x + (ancho - 4)/2 + 0.1;
  teto.add(m4);
  
  
  const ledMat = new THREE.MeshStandardMaterial({ color: 0xffeecc, emissive: 0xffeecc, emissiveIntensity: 1.5, transparent: true, opacity: 0.8 });
  const posicoesLed = [
    { x: x - ancho/4, z: z - largo/4 },
    { x: x + ancho/4, z: z - largo/4 },
    { x: x - ancho/4, z: z + largo/4 },
    { x: x + ancho/4, z: z + largo/4 }
  ];
  posicoesLed.forEach(pos => {
    const led = new THREE.Mesh(new THREE.CircleGeometry(0.3, 24), ledMat);
    led.position.set(pos.x, alturaTeto - 0.01, pos.z);
    led.rotation.x = -Math.PI / 2;
    teto.add(led);
    const anelLed = new THREE.Mesh(new THREE.TorusGeometry(0.33, 0.04, 12, 24), new THREE.MeshStandardMaterial({ color: 0x444444, metalness: 0.6, roughness: 0.3 }));
    anelLed.position.set(pos.x, alturaTeto - 0.01, pos.z);
    anelLed.rotation.x = -Math.PI / 2;
    teto.add(anelLed);
    const luzLed = new THREE.PointLight(0xffeecc, 1.15, 18);
    luzLed.position.set(pos.x, alturaTeto - 0.5, pos.z);
    teto.add(luzLed);
  });
  
  
  const baseLustre = new THREE.Mesh(new THREE.CylinderGeometry(0.15, 0.25, 0.2, 12), new THREE.MeshStandardMaterial({ color: 0x444444, metalness: 0.8, roughness: 0.2 }));
  baseLustre.position.set(x, alturaTeto - 0.2, z);
  teto.add(baseLustre);
  const esferaLustre = new THREE.Mesh(new THREE.SphereGeometry(0.22, 16, 16), new THREE.MeshStandardMaterial({ color: 0xffd700, metalness: 0.9, roughness: 0.1, emissive: 0xffd700, emissiveIntensity: 0.5 }));
  esferaLustre.position.set(x, alturaTeto - 0.5, z);
  teto.add(esferaLustre);
  const luzCentral = new THREE.PointLight(0xffdd88, 1.45, 24);
  luzCentral.position.set(x, alturaTeto - 0.8, z);
  teto.add(luzCentral);
  
  scene.add(teto);
  return teto;
}

crearHabitacion(30, 30, 35, 0, 0x112211, false, false, false, true, sueloGranito);


crearTechoProfesional(30, 30, 35, 0);


crearArcoClasico(20.5, 0, -Math.PI/2, 0xffd700, "→ SALA PRINCIPAL");


const painelArco = new THREE.Mesh(
  new THREE.BoxGeometry(4.2, 5.3, 0.5),
  new THREE.MeshStandardMaterial({ map: wallTexture, roughness: 0.9 })
);
painelArco.position.set(20.0, 7.9, 0);
painelArco.rotation.y = Math.PI / 2;
painelArco.receiveShadow = true;
scene.add(painelArco);


crearTablet(35,0,"triasico",dinosTriasico);
colocarDinoEnExhibicion("triasico",{...dinosTriasico[0],posX:35,posZ:0});

function colocarDinoEnExhibicion(salaKey,data){
  if(!data || !data.model){
    console.error("Dados de dinossauro inválidos:", data);
    return;
  }
  if(exhibicionesActuales[salaKey]){
    const old = exhibicionesActuales[salaKey];
    old.traverse(m=>{
      const i=interactiveObjects.indexOf(m);
      if(i>-1) interactiveObjects.splice(i,1);
    });
    for(let i=mixers.length-1;i>=0;i--){
      if(mixers[i].getRoot && mixers[i].getRoot() === old){
        mixers.splice(i,1);
      }
    }
    for(let i=dinosRotando.length-1;i>=0;i--){
      if(dinosRotando[i].obj === old){
        dinosRotando.splice(i,1);
      }
    }
    scene.remove(old);
    disposeObject3D(old);
  }

  gltfLoader.load(data.model,gltf=>{
    const dino=gltf.scene;
    const s = data.escala || 1;
    dino.scale.set(s,s,s);
    dino.position.set(data.posX, data.posY || 0, data.posZ);
    if(data.rotX) dino.rotation.x=data.rotX;
    if(data.rotY) dino.rotation.y=data.rotY;
    if(gltf.animations.length){
      const mixer=new THREE.AnimationMixer(dino);
      mixer.clipAction(gltf.animations[0]).play();
      mixers.push(mixer);
    }
    
    dino.traverse(m=>{
      if(m.isMesh){
        m.castShadow = true;
        m.receiveShadow = true;
      }
    });
    scene.add(dino);
    exhibicionesActuales[salaKey]=dino;
    dinosRotando.push({ obj:dino, speed:0.002 + Math.random()*0.003 });
  });
}

function cambiarDino(salaKey,direccion,arrayDinos,x,z,screenData){
  if(indicesActuales[salaKey]===undefined)
    indicesActuales[salaKey]=0;

  indicesActuales[salaKey] =
    (indicesActuales[salaKey] + direccion + arrayDinos.length) % arrayDinos.length;

  const idx = indicesActuales[salaKey];
  const baseData = arrayDinos[idx];
  const data = {...baseData,posX:x,posZ:z};
  
  if(screenData && screenData.actualizarPantalla){
    screenData.actualizarPantalla(baseData);
    screenData.screenTexture.needsUpdate = true;
  }
  
  colocarDinoEnExhibicion(salaKey,data);
}


crearCuadro(25,4,14.7,6,5,"img/Triasico/Lystrosaurus.png",
"Lystrosaurus",
"Herbívoro dominante do Triásico inferior. Viveu há cerca de 250 milhões de anos e foi um dos animais mais comuns após a extinção em massa do Permiano.", -Math.PI);

crearCuadro(35,4,14.7,6,5,"img/Triasico/Proterosuchus.png",
"Proterosuchus",
"Réptil predador primitivo do Triásico inferior. Considerado um dos primeiros parentes dos arcossauros, grupo que deu origem aos dinossauros e crocodilos.",
-Math.PI);
crearCuadro(45,4,14.7,6,5,"img/Triasico/Mastodonsaurus.png",
"Mastodonsaurus",
"Anfíbio gigante que viveu em rios e lagos do Triásico. Podia atingir cerca de 6 metros de comprimento e era um dos maiores predadores aquáticos da época.",
-Math.PI);

crearCuadro(49.5,4,10,6,5,"img/Triasico/Tanystropheus.png",
"Tanystropheus",
"Réptil famoso pelo pescoço extremamente longo. Viveu perto de lagoas e mares pouco profundos no Triásico médio, alimentando-se principalmente de peixes.",
- Math.PI/2);
crearCuadro(49.5,4,0,6,5,"img/Triasico/Batrachotomus.png",
"Batrachotomus",
"Grande predador terrestre do Triásico médio. Parente distante dos crocodilos, podia atingir cerca de 6 metros de comprimento.",
- Math.PI/2);
crearCuadro(49.5,4,-10,6,5,"img/Triasico/Cymbospondylus.png",
"Cymbospondylus",
"Grande réptil marinho do grupo dos ictiossauros. Viveu nos oceanos do Triásico médio e podia ultrapassar os 10 metros de comprimento.",
- Math.PI/2);

crearCuadro(25,4,-14.7,6,5,"img/Triasico/Liliensternus.png",
"Liliensternus",
"Dinossauro carnívoro do Triásico superior. Um dos maiores predadores do seu tempo, podendo atingir cerca de 6 metros de comprimento.",
0);
crearCuadro(35,4,-14.7,6,5,"img/Triasico/Coelophysis.png",
"Coelophysis",
"Dinossauro carnívoro ágil e rápido do Triásico superior. Vivia em grupos e caçava pequenos animais.",
0);
crearCuadro(45,4,-14.7,6,5,"img/Triasico/Plateosaurus.png",
"Plateosaurus",
"Grande dinossauro herbívoro do Triásico superior. Considerado um dos primeiros dinossauros de grande porte.",
0);

crearCuadro(20.3,4,8.5,7,5,"img/Globo/TriInf.png",
"Pangeia",
"Há cerca de 252 milhões de anos, todos os continentes estavam unidos num único supercontinente chamado Pangeia.",
Math.PI/2);
crearCuadro(20.3,4,-8.5,7,5,"img/Globo/TriSup.png",
"Início do Jurássico",
"O período Jurássico começou há cerca de 201 milhões de anos, após o fim do Triásico.",
Math.PI/2);

crearLineaTemporal(35,7,14.7,29,0.5,"img/Globo/252 Ma.png",Math.PI);
crearLineaTemporal(49.7,7,0,29,0.5,"img/Globo/247 Ma.png",-Math.PI/2);
crearLineaTemporal(35,7,-14.7,29,0.5,"img/Globo/237 Ma.png",0);

const tourTriasico = [
  { pos: new THREE.Vector3(35,3,15),  lookAt: new THREE.Vector3(35,4,14.7) },
  { pos: new THREE.Vector3(49,3,0),   lookAt: new THREE.Vector3(49.5,4,0) },
  { pos: new THREE.Vector3(35,3,-15), lookAt: new THREE.Vector3(35,4,-14.7) },
  { pos: new THREE.Vector3(25,3,8),   lookAt: new THREE.Vector3(20.3,4,8.5) }
];

let currentTourIndex = 0;
let tourActive = false;

function goToTourPoint(i){
  if(i<0 || i>=tourTriasico.length){
    tourActive = false;
    return;
  }
  tourActive = true;
  currentTourIndex = i;
  const point = tourTriasico[i];
  camera.position.copy(point.pos);
  camera.lookAt(point.lookAt);
}
document.getElementById("btn-tour-triasico").addEventListener("click",()=>{
  goToTourPoint(0);
});

const panel = document.getElementById("info-panel");
const hoverIcon = document.getElementById("hover-icon");

const tabletPanel = document.getElementById("tablet-panel");
const tabletImage = document.getElementById("tablet-image");
const tabletTitle = document.getElementById("tablet-title");
const tabletText = document.getElementById("tablet-text");
const tabletPeriodo = document.getElementById("tablet-periodo");
const tabletDieta = document.getElementById("tablet-dieta");
const tabletTamanho = document.getElementById("tablet-tamanho");
let tabletOpen = false;
let menuOpen = false;

const tabletMetaTriasico = {
  Lystrosaurus: { dieta:"Herbívoro", tamanho:"0,8 a 1 m" },
  Proterosuchus: { dieta:"Carnívoro", tamanho:"3 a 3,5 m" },
  Mastodonsaurus: { dieta:"Piscívoro / Carnívoro", tamanho:"4 a 6 m" },
  Tanystropheus: { dieta:"Piscívoro", tamanho:"5 a 6 m" },
  Batrachotomus: { dieta:"Carnívoro", tamanho:"6 m" },
  Cymbospondylus: { dieta:"Piscívoro", tamanho:"6 a 10 m" },
  Liliensternus: { dieta:"Carnívoro", tamanho:"5 m" },
  Coelophysis: { dieta:"Carnívoro", tamanho:"2 a 3 m" },
  Plateosaurus: { dieta:"Herbívoro", tamanho:"5 a 10 m" }
};

function tabletInfoFor(name, baseDesc){
  const fromCarousel = dinosTriasico.find(dino => dino.name === name) || {};
  const fromMap = tabletMetaTriasico[name] || {};
  return {...fromMap, ...fromCarousel, desc: fromCarousel.desc || baseDesc};
}

let hoveredObject = null;

function openDetailFromObject(obj){
  if(!obj.userData || obj.userData.tipo!=="cuadro") return;

  if(tabletPanel){
    const meta = tabletInfoFor(obj.name || "", obj.userData.desc || "");
    tabletTitle.textContent = obj.name || "Dinossauro";
    tabletText.textContent = meta.desc || "";
    
    if(obj.userData.image){
      tabletImage.src = obj.userData.image;
      tabletImage.style.display = 'block';
    }else{
      tabletImage.removeAttribute('src');
      tabletImage.style.display = 'none';
    }
    tabletPeriodo.textContent = meta.periodo || "Triásico";
    tabletDieta.textContent = meta.dieta || "Dados em estudo";
    tabletTamanho.textContent = meta.tamanho || "Escala museológica";
    try{ if(typeof controls !== 'undefined' && controls.isLocked) controls.unlock(); }catch(e){}
    document.body.style.cursor = 'auto';
    document.getElementById("crosshair").style.display = "none";
    tabletPanel.style.display = 'block'; void tabletPanel.offsetWidth; tabletPanel.classList.add('open');
    tabletOpen = true;
    hoveredObject = null;
  }
}


function closeTablet(){
  if(tabletPanel){
    tabletPanel.classList.remove('open');
    setTimeout(()=>{ tabletPanel.style.display = 'none'; }, 260);
  }
  try{ if(typeof controls !== 'undefined') controls.lock(); }catch(e){}
  document.body.style.cursor = 'none';
  tabletOpen = false;
}
if(document.getElementById("close-tablet")){
  document.getElementById("close-tablet").addEventListener("click",()=>{
    closeTablet(); tabletOpen = false;
  });
}

addEventListener('keydown', (e)=>{
  if(e.code === 'Escape'){
    if(tabletPanel && tabletPanel.style.display === 'block'){
      closeTablet();
      if(typeof mostrarMenuSalas === 'function') mostrarMenuSalas();
    }
  }
});

function showHoverInfo(obj){
  document.getElementById("crosshair").classList.add("hovering");
  panel.style.opacity=1;
  document.getElementById("dino-name").innerText=obj.name||"";
  document.getElementById("dino-desc").innerText=obj.userData.desc||"";
  if(obj.userData.tipo==="cuadro"){
    const pos = new THREE.Vector3();
    obj.getWorldPosition(pos);
    pos.project(camera);
    const x = (pos.x * 0.5 + 0.5) * innerWidth;
    const y = (-pos.y * 0.5 + 0.5) * innerHeight;
    hoverIcon.style.left = `${x-11}px`;
    hoverIcon.style.top = `${y-11}px`;
    hoverIcon.style.display = "flex";
    if(hoveredObject !== obj){
      hoveredObject = obj;
    }
  }else{
    hoverIcon.style.display = "none";
  }
}
function hideHoverInfo(){
  document.getElementById("crosshair").classList.remove("hovering");
  panel.style.opacity=0;
  hoverIcon.style.display = "none";
  hoveredObject = null;
}


const listener = new THREE.AudioListener();
camera.add(listener);
const sound = new THREE.Audio(listener);
let musicLoaded = false;
let musicMuted = false;
const audioLoader = new THREE.AudioLoader(manager);
audioLoader.load('./audio/AudioSala.mp3', buffer=>{
  sound.setBuffer(buffer);
  sound.setLoop(true);
  sound.setVolume(0.3);
  sound.play();
  musicLoaded = true;
});

function toggleMusic(){
  if(!musicLoaded) return;
  musicMuted = !musicMuted;
  if(musicMuted) sound.pause();
  else sound.play();
}

const clickSound = new THREE.Audio(listener);
audioLoader.load('./audio/click.mp3', buffer=>{
  clickSound.setBuffer(buffer);
  clickSound.setVolume(0.5);
});
function playClickSound(){
  if(clickSound.isPlaying) clickSound.stop();
  clickSound.play();
}


const loadingScreen = document.getElementById("loading-screen");
const progressBarDiv = document.getElementById("progress-bar");
const loadingPercentSpan = document.getElementById("loading-percent");

let loadingInitialDone = false;

manager.onStart = (url, itemsLoaded, itemsTotal)=>{
  if (loadingInitialDone) return;
  if (loadingScreen){
    loadingScreen.style.opacity = '1';
    loadingScreen.style.display = 'flex';
  }
  if(progressBarDiv) progressBarDiv.style.width = '0%';
  if(loadingPercentSpan) loadingPercentSpan.textContent = '0%';
};

manager.onProgress = (url, itemsLoaded, itemsTotal)=>{
  if (loadingInitialDone) return;
  const p = itemsTotal ? itemsLoaded / itemsTotal : 0;
  const percent = Math.round(p * 100);
  if(progressBarDiv) progressBarDiv.style.width = percent + "%";
  if(loadingPercentSpan) loadingPercentSpan.textContent = percent + "%";
};

manager.onLoad = ()=>{
  if (loadingInitialDone) return;
  loadingInitialDone = true;
  setTimeout(()=>{
    const blockerDiv = document.getElementById('blocker');
    if(blockerDiv) blockerDiv.style.display = 'flex';
  }, 400);
  if(loadingScreen){
    loadingScreen.style.transition = 'opacity 0.5s';
    loadingScreen.style.opacity = '0';
    setTimeout(()=>{ loadingScreen.style.display = 'none'; }, 500);
  }
};

manager.onError = (url)=>{
  console.error('Erro ao carregar:', url);
};

const portalSalaPrincipal = {
  xMin: 19.5,
  xMax: 20.5,
  yMin: 0.5,
  yMax: 3.5,
  zMin: -1.5,
  zMax: 1.5
};

const roomMenu = document.getElementById("room-menu");
const btnSalaPrincipal = document.getElementById("btn-sala-principal");
const btnSalaJurasico = document.getElementById("btn-sala-jurasico");
const btnSalaCretacico = document.getElementById("btn-sala-cretacico");
const btnCancelarMenu = document.getElementById("btn-cancelar-menu");

function mostrarMenuSalas(){
  if(roomMenu.classList.contains("active")) return;
  controls.unlock();
  roomMenu.classList.add("active");
}
function ocultarMenuSalas(){
  roomMenu.style.opacity = "0";
  setTimeout(()=>{
    roomMenu.classList.remove("active");
    roomMenu.style.opacity = "";
  }, 400);
}

btnSalaPrincipal.onclick = ()=>{
  markRoomExit();
  window.location.href = "index.php";
};
btnSalaJurasico.onclick  = ()=>{
  markRoomExit();
  window.location.href = "jurasico.php";
};
btnSalaCretacico.onclick = ()=>{
  markRoomExit();
  window.location.href = "cretacico.php";
};
btnCancelarMenu.onclick = ()=>{
  ocultarMenuSalas();
  camera.position.copy(cameraStartPosition);
    camera.lookAt(new THREE.Vector3(20.3,4,8.5));
};

function animate(){
  requestAnimationFrame(animate);
  const delta = clock.getDelta();
  mixers.forEach(m=>m.update(delta));
  dinosRotando.forEach(d=>{ d.obj.rotation.y += d.speed; });

  if(controls.isLocked){
    oldPosition.copy(camera.position);
    const baseY = 3;
    camera.position.y = baseY;

    moveDir.set(0,0,0);
    if(keys["KeyW"]) moveDir.z -= 1;
    if(keys["KeyS"]) moveDir.z += 1;
    if(keys["KeyA"]) moveDir.x -= 1;
    if(keys["KeyD"]) moveDir.x += 1;
    if(moveDir.lengthSq()>0) moveDir.normalize();

    camera.getWorldDirection(forwardVector);
    forwardVector.y = 0;
    forwardVector.normalize();

    movementRight.crossVectors(forwardVector, worldUp).negate();
    desiredMovement.set(0,0,0);
    desiredMovement.addScaledVector(forwardVector,-moveDir.z);
    desiredMovement.addScaledVector(movementRight,-moveDir.x);

    velocity.addScaledVector(desiredMovement,acceleration*delta);
    velocity.multiplyScalar(1 - damping*delta);
    if(velocity.length()<0.01) velocity.set(0,0,0);

    nextPosition.copy(camera.position).addScaledVector(velocity,delta);
    camera.position.copy(nextPosition);

    playerBox.setFromCenterAndSize(camera.position, playerSize);
    let collided = false;
    walls.forEach(w=>{
      if(!w.userData.collider) w.userData.collider = new THREE.Box3().setFromObject(w);
      const box = w.userData.collider;
      if(playerBox.intersectsBox(box)) collided = true;
    });
    if(collided) camera.position.copy(oldPosition);

    raycastPointer.set(0,0);
    raycaster.setFromCamera(raycastPointer,camera);
    const hits=raycaster.intersectObjects(interactiveObjects,true);
    if(hits.length>0){
      const o=hits[0].object;
      showHoverInfo(o);
    }else{
      hideHoverInfo();
    }

    const cx = camera.position.x;
    const cy = camera.position.y;
    const cz = camera.position.z;
    if(
      cx > portalSalaPrincipal.xMin && cx < portalSalaPrincipal.xMax &&
      cy > portalSalaPrincipal.yMin && cy < portalSalaPrincipal.yMax &&
      cz > portalSalaPrincipal.zMin && cz < portalSalaPrincipal.zMax
    ){
      mostrarMenuSalas();
    }
  }

  renderer.render(scene,camera);
}
animate();

addEventListener("mousedown",()=>{
  if(controls.isLocked){
    raycastPointer.set(0,0);
    raycaster.setFromCamera(raycastPointer,camera);
    const hits=raycaster.intersectObjects(interactiveObjects,true);
    if(hits.length>0){
      const o=hits[0].object;
      const arrowData = o.userData.esFlecha ? o.userData : (o.parent && o.parent.userData && o.parent.userData.esFlecha ? o.parent.userData : null);
      if(arrowData){
        cambiarDino(
          arrowData.salaKey,
          arrowData.direccion,
          arrowData.arrayDinos,
          arrowData.posX,
          arrowData.posZ,
          arrowData
        );
        playClickSound();
        
        try{
          if(arrowData.screenTexture) arrowData.screenTexture.needsUpdate = true;
          if(typeof arrowData.actualizarPantalla === 'function'){
            
            const idx = indicesActuales[arrowData.salaKey] || 0;
            const arr = arrowData.arrayDinos || [];
            arrowData.actualizarPantalla(arr[idx] || {});
            if(arrowData.screenTexture) arrowData.screenTexture.needsUpdate = true;
          }
        }catch(e){console.warn('Error actualizando pantalla:', e);}
      }else{
        if(tabletPanel && tabletPanel.style.display === 'block'){
          closeTablet();
        }else{
          if(tourActive) goToTourPoint(currentTourIndex+1);
          openDetailFromObject(o);
        }
      }
    }else{
      if(tabletPanel && tabletPanel.style.display === 'block'){
        closeTablet();
      }
    }
  }
});

addEventListener("resize",()=>{
  camera.aspect=innerWidth/innerHeight;
  camera.updateProjectionMatrix();
  renderer.setSize(innerWidth,innerHeight);
});


</script>
</body>
</html>
