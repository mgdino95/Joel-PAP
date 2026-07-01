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
    <title>Museu das Eras 3D - Sala Principal</title>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="icon" type="image/png" sizes="32x32" href="img/Carga/DinoVerse.png">
    <link rel="apple-touch-icon" href="img/Carga/DinoVerse.png">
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
    <div id="loading-overlay-index">
        <div class="loading-inner-index">
            <img src="img/Carga/DinoVerse.png" alt="Museu das Eras 3D" class="loading-image-index">
            <p>Carregando o Museu das Eras 3D...</p>
        </div>
    </div>

    <div id="blocker">
        <h1 style="color:#ffd700;letter-spacing:4px;text-shadow:0 0 20px rgba(255,215,0,0.5)">MUSEU DAS ERAS 3D</h1>
        <p style="margin:20px 0;font-size:18px">Clica para entrar</p>
        <small style="opacity:0.8">W A S D · Rato · Clica nos quadros</small>
    </div>

    
    <div id="hud-mini">
      <span id="hud-mini-title">DINOVERSE</span>
      <span id="hud-mini-room">Sala Principal</span>
      <span id="hud-mini-user"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></span>
    </div>

    
    <div id="crosshair"></div>

    
    <canvas id="minimap" width="320" height="320" style="width:160px;height:160px"></canvas>

    
    <div id="info-panel">
        <h3 id="dino-name"></h3>
        <p id="dino-desc"></p>
    </div>

    <div id="hud">
        <p><strong>Controlo</strong></p>
        <p>W A S D – mover · Rato – olhar</p>
        <p>M – silenciar / ativar música · R – voltar à entrada</p>
        <p>Aponta para um quadro ou seta para ver informação e clicar.</p>
        <div id="coords">X: 0 | Y: 0 | Z: 0</div>
    </div>


    
    <div id="tour-panel">
        <button id="btn-tour-triasico">Percurso Triásico (10 min)</button>
    </div>

    
    <div id="detail-panel">
        <button id="detail-close">✕</button>
        <h2 id="detail-title"></h2>
        <img id="detail-image" alt="">
        <p id="detail-text"></p>
        <button id="detail-more">Ler mais</button>
    </div>

        
        <div id="tablet-panel" aria-hidden="true">
            <div class="tablet-header">
                <span>DINOVERSE DATABASE</span>
                <button id="close-tablet">✕</button>
            </div>
            <div class="tablet-body">
                <div class="tablet-image">
                    <img id="tablet-image" src="img/Paleoartes/Acro.jfif" alt="Dinosaurio">
                </div>
                <div class="tablet-info">
                    <h2 id="tablet-title">Dilophosaurus</h2>

                    <div class="info-row"><span>PERÍODO</span><span id="tablet-periodo">Jurássico</span></div>
                    <div class="info-row"><span>DIETA</span><span id="tablet-dieta">Carnívoro</span></div>
                    <div class="info-row"><span>TAMANHO</span><span id="tablet-tamanho">6 a 7 m</span></div>

                    <div id="tablet-text">Térópode ágil com duas cristas no crânio. Viveu há aproximadamente 193 milhões de anos, na América do Norte.</div>
                </div>
            </div>
        </div>

    <div id="hover-icon">ℹ</div>

    <div id="pause-menu"
         style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.9);z-index:9999;
                flex-direction:column;align-items:center;justify-content:center;color:#fff;
                font-family:'Segoe UI',sans-serif">
        <h2 style="margin-bottom:10px;font-size:32px;color:#ffd700">Menu de Pausa</h2>
        <p style="margin-bottom:30px;font-size:16px;opacity:0.9">
            Cursor desbloqueado. O que queres fazer?
        </p>
        <button id="btn-resume"
                style="margin:8px 0;padding:12px 32px;border:none;border-radius:8px;
                       background:#ffd700;color:#000;font-weight:bold;font-size:16px;
                       cursor:pointer;transition:all 0.3s">
            Voltar ao museu
        </button>
        <button id="btn-dashboard"
                style="margin:8px 0;padding:12px 32px;border:2px solid #ffd700;border-radius:8px;
                       background:transparent;color:#ffd700;font-weight:bold;font-size:16px;
                       cursor:pointer;transition:all 0.3s">
            Ver o meu tempo
        </button>
    </div>

    
    <a href="meu_tempo.php" target="_blank" class="btn-meu-tempo">📊 Meu tempo</a>

    <script type="importmap">
    {
      "imports": {
        "three": "https://unpkg.com/three@0.150.1/build/three.module.js",
        "three/addons/": "https://unpkg.com/three@0.150.1/examples/jsm/"
      }
    }
    </script>

    <script type="module">
    import * as THREE from 'three';
    import { PointerLockControls } from 'three/addons/controls/PointerLockControls.js';
    import { RectAreaLightUniformsLib } from 'three/addons/lights/RectAreaLightUniformsLib.js';

    const ROOM_ID = "principal";
    const MUSEUM_KEY = "museoEstadisticas";

    function loadStats() {
        const raw = localStorage.getItem(MUSEUM_KEY);
        if (!raw) {
            return { sessions: {}, lastSessionId: 0 };
        }
        try {
            return JSON.parse(raw);
        } catch (e) {
            console.error("Erro ao ler estatísticas do museu", e);
            return { sessions: {}, lastSessionId: 0 };
        }
    }

    function saveStats(stats) {
        localStorage.setItem(MUSEUM_KEY, JSON.stringify(stats));
    }

    function getOrCreateSession() {
        let stats = loadStats();
        let sessionId = sessionStorage.getItem("museumSessionId");

        if (!sessionId) {
            sessionId = String((stats.lastSessionId || 0) + 1);
            stats.lastSessionId = Number(sessionId);
            saveStats(stats);
            sessionStorage.setItem("museumSessionId", sessionId);
        }

        if (!stats.sessions[sessionId]) {
            stats.sessions[sessionId] = {
                startedAt: Date.now(),
                totalTime: 0,
                rooms: {}
            };
            saveStats(stats);
        }
        return sessionId;
    }

    function markRoomEnter(roomId) {
        const sessionId = getOrCreateSession();
        sessionStorage.setItem("museumCurrentRoom", roomId);
        sessionStorage.setItem("museumRoomEnterTime", String(Date.now()));
    }

    function markRoomExit() {
        const sessionId = sessionStorage.getItem("museumSessionId");
        const roomId = sessionStorage.getItem("museumCurrentRoom");
        const enterRaw = sessionStorage.getItem("museumRoomEnterTime");
        if (!sessionId || !roomId || !enterRaw) return;

        const enterTime = Number(enterRaw);
        const delta = Date.now() - enterTime;
        if (delta <= 0) return;

        const stats = loadStats();
        const sess = stats.sessions[sessionId];
        if (sess) {
            sess.totalTime += delta;
            if (!sess.rooms[roomId]) sess.rooms[roomId] = 0;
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

    
    const coordsDiv = document.getElementById('coords');

    



    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x000000);
    scene.fog = new THREE.Fog(0x000000, 30, 120);

    const camera = new THREE.PerspectiveCamera(
        75,
        window.innerWidth / window.innerHeight,
        0.1,
        1000
    );
    camera.position.set(0, 3, 10);

    

    const renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.75));
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.2;
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    document.body.appendChild(renderer.domElement);

    

    RectAreaLightUniformsLib.init();

    const ambient = new THREE.AmbientLight(0xffffff, 0.6);  
    scene.add(ambient);

    const ceilingLight = new THREE.RectAreaLight(0xffffff, 4, 8, 26);
    ceilingLight.position.set(0, 5.8, 0);
    ceilingLight.rotation.x = -Math.PI / 2;
    scene.add(ceilingLight);

    
    
    const roomPoints2D = [
        new THREE.Vector2(0, -18),
        new THREE.Vector2(-15, -2),
        new THREE.Vector2(-11, 15),
        new THREE.Vector2(0, 18),
        new THREE.Vector2(11, 15),
        new THREE.Vector2(15, -2),
    ];
    const roomShape = new THREE.Shape(roomPoints2D);

    const textureLoader = new THREE.TextureLoader();

    
    const floorGeometry = new THREE.ShapeGeometry(roomShape);

    const floorTexture = textureLoader.load('img/Chão/SUELO.jpg');
    floorTexture.colorSpace = THREE.SRGBColorSpace;

    floorTexture.wrapS = THREE.RepeatWrapping;
    floorTexture.wrapT = THREE.RepeatWrapping;

    floorTexture.anisotropy = renderer.capabilities.getMaxAnisotropy();

    const floorUv = floorGeometry.attributes.uv;
    const floorPosition = floorGeometry.attributes.position;
    const tileSize = 5;
    for (let i = 0; i < floorUv.count; i++) {
        floorUv.setXY(
            i,
            floorPosition.getX(i) / tileSize,
            floorPosition.getY(i) / tileSize
        );
    }
    floorUv.needsUpdate = true;

    const floorMaterial = new THREE.MeshPhysicalMaterial({
        map: floorTexture,
        roughness: 0.32,
        metalness: 0.03,
        clearcoat: 0.45,
        clearcoatRoughness: 0.18,
        side: THREE.DoubleSide
    });

    const floor = new THREE.Mesh(floorGeometry, floorMaterial);
    floor.rotation.x = -Math.PI / 2;
    floor.rotation.z = Math.PI;
    floor.receiveShadow = true;
    scene.add(floor);

    

    const ceilingGeometry = new THREE.ShapeGeometry(roomShape);
    const ceiling = new THREE.Mesh(
        ceilingGeometry,
        new THREE.MeshStandardMaterial({ color: 0x050505, roughness: 0.9, metalness: 0 })
    );
    ceiling.rotation.x = Math.PI / 2;
    ceiling.position.set(0, 6, 0);
    ceiling.receiveShadow = true;
    scene.add(ceiling);

    

    const walls = [];
    const wallHeight = 6;
    const wallThickness = 0.35;
    const roomPoints3D = roomPoints2D.map(p => new THREE.Vector3(p.x, 0, p.y));
    function createWalls(points3D) {
        const wallTexture = textureLoader.load('img/Chão/Pared.jpg');
        wallTexture.colorSpace = THREE.SRGBColorSpace;
        wallTexture.wrapS = THREE.RepeatWrapping;
        wallTexture.wrapT = THREE.RepeatWrapping;
        wallTexture.repeat.set(3, 1.5);
        for (let i = 0; i < points3D.length; i++) {
            const p1 = points3D[i];
            const p2 = points3D[(i + 1) % points3D.length];
            const dx = p2.x - p1.x;
            const dz = p2.z - p1.z;
            const length = Math.sqrt(dx * dx + dz * dz);
            const geometry = new THREE.BoxGeometry(length, wallHeight, wallThickness);
            const material = new THREE.MeshStandardMaterial({
                map: wallTexture,
                side: THREE.DoubleSide,
                roughness: 0.9,
                metalness: 0.1
            });
            const wall = new THREE.Mesh(geometry, material);
            wall.castShadow = true;
            wall.receiveShadow = true;
            wall.position.set(
                (p1.x + p2.x) / 2,
                wallHeight / 2,
                (p1.z + p2.z) / 2
            );
            const angle = Math.atan2(dz, dx);
            wall.rotation.y = -angle;
            scene.add(wall);
            walls.push(wall);
        }
    }
    createWalls(roomPoints3D);

    

function createBaseboards(points3D) {

    const baseboardHeight = 0.45;      
    const baseboardThickness = 0.12;   

    const baseboardTexture = textureLoader.load('img/Chão/ZocaloNegro.jpg');

    baseboardTexture.colorSpace = THREE.SRGBColorSpace;
    baseboardTexture.wrapS = THREE.RepeatWrapping;
    baseboardTexture.wrapT = THREE.RepeatWrapping;
    baseboardTexture.repeat.set(2, 1);

    for (let i = 0; i < points3D.length; i++) {

        const p1 = points3D[i];
        const p2 = points3D[(i + 1) % points3D.length];

        const dx = p2.x - p1.x;
        const dz = p2.z - p1.z;

        const length = Math.sqrt(dx * dx + dz * dz);

        const geometry = new THREE.BoxGeometry(
            length,
            baseboardHeight,
            baseboardThickness
        );

        const material = new THREE.MeshStandardMaterial({
            map: baseboardTexture,
            color: 0x242424,
            roughness: 0.36,
            metalness: 0.18
        });

        const baseboard = new THREE.Mesh(
            geometry,
            material
        );

        const angle = Math.atan2(dz, dx);

        
        const normalX = -dz / length;
        const normalZ = dx / length;

        
        const offset = (wallThickness / 2) - (baseboardThickness / 2);

        baseboard.position.set(
            (p1.x + p2.x) / 2 + normalX * offset,
            (baseboardHeight / 2) + 0.01,
            (p1.z + p2.z) / 2 + normalZ * offset
        );

        baseboard.rotation.y = -angle;

        baseboard.castShadow = true;
        baseboard.receiveShadow = true;

        scene.add(baseboard);

    }
}

createBaseboards(roomPoints3D);

function createGoldTrim(points3D) {

    for (let i = 0; i < points3D.length; i++) {

        const p1 = points3D[i];
        const p2 = points3D[(i + 1) % points3D.length];

        const dx = p2.x - p1.x;
        const dz = p2.z - p1.z;

        const length = Math.sqrt(dx * dx + dz * dz);

        const geometry = new THREE.BoxGeometry(
            length,
            0.03,
            0.03
        );

        const material = new THREE.MeshStandardMaterial({
            color: 0xd4af37,
            emissive: 0x664400,
            emissiveIntensity: 0.3,
            metalness: 1,
            roughness: 0.15
        });

        const trim = new THREE.Mesh(
            geometry,
            material
        );

        trim.position.set(
            (p1.x + p2.x) / 2,
            0.61,
            (p1.z + p2.z) / 2
        );

        trim.rotation.y = -Math.atan2(dz, dx);

        scene.add(trim);
    }
}

createGoldTrim(roomPoints3D);

    function createWarmWallGlowTexture() {
        const canvas = document.createElement('canvas');
        canvas.width = 256;
        canvas.height = 512;
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createRadialGradient(128, 256, 8, 128, 256, 240);
        gradient.addColorStop(0, 'rgba(255, 190, 90, 0.55)');
        gradient.addColorStop(0.35, 'rgba(255, 160, 60, 0.22)');
        gradient.addColorStop(1, 'rgba(255, 150, 40, 0)');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        const texture = new THREE.CanvasTexture(canvas);
        texture.colorSpace = THREE.SRGBColorSpace;
        return texture;
    }

    const warmWallGlowTexture = createWarmWallGlowTexture();

    function createWallSconce(x, z, rotationY) {
        const group = new THREE.Group();

        const bodyMaterial = new THREE.MeshStandardMaterial({
            color: 0x070707,
            metalness: 0.75,
            roughness: 0.28
        });
        const glowMaterial = new THREE.MeshBasicMaterial({
            color: 0xffc66a,
            transparent: true,
            opacity: 0.26,
            side: THREE.DoubleSide,
            depthWrite: false
        });
        const wallGlowMaterial = new THREE.MeshBasicMaterial({
            map: warmWallGlowTexture,
            transparent: true,
            opacity: 0.9,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
            side: THREE.DoubleSide
        });
        const goldCapMaterial = new THREE.MeshStandardMaterial({
            color: 0xd8a436,
            emissive: 0x352000,
            metalness: 0.85,
            roughness: 0.25
        });

        const backPlate = new THREE.Mesh(
            new THREE.BoxGeometry(0.32, 1.18, 0.08),
            bodyMaterial
        );
        backPlate.position.z = 0.02;
        group.add(backPlate);

        const cylinder = new THREE.Mesh(
            new THREE.CylinderGeometry(0.13, 0.13, 0.86, 32),
            bodyMaterial
        );
        cylinder.position.z = 0.18;
        group.add(cylinder);

        const topCap = new THREE.Mesh(
            new THREE.CylinderGeometry(0.14, 0.14, 0.04, 32),
            goldCapMaterial
        );
        topCap.position.set(0, 0.45, 0.18);
        group.add(topCap);

        const bottomCap = topCap.clone();
        bottomCap.position.y = -0.45;
        group.add(bottomCap);

        const upWallGlow = new THREE.Mesh(
            new THREE.PlaneGeometry(1.7, 2.4),
            wallGlowMaterial
        );
        upWallGlow.position.set(0, 0.98, 0.055);
        group.add(upWallGlow);

        const downWallGlow = new THREE.Mesh(
            new THREE.PlaneGeometry(1.45, 2.0),
            wallGlowMaterial
        );
        downWallGlow.position.set(0, -0.92, 0.055);
        downWallGlow.rotation.z = Math.PI;
        group.add(downWallGlow);

        const upCone = new THREE.Mesh(
            new THREE.ConeGeometry(0.58, 1.55, 32, 1, true),
            glowMaterial
        );
        upCone.position.set(0, 1.0, 0.36);
        upCone.rotation.x = Math.PI;
        group.add(upCone);

        const downCone = new THREE.Mesh(
            new THREE.ConeGeometry(0.48, 1.35, 32, 1, true),
            glowMaterial
        );
        downCone.position.set(0, -0.82, 0.36);
        group.add(downCone);

        const topLight = new THREE.SpotLight(0xffbb66, 4.5, 7, Math.PI / 4, 0.65, 1.1);
        topLight.position.set(0, 0.34, 0.35);
        topLight.target.position.set(0, 2.4, 0.18);
        group.add(topLight);
        group.add(topLight.target);

        const bottomLight = new THREE.SpotLight(0xffbb66, 3.6, 6, Math.PI / 4, 0.7, 1.2);
        bottomLight.position.set(0, -0.34, 0.35);
        bottomLight.target.position.set(0, -1.9, 0.2);
        group.add(bottomLight);
        group.add(bottomLight.target);

        group.position.set(x, 3.1, z);
        group.rotation.y = rotationY;
        scene.add(group);
        return group;
    }

    function createWallSconceOnSegment(p1, p2, t) {
        const x = p1.x + (p2.x - p1.x) * t;
        const z = p1.z + (p2.z - p1.z) * t;
        const dx = p2.x - p1.x;
        const dz = p2.z - p1.z;
        const length = Math.sqrt(dx * dx + dz * dz);
        const inwardX = dz / length;
        const inwardZ = -dx / length;
        const rotationY = Math.atan2(inwardX, inwardZ);
        return createWallSconce(x + inwardX * 0.24, z + inwardZ * 0.24, rotationY);
    }

    
    const sconces = [];
    sconces.push(createWallSconceOnSegment(roomPoints3D[0], roomPoints3D[1], 0.48));
    sconces.push(createWallSconceOnSegment(roomPoints3D[1], roomPoints3D[2], 0.54));
    sconces.push(createWallSconceOnSegment(roomPoints3D[2], roomPoints3D[3], 0.5));
    sconces.push(createWallSconceOnSegment(roomPoints3D[3], roomPoints3D[4], 0.5));
    sconces.push(createWallSconceOnSegment(roomPoints3D[4], roomPoints3D[5], 0.46));
    sconces.push(createWallSconceOnSegment(roomPoints3D[5], roomPoints3D[0], 0.52));

    
    const triassicDoorX = -13.7;
    const triassicDoorZ = 2.5;
    let closest = null;
    let minDist = Infinity;
    for (const s of sconces) {
        if (!s) continue;
        const dx = s.position.x - triassicDoorX;
        const dz = s.position.z - triassicDoorZ;
        const d = Math.sqrt(dx * dx + dz * dz);
        if (d < minDist) {
            minDist = d;
            closest = s;
        }
    }
    if (closest) {
        closest.position.set(closest.position.x, closest.position.y, 11);
    }

    

    const goldMaterial = new THREE.MeshStandardMaterial({
        color: 0xd8a436,
        emissive: 0x2b1800,
        metalness: 0.9,
        roughness: 0.2
    });

    const blackStoneMaterial = new THREE.MeshPhysicalMaterial({
        color: 0x050505,
        roughness: 0.28,
        metalness: 0.35,
        clearcoat: 0.6,
        clearcoatRoughness: 0.2
    });

    const centerBase = new THREE.Group();
    scene.add(centerBase);

    const lowerBase = new THREE.Mesh(
        new THREE.CylinderGeometry(5.1, 5.1, 0.75, 96),
        blackStoneMaterial
    );
    lowerBase.position.y = 0.38;
    lowerBase.receiveShadow = true;
    centerBase.add(lowerBase);

    const upperBase = new THREE.Mesh(
        new THREE.CylinderGeometry(3.55, 3.55, 1.35, 96),
        blackStoneMaterial
    );
    upperBase.position.y = 1.45;
    upperBase.receiveShadow = true;
    centerBase.add(upperBase);

    const topPlate = new THREE.Mesh(
        new THREE.CylinderGeometry(3.6, 3.6, 0.16, 96),
        new THREE.MeshPhysicalMaterial({
            color: 0x1a1814,
            roughness: 0.22,
            metalness: 0.25,
            clearcoat: 0.85,
            clearcoatRoughness: 0.12
        })
    );
    topPlate.position.y = 2.21;
    topPlate.receiveShadow = true;
    centerBase.add(topPlate);

    const upperGoldRing = new THREE.Mesh(
        new THREE.TorusGeometry(3.58, 0.045, 12, 128),
        goldMaterial
    );
    upperGoldRing.rotation.x = Math.PI / 2;
    upperGoldRing.position.y = 2.05;
    centerBase.add(upperGoldRing);

    const lowerGoldRing = new THREE.Mesh(
        new THREE.TorusGeometry(5.08, 0.055, 12, 128),
        goldMaterial
    );
    lowerGoldRing.rotation.x = Math.PI / 2;
    lowerGoldRing.position.y = 0.76;
    centerBase.add(lowerGoldRing);

    const ledRing = new THREE.Mesh(
        new THREE.TorusGeometry(5.15, 0.07, 12, 160),
        new THREE.MeshBasicMaterial({ color: 0xffc64a })
    );
    ledRing.rotation.x = Math.PI / 2;
    ledRing.position.y = 0.08;
    centerBase.add(ledRing);

    const baseGlow = new THREE.PointLight(0xffb84a, 2.3, 12);
    baseGlow.position.set(0, 0.25, 0);
    scene.add(baseGlow);

    const plaqueCanvas = document.createElement('canvas');
    plaqueCanvas.width = 512;
    plaqueCanvas.height = 320;
    const plaqueCtx = plaqueCanvas.getContext('2d');
    plaqueCtx.fillStyle = '#8a5a18';
    plaqueCtx.fillRect(0, 0, plaqueCanvas.width, plaqueCanvas.height);
    plaqueCtx.strokeStyle = '#d9a94a';
    plaqueCtx.lineWidth = 14;
    plaqueCtx.strokeRect(12, 12, plaqueCanvas.width - 24, plaqueCanvas.height - 24);
    plaqueCtx.fillStyle = '#16100a';
    plaqueCtx.textAlign = 'center';
    plaqueCtx.font = '36px Segoe UI, Arial';
    plaqueCtx.fillText('MUSEU DAS ERAS', 256, 92);
    plaqueCtx.font = '44px Segoe UI, Arial';
    plaqueCtx.fillText('DINOVERSE', 256, 165);
    plaqueCtx.font = '34px Segoe UI, Arial';
    plaqueCtx.fillText('Triásico · Jurássico · Cretácico', 256, 235);

    const plaqueTexture = new THREE.CanvasTexture(plaqueCanvas);
    plaqueTexture.colorSpace = THREE.SRGBColorSpace;
    const plaque = new THREE.Mesh(
        new THREE.BoxGeometry(1.45, 0.9, 0.08),
        new THREE.MeshStandardMaterial({
            map: plaqueTexture,
            metalness: 0.75,
            roughness: 0.28
        })
    );
    plaque.position.set(0, 1.45, 3.58);
    centerBase.add(plaque);

    const dino = new THREE.Mesh(
        new THREE.TorusKnotGeometry(1.2, 0.35, 120, 16),
        goldMaterial
    );
    dino.scale.set(1.25, 1.45, 1.25);
    dino.position.y = 4.05;
    dino.castShadow = true;
    scene.add(dino);
    const centerLight = new THREE.PointLight(0xffd700, 3, 10);
    centerLight.position.set(0, 5.2, 0);
    centerLight.castShadow = true;
    scene.add(centerLight);

    

    function createDoorSign(title, subtitle, accentColor) {
        const canvas = document.createElement('canvas');
        canvas.width = 960;
        canvas.height = 320;
        const ctx = canvas.getContext('2d');

        const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height);
        gradient.addColorStop(0, '#3a2b12');
        gradient.addColorStop(0.48, '#181818');
        gradient.addColorStop(1, '#070707');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        const glow = ctx.createRadialGradient(canvas.width / 2, canvas.height / 2, 16, canvas.width / 2, canvas.height / 2, 260);
        glow.addColorStop(0, 'rgba(255, 226, 150, 0.34)');
        glow.addColorStop(1, 'rgba(255, 220, 120, 0)');
        ctx.fillStyle = glow;
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        ctx.fillStyle = 'rgba(10,10,10,0.72)';
        ctx.fillRect(34, 34, canvas.width - 68, canvas.height - 68);

        ctx.strokeStyle = '#d4af37';
        ctx.lineWidth = 12;
        ctx.strokeRect(34, 34, canvas.width - 68, canvas.height - 68);
        ctx.strokeStyle = 'rgba(255,236,170,0.55)';
        ctx.lineWidth = 3;
        ctx.strokeRect(58, 58, canvas.width - 116, canvas.height - 116);

        ctx.textAlign = 'center';
        ctx.shadowColor = 'rgba(255,220,120,0.55)';
        ctx.shadowBlur = 18;
        ctx.fillStyle = '#ffe7a6';
        ctx.font = '800 96px Segoe UI, Arial';
        ctx.fillText(title, canvas.width / 2, 136);

        ctx.shadowBlur = 8;
        ctx.font = '700 48px Segoe UI, Arial';
        ctx.fillStyle = '#f4cf79';
        ctx.fillText(subtitle, canvas.width / 2, 235);

        const texture = new THREE.CanvasTexture(canvas);
        texture.colorSpace = THREE.SRGBColorSpace;
        const material = new THREE.MeshStandardMaterial({
            map: texture,
            metalness: 0.4,
            roughness: 0.28,
            emissive: new THREE.Color(accentColor),
            emissiveIntensity: 0.22
        });

        const sign = new THREE.Mesh(new THREE.BoxGeometry(3.55, 1.18, 0.08), material);
        sign.castShadow = true;
        sign.receiveShadow = true;

        const signGroup = new THREE.Group();
        signGroup.add(sign);

        const light = new THREE.PointLight(accentColor, 1.25, 9, 2);
        light.position.set(0, 0.18, 1);
        signGroup.add(light);

        const frame = new THREE.Mesh(
            new THREE.BoxGeometry(3.72, 1.32, 0.05),
            new THREE.MeshStandardMaterial({ color: 0x121212, roughness: 0.9, metalness: 0.05 })
        );
        frame.position.set(0, 0, -0.07);
        signGroup.add(frame);

        return signGroup;
    }

    function wrapPanelText(ctx, text, maxWidth, maxLines) {
        const words = String(text || '').split(/\s+/).filter(Boolean);
        const lines = [];
        let line = '';
        words.forEach((word) => {
            const testLine = line ? line + ' ' + word : word;
            if (ctx.measureText(testLine).width > maxWidth && line) {
                lines.push(line);
                line = word;
            } else {
                line = testLine;
            }
        });
        if (line) lines.push(line);
        if (lines.length > maxLines) {
            lines.length = maxLines;
            lines[maxLines - 1] = lines[maxLines - 1].replace(/\s+$/, '') + '...';
        }
        return lines;
    }

    function createDoorInfoPanel(info, accentColor) {
        const canvas = document.createElement('canvas');
        canvas.width = 900;
        canvas.height = 760;
        const ctx = canvas.getContext('2d');
        const accent = '#' + new THREE.Color(accentColor).getHexString();

        const bg = ctx.createLinearGradient(0, 0, 0, canvas.height);
        bg.addColorStop(0, '#10100d');
        bg.addColorStop(0.55, '#070908');
        bg.addColorStop(1, '#020303');
        ctx.fillStyle = bg;
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        const glow = ctx.createRadialGradient(690, 110, 16, 690, 110, 420);
        glow.addColorStop(0, accent + '66');
        glow.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = glow;
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        ctx.fillStyle = 'rgba(255,255,255,0.045)';
        ctx.fillRect(40, 40, canvas.width - 80, canvas.height - 80);
        ctx.strokeStyle = '#d4af37';
        ctx.lineWidth = 10;
        ctx.strokeRect(34, 34, canvas.width - 68, canvas.height - 68);
        ctx.strokeStyle = accent;
        ctx.lineWidth = 4;
        ctx.strokeRect(58, 58, canvas.width - 116, canvas.height - 116);

        ctx.textAlign = 'left';
        ctx.shadowColor = accent + '99';
        ctx.shadowBlur = 18;
        ctx.fillStyle = '#fff3cc';
        ctx.font = '800 54px Segoe UI, Arial';
        ctx.fillText(info.title, 86, 125);
        ctx.shadowBlur = 0;

        ctx.fillStyle = accent;
        ctx.font = '800 28px Segoe UI, Arial';
        ctx.fillText(info.range, 88, 172);

        ctx.fillStyle = '#f4ead2';
        ctx.font = '34px Segoe UI, Arial';
        let y = 245;
        wrapPanelText(ctx, info.summary, 720, 3).forEach((line) => {
            ctx.fillText(line, 88, y);
            y += 44;
        });

        y += 18;
        ctx.font = '800 24px Segoe UI, Arial';
        ctx.fillStyle = '#d4af37';
        ctx.fillText('O QUE VAIS ENCONTRAR', 88, y);
        y += 48;

        ctx.font = '30px Segoe UI, Arial';
        info.points.forEach((point) => {
            ctx.fillStyle = accent;
            ctx.beginPath();
            ctx.arc(96, y - 10, 7, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = '#f7f2e4';
            wrapPanelText(ctx, point, 680, 2).forEach((line) => {
                ctx.fillText(line, 124, y);
                y += 38;
            });
            y += 14;
        });

        ctx.fillStyle = 'rgba(0,0,0,0.55)';
        ctx.fillRect(70, canvas.height - 118, canvas.width - 140, 58);
        ctx.strokeStyle = 'rgba(212,175,55,0.65)';
        ctx.lineWidth = 3;
        ctx.strokeRect(70, canvas.height - 118, canvas.width - 140, 58);
        ctx.textAlign = 'center';
        ctx.fillStyle = '#fff7d8';
        ctx.font = '800 25px Segoe UI, Arial';
        ctx.fillText('APROXIMA-TE DA PORTA PARA ENTRAR', canvas.width / 2, canvas.height - 80);

        const texture = new THREE.CanvasTexture(canvas);
        texture.colorSpace = THREE.SRGBColorSpace;

        const panelGroup = new THREE.Group();
        const rim = new THREE.Mesh(
            new THREE.BoxGeometry(3.68, 3.22, 0.04),
            new THREE.MeshStandardMaterial({ color: 0xd4af37, roughness: 0.24, metalness: 0.92 })
        );
        rim.position.z = -0.08;
        panelGroup.add(rim);

        const back = new THREE.Mesh(
            new THREE.BoxGeometry(3.55, 3.1, 0.08),
            new THREE.MeshStandardMaterial({ color: 0x090909, roughness: 0.82, metalness: 0.12 })
        );
        back.position.z = -0.045;
        panelGroup.add(back);

        const face = new THREE.Mesh(
            new THREE.PlaneGeometry(3.38, 2.86),
            new THREE.MeshStandardMaterial({
                map: texture,
                roughness: 0.34,
                metalness: 0.18,
                emissive: new THREE.Color(accentColor),
                emissiveIntensity: 0.07
            })
        );
        face.position.z = 0.01;
        panelGroup.add(face);

        const panelLight = new THREE.PointLight(accentColor, 0.55, 5, 2);
        panelLight.position.set(0, 0.1, 0.65);
        panelGroup.add(panelLight);

        return panelGroup;
    }

    function createDoor(x, z, rotation, lightColor, title, range, info = null, infoSide = 1) {
        const group = new THREE.Group();

        const frame = new THREE.Mesh(
            new THREE.BoxGeometry(5.4, 6.4, 0.58),
            new THREE.MeshPhysicalMaterial({
                color: 0x060606,
                roughness: 0.9,
                metalness: 0.15,
                clearcoat: 0.06,
                clearcoatRoughness: 0.5
            })
        );
        frame.position.y = 3.2;
        group.add(frame);

        const goldBorder = new THREE.Mesh(
            new THREE.BoxGeometry(4.4, 5.4, 0.08),
            new THREE.MeshStandardMaterial({
                color: 0xd4af37,
                metalness: 0.96,
                roughness: 0.18
            })
        );
        goldBorder.position.set(0, 3.2, 0.29);
        group.add(goldBorder);

        const innerBorder = new THREE.Mesh(
            new THREE.BoxGeometry(4.08, 5.08, 0.05),
            new THREE.MeshStandardMaterial({
                color: 0x101010,
                roughness: 0.92,
                metalness: 0.04
            })
        );
        innerBorder.position.set(0, 3.2, 0.34);
        group.add(innerBorder);

    const portalMaterial = new THREE.MeshStandardMaterial({
        color: 0x000000,
        emissive: new THREE.Color(0x111111),
        emissiveIntensity: 0.1,
        roughness: 0.28,
        metalness: 0.08,
        envMapIntensity: 0.9
    });

        const portalPlane = new THREE.Mesh(new THREE.PlaneGeometry(3.82, 4.82), portalMaterial);
        portalPlane.position.set(0, 3.2, 0.37);
        group.add(portalPlane);

        const wallGlow = new THREE.Mesh(
            new THREE.PlaneGeometry(4.6, 5.7),
            new THREE.MeshBasicMaterial({
                color: lightColor,
                transparent: true,
                opacity: 0.12,
                depthWrite: false
            })
        );
        wallGlow.position.set(0, 3.2, 0.14);
        group.add(wallGlow);

        const mainLight = new THREE.PointLight(lightColor, 1.8, 12, 2);
        mainLight.position.set(0, 3.2, 1.25);
        group.add(mainLight);

        const fillLight = new THREE.PointLight(lightColor, 0.7, 8, 2);
        fillLight.position.set(0, 4.0, 0.3);
        group.add(fillLight);

        const sign = createDoorSign(title, range, lightColor);
        sign.position.set(0, 3.2, 0.47);
        group.add(sign);

        if (info) {
            const infoPanel = createDoorInfoPanel(info, lightColor);
            infoPanel.position.set(infoSide * 4.55, 3.2, 0.42);
            group.add(infoPanel);
        }

        group.position.set(x, 0, z);
        group.rotation.y = rotation;
        scene.add(group);
        return group;
    }

    createDoor(
        -13.7,
        2.5,
        -4.5,
        0xff8c00,
        'TRIÁSSICO',
        '252–201 Ma'
    );

    createDoor(
        0,
        16.9,
        3.1,
        0x2fbf77,
        'JURÁSSICO',
        '201–145 Ma'
    );

    createDoor(
        13.7,
        2.5,
        -1.8,
        0x9b2433,
        'CRETÁCICO',
        '145–66 Ma'
    );

    function placeDoorSidePanel(doorX, doorZ, rotation, side, accentColor, info) {
        const panel = createDoorInfoPanel(info, accentColor);
        const sideOffset = side * 4.55;
        const frontOffset = 0.42;
        panel.position.set(
            doorX + Math.cos(rotation) * sideOffset + Math.sin(rotation) * frontOffset,
            3.2,
            doorZ - Math.sin(rotation) * sideOffset + Math.cos(rotation) * frontOffset
        );
        panel.rotation.y = rotation;
        scene.add(panel);
        return panel;
    }

    placeDoorSidePanel(-13.5, 5, 1.8, -1, 0xff8c00, {
        title: 'Antes dos gigantes',
        range: 'Triassico | 252-201 Ma',
        summary: 'Entra na origem dos primeiros dinossauros, quando a Pangeia dominava o planeta.',
        points: [
            'Primeiros dinossauros e repteis ancestrais',
            'Ambientes quentes, secos e em transformacao',
            'Ponto de partida recomendado do percurso'
        ]
    });

    placeDoorSidePanel(1, 17.7, 3.4, -1, 0x2fbf77, {
        title: 'Era dos colossos',
        range: 'Jurassico | 201-145 Ma',
        summary: 'Explora a expansao dos grandes sauropodes, predadores e ecossistemas luxuriantes.',
        points: [
            'Sauropodes gigantes e predadores emblematicos',
            'Fosseis, quadros e tablet interativo',
            'Observa os paineis antes de seguir para a sala'
        ]
    });

    placeDoorSidePanel(11.8, 12, -1.8, -1, 0x9b2433, {
        title: 'Ultimo capitulo',
        range: 'Cretacico | 145-66 Ma',
        summary: 'Descobre o auge da diversidade dos dinossauros e o evento que encerrou a sua era.',
        points: [
            'Tiranossauros, ceratopsideos e novas plantas',
            'Mares, continentes separados e clima variavel',
            'Termina aqui a linha temporal do museu'
        ]
    });

    
    function createBannerSign(x, y, z, rotY, imagePath, label) {
        const group = new THREE.Group();

        
        textureLoader.load(imagePath, (texture) => {
            texture.colorSpace = THREE.SRGBColorSpace;
            texture.anisotropy = renderer.capabilities.getMaxAnisotropy ? renderer.capabilities.getMaxAnisotropy() : 1;

            const aspect = texture.image.width / texture.image.height;
            
            const maxHeight = 3.8;
            const maxWidth = 3.0;
            let width = maxWidth;
            let height = width / aspect;
            if (height > maxHeight) {
                height = maxHeight;
                width = height * aspect;
            }

            
            const bannerMat = new THREE.MeshStandardMaterial({
                map: texture,
                emissiveMap: texture,
                emissive: new THREE.Color(0x333333),
                emissiveIntensity: 0.2,
                roughness: 0.25,
                metalness: 0.05,
                side: THREE.DoubleSide
            });
            const banner = new THREE.Mesh(new THREE.PlaneGeometry(width, height), bannerMat);
            banner.position.z = 0.06;
            group.add(banner);

            
            const frameMat = new THREE.MeshStandardMaterial({
                color: 0xd4af37,
                metalness: 0.9,
                roughness: 0.2
            });
            const frame = new THREE.Mesh(
                new THREE.BoxGeometry(width + 0.15, height + 0.15, 0.1),
                frameMat
            );
            group.add(frame);

            
            const backMat = new THREE.MeshStandardMaterial({
                color: 0x0a0a0a,
                roughness: 0.9,
                metalness: 0.05
            });
            const back = new THREE.Mesh(
                new THREE.BoxGeometry(width + 0.1, height + 0.1, 0.05),
                backMat
            );
            back.position.z = -0.05;
            group.add(back);
        });

        
        const poleMat = new THREE.MeshStandardMaterial({
            color: 0x1a1a1a,
            metalness: 0.7,
            roughness: 0.3
        });
        const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.09, 1.6, 8), poleMat);
        pole.position.y = -1.8;
        group.add(pole);

        
        const baseMat = new THREE.MeshStandardMaterial({
            color: 0x222222,
            metalness: 0.6,
            roughness: 0.4
        });
        const base = new THREE.Mesh(new THREE.CylinderGeometry(0.3, 0.35, 0.12, 12), baseMat);
        base.position.y = -2.6;
        group.add(base);

        
        const spotLight = new THREE.SpotLight(0xffffff, 0.8, 6, Math.PI / 4, 0.5, 1.5);
        spotLight.position.set(0, 1.5, 0.8);
        spotLight.target.position.set(0, 0, 0);
        group.add(spotLight);
        group.add(spotLight.target);

        group.position.set(x, y, z);
        group.rotation.y = rotY;
        scene.add(group);
        return group;
    }


    
    function createEraLabel(x, z, text, color, rotation) {
        const canvas = document.createElement('canvas');
        canvas.width = 512;
        canvas.height = 128;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = 'rgba(0,0,0,0.7)';
        ctx.roundRect(0, 0, canvas.width, canvas.height, 16);
        ctx.fill();
        ctx.strokeStyle = color;
        ctx.lineWidth = 4;
        ctx.roundRect(0, 0, canvas.width, canvas.height, 16);
        ctx.stroke();
        ctx.fillStyle = '#ffffff';
        ctx.textAlign = 'center';
        ctx.font = 'bold 40px Segoe UI, Arial';
        ctx.fillText('▶ ' + text, canvas.width / 2, canvas.height / 2 + 14);
        const texture = new THREE.CanvasTexture(canvas);
        texture.colorSpace = THREE.SRGBColorSpace;
        const label = new THREE.Mesh(
            new THREE.PlaneGeometry(2.5, 0.6),
            new THREE.MeshBasicMaterial({ map: texture, transparent: true, depthWrite: false })
        );
        label.position.set(x, 0.05, z);
        label.rotation.y = rotation;
        label.rotation.x = -Math.PI / 2;
        scene.add(label);
    }

    
    createEraLabel(-13.7, 0.8, 'Sala TRIÁSICO', '#ff8c00', -0.5);
    
    createEraLabel(0, 16.2, 'Sala JURÁSSICO', '#2fbf77', 3.1);
    
    createEraLabel(13.7, 0.8, 'Sala CRETÁCICO', '#9b2433', 0.5);

    
    const particleGeometry = new THREE.BufferGeometry();
    const particleCount = 1200;
    const positions = [];
    const sizes = [];

    for (let i = 0; i < particleCount; i++) {
        positions.push(
            (Math.random() - 0.5) * 50,
            Math.random() * 8,
            (Math.random() - 0.5) * 50
        );
        sizes.push(Math.random() * 0.05 + 0.02);
    }

    particleGeometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    particleGeometry.setAttribute('size', new THREE.Float32BufferAttribute(sizes, 1));

    const particleMaterial = new THREE.PointsMaterial({
        color: 0xffffff,
        size: 0.04,
        sizeAttenuation: true,
        transparent: true,
        opacity: 0.6
    });

    const particles = new THREE.Points(particleGeometry, particleMaterial);
    scene.add(particles);

    
    const interactiveObjects = [];

    function registerInteractiveObject(obj, data) {
        obj.userData = {
            ...data,
            isInteractiveRoot: true
        };
        interactiveObjects.push(obj);
        return obj;
    }

    function createInfoPlaque(x, y, z, rotY, title, desc, image) {
        const plaque = new THREE.Mesh(
            new THREE.BoxGeometry(1.5, 1, 0.1),
            new THREE.MeshStandardMaterial({
                color: 0x2a2a2a,
                emissive: 0x0a0a0a,
                roughness: 0.7,
                metalness: 0.3
            })
        );
        plaque.position.set(x, y, z);
        plaque.rotation.y = rotY;
        plaque.name = title;
        plaque.castShadow = true;

        registerInteractiveObject(plaque, {
            tipo: "cuadro",
            desc: desc,
            image: image
        });

        scene.add(plaque);
        return plaque;
    }

    
    const blocker = document.getElementById("blocker");
    const pauseMenu = document.getElementById("pause-menu");
    const btnResume = document.getElementById("btn-resume");
    const btnDashboard = document.getElementById("btn-dashboard");

    const controls = new PointerLockControls(camera, document.body);

    let lastUserUnlockTime = 0;
    const POINTERLOCK_COOLDOWN = 1;

    function showPauseMenu() {
        pauseMenu.style.display = "flex";
    }

    function hidePauseMenu() {
        pauseMenu.style.display = "none";
    }


    function canRequestPointerLock() {
        const now = performance.now();
        return (now - lastUserUnlockTime) > POINTERLOCK_COOLDOWN;
    }

    function requestGamePointerLock() {
        if (!canRequestPointerLock()) {
            console.warn("Pointer lock: aguarda um segundo antes de voltar a entrar.");
            return;
        }
        controls.lock();
    }

    function enterGame() {
        hidePauseMenu();
        blocker.style.display = "none";
        requestGamePointerLock();
    }

    
    blocker.addEventListener('click', () => {
        enterGame();
    });


    controls.addEventListener('lock', () => {
        blocker.style.display = "none";
        hidePauseMenu();
    });
    controls.addEventListener('unlock', () => {
        if (Date.now() - lastUserUnlockTime < POINTERLOCK_COOLDOWN) {
            return;
        }
        showPauseMenu();
    });
    
    document.addEventListener('pointerlockchange', () => {
    const locked = document.pointerLockElement === document.body;
        if (locked) {
            blocker.style.display = "none";
            hidePauseMenu();
        } else {
            lastUserUnlockTime = performance.now();
            if (!blocker.style.display || blocker.style.display === "none") {
                showPauseMenu();
            }
        }
    });

    if (btnResume) {
        btnResume.addEventListener("click", () => {
            enterGame();
        });
    }

    if (btnDashboard) {
        btnDashboard.addEventListener("click", () => {
            window.open("meu_tempo.php", "_blank");
        });
    }

    
    const mini = document.getElementById("minimap");
    const ctx = mini.getContext("2d");
    const minimapDirection = new THREE.Vector3();

    function drawMinimap() {
        ctx.fillStyle = "#0a0a0a";
        ctx.fillRect(0, 0, 320, 320);

        ctx.strokeStyle = "#ffd700";
        ctx.lineWidth = 2;
        ctx.strokeRect(0, 0, 320, 320);

        const scale = 4;
        const px = 160 + camera.position.x * scale;
        const pz = 160 + camera.position.z * scale;

        camera.getWorldDirection(minimapDirection);
        const angle = Math.atan2(minimapDirection.x, minimapDirection.z);

        ctx.save();
        ctx.translate(px, pz);
        ctx.rotate(-angle);
        ctx.fillStyle = "#ffd700";
        ctx.beginPath();
        ctx.moveTo(0, -8);
        ctx.lineTo(-5, 5);
        ctx.lineTo(5, 5);
        ctx.closePath();
        ctx.fill();
        ctx.restore();
    }

    
    const keys = {};

    window.addEventListener('keydown', (e) => {
        keys[e.code] = true;
        if (e.code === "KeyR") {
            camera.position.set(0, 3, 10);
        }
        if (e.code === "KeyM") {
            toggleMusic();
        }
    });
    window.addEventListener('keyup', (e) => {
        keys[e.code] = false;
    });

    

    const listener = new THREE.AudioListener();
    camera.add(listener);
    const sound = new THREE.Audio(listener);
    const audioLoader = new THREE.AudioLoader();
    let musicLoaded = false;
    let musicMuted = false;
    let audioContext = null;
    function initAudio() {
        if (audioContext) return;
        audioContext = listener.context;
        if (audioContext.state === 'suspended') {
            audioContext.resume();
        }
        audioLoader.load('./audio/AudioSala.mp3', buffer => {
            sound.setBuffer(buffer);
            sound.setLoop(true);
            sound.setVolume(0.3);
            sound.play();
            musicLoaded = true;
        });
    }
    document.addEventListener('click', initAudio, { once: true });
    function toggleMusic() {
        if (!musicLoaded) return;
        musicMuted = !musicMuted;
        if (musicMuted) sound.pause();
        else sound.play();
    }

    
    
    const raycaster = new THREE.Raycaster();
    const infoPanel = document.getElementById("info-panel");
    const detailPanel = document.getElementById("detail-panel");
    const detailTitle = document.getElementById("detail-title");
    const detailImg = document.getElementById("detail-image");
    const detailText = document.getElementById("detail-text");
    const hoverIcon = document.getElementById("hover-icon");
    const detailMoreBtn = document.getElementById("detail-more");
    const detailCloseBtn = document.getElementById("detail-close");

    let hoveredObject = null;
    let hoverTime = 0;
    const AUTO_READ_TIME = 1.5;
    let lastRaycastTime = 0;
    const RAYCAST_INTERVAL = 100;

    function getInteractiveRoot(obj) {
        let current = obj;
        while (current && !current.userData?.isInteractiveRoot) {
            current = current.parent;
        }
        return current || obj;
    }

    function openDetailFromObject(obj) {
        const root = getInteractiveRoot(obj);
        if (!root.userData || root.userData.tipo !== "cuadro") return;

        detailTitle.textContent = root.name || "";
        detailText.textContent = root.userData.desc || "";

        if (root.userData.image) {
            detailImg.src = root.userData.image;
            detailImg.style.display = "block";
        } else {
            detailImg.style.display = "none";
        }

        detailPanel.style.display = "block";
    }

    detailCloseBtn.onclick = () => {
        detailPanel.style.display = "none";
    };

    function showHoverInfo(obj) {
        document.getElementById("crosshair").classList.add("hovering");
        const root = getInteractiveRoot(obj);
        if (!root.userData) return;

        infoPanel.style.opacity = 1;
        document.getElementById("dino-name").innerText = root.name || "";
        document.getElementById("dino-desc").innerText = root.userData.desc || "";

        if (root.userData.tipo === "cuadro") {
            const pos = new THREE.Vector3();
            root.getWorldPosition(pos);
            pos.project(camera);

            const x = (pos.x * 0.5 + 0.5) * innerWidth;
            const y = (-pos.y * 0.5 + 0.5) * innerHeight;

            hoverIcon.style.left = `${x - 11}px`;
            hoverIcon.style.top = `${y - 11}px`;
            hoverIcon.style.display = "flex";

            if (hoveredObject !== root) {
                hoveredObject = root;
                hoverTime = 0;
            }
        } else {
            hoverIcon.style.display = "none";
        }
    }

    function hideHoverInfo() {
        document.getElementById("crosshair").classList.remove("hovering");
        infoPanel.style.opacity = 0;
        hoverIcon.style.display = "none";
        hoveredObject = null;
        hoverTime = 0;
    }

    
    const tourTriasico = [
        {
            pos: new THREE.Vector3(0, 2, 8),
            lookAt: new THREE.Vector3(0, 3, 9.7)
        }
    ];

    let currentTourIndex = 0;
    let tourActive = false;

    function goToTourPoint(i) {
        if (i < 0 || i >= tourTriasico.length) {
            tourActive = false;
            return;
        }
        tourActive = true;
        currentTourIndex = i;

        const point = tourTriasico[i];
        camera.position.copy(point.pos);
        camera.lookAt(point.lookAt);
    }

    document.getElementById("btn-tour-triasico")
        .addEventListener("click", () => {
            goToTourPoint(0);
        });

    

    const portalTriasicoBox = {
        xMin: -15.5, xMax: -12.5,
        yMin: 0.5,   yMax: 6,
        zMin: -0.5,  zMax: 5.5
    };
    const portalJurasicoBox = {
        xMin: -3.5, xMax: 3.5,
        yMin: 0.5,  yMax: 6,
        zMin: 14.5, zMax: 19.5
    };
    const portalCretacicoBox = {
        xMin: 12.5, xMax: 15.5,
        yMin: 0.5,  yMax: 6,
        zMin: -0.5, zMax: 5.5
    };

    
    const playerRadius = 0.6; 

    function distancePointToSegment(px, pz, x1, z1, x2, z2) {
        const vx = x2 - x1;
        const vz = z2 - z1;
        const wx = px - x1;
        const wz = pz - z1;

        const c1 = vx * wx + vz * wz;
        if (c1 <= 0) {
            const dx = px - x1;
            const dz = pz - z1;
            return Math.sqrt(dx * dx + dz * dz);
        }

        const c2 = vx * vx + vz * vz;
        if (c2 <= c1) {
            const dx = px - x2;
            const dz = pz - z2;
            return Math.sqrt(dx * dx + dz * dz);
        }

        const t = c1 / c2;
        const projX = x1 + t * vx;
        const projZ = z1 + t * vz;

        const dx = px - projX;
        const dz = pz - projZ;
        return Math.sqrt(dx * dx + dz * dz);
    }

    function pointInPolygon(x, z, vertices) {
        let inside = false;
        for (let i = 0, j = vertices.length - 1; i < vertices.length; j = i++) {
            const xi = vertices[i].x, zi = vertices[i].y;
            const xj = vertices[j].x, zj = vertices[j].y;

            const intersect = ((zi > z) !== (zj > z)) &&
                (x < (xj - xi) * (z - zi) / (zj - zi) + xi);

            if (intersect) inside = !inside;
        }
        return inside;
    }

    function checkCollision(pos) {
        const x = pos.x;
        const z = pos.z;

        
        if (!pointInPolygon(x, z, roomPoints2D)) {
            return true;
        }

        
        for (let i = 0; i < roomPoints2D.length; i++) {
            const p1 = roomPoints2D[i];
            const p2 = roomPoints2D[(i + 1) % roomPoints2D.length];

            const d = distancePointToSegment(x, z, p1.x, p1.y, p2.x, p2.y);
            if (d < playerRadius) {
                return true;
            }
        }

        
        const distCenter = Math.sqrt(x * x + z * z);
        if (distCenter < 5.6) {
            return true;
        }

        return false;
    }

    
    const velocity = new THREE.Vector3();
    const directionVec = new THREE.Vector3();
    const movementRight = new THREE.Vector3();
    const nextPosition = new THREE.Vector3();
    const raycastPointer = new THREE.Vector2();
    const worldUp = new THREE.Vector3(0,1,0);
    const moveDir = new THREE.Vector3();

    function updateMovement() {
        if (!controls || !controls.isLocked) return;

        const speed = 1;

        moveDir.set(0,0,0);
        if (keys['KeyW']) moveDir.z -= 1;
        if (keys['KeyS']) moveDir.z += 1;
        if (keys['KeyA']) moveDir.x -= 1;
        if (keys['KeyD']) moveDir.x += 1;
        if (moveDir.lengthSq() > 0) moveDir.normalize();

        camera.getWorldDirection(directionVec);
        directionVec.y = 0;
        directionVec.normalize();

        movementRight.crossVectors(directionVec, worldUp).negate();

        velocity.set(0, 0, 0);
        if (moveDir.z !== 0) velocity.addScaledVector(directionVec, -moveDir.z * speed);
        if (moveDir.x !== 0) velocity.addScaledVector(movementRight, -moveDir.x * speed);

        nextPosition.copy(camera.position).add(velocity);
        nextPosition.y = 3;

        if (!checkCollision(nextPosition)) {
            camera.position.copy(nextPosition);
        }
    }

    
    const clock = new THREE.Clock();
    let lastFrameTime = 0;
    let frameCount = 0;
    const TARGET_FPS = 60;
    const FRAME_INTERVAL = 1000 / TARGET_FPS;

    function animate(currentTime) {
        requestAnimationFrame(animate);

        if (currentTime - lastFrameTime < FRAME_INTERVAL) return;
        lastFrameTime = currentTime;

        const delta = clock.getDelta();
        updateMovement();

        if (controls && controls.isLocked) {
            if (currentTime - lastRaycastTime > RAYCAST_INTERVAL) {
                lastRaycastTime = currentTime;

                raycaster.setFromCamera(raycastPointer, camera);
                const hits = raycaster.intersectObjects(interactiveObjects, true);

                if (hits.length > 0) {
                    showHoverInfo(hits[0].object);
                } else {
                    hideHoverInfo();
                }
            }

            if (hoveredObject) {
                hoverTime += delta;
                if (hoverTime > AUTO_READ_TIME && detailPanel.style.display === "none") {
                    openDetailFromObject(hoveredObject);
                }
            }

            const cx = camera.position.x;
            const cy = camera.position.y;
            const cz = camera.position.z;
            if (cx > portalTriasicoBox.xMin && cx < portalTriasicoBox.xMax &&
                cy > portalTriasicoBox.yMin && cy < portalTriasicoBox.yMax &&
                cz > portalTriasicoBox.zMin && cz < portalTriasicoBox.zMax) {

                markRoomExit();
                window.location.href = "triasico.php";
                return;
            }

            if (cx > portalJurasicoBox.xMin && cx < portalJurasicoBox.xMax &&
                cy > portalJurasicoBox.yMin && cy < portalJurasicoBox.yMax &&
                cz > portalJurasicoBox.zMin && cz < portalJurasicoBox.zMax) {

                markRoomExit();
                window.location.href = "jurasico.php";
                return;
            }

            if (cx > portalCretacicoBox.xMin && cx < portalCretacicoBox.xMax &&
                cy > portalCretacicoBox.yMin && cy < portalCretacicoBox.yMax &&
                cz > portalCretacicoBox.zMin && cz < portalCretacicoBox.zMax) {

                markRoomExit();
                window.location.href = "cretacico.php";
                return;
            }
        }

        dino.rotation.y += 0.005;

        renderer.render(scene, camera);
        drawMinimap();

        frameCount++;
        if (frameCount % 10 === 0) {
            coordsDiv.innerText =
                "X: " + camera.position.x.toFixed(2) +
                " | Y: " + camera.position.y.toFixed(2) +
                " | Z: " + camera.position.z.toFixed(2);
        }
    }

    animate(0);

    
    addEventListener("mousedown", () => {
        if (controls && controls.isLocked) {
            raycaster.setFromCamera(raycastPointer, camera);
            const hits = raycaster.intersectObjects(interactiveObjects, true);
            if (hits.length > 0) {
                openDetailFromObject(hits[0].object);
            }
        }
    });

    
    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.75));
        renderer.setSize(window.innerWidth, window.innerHeight);
    });

    
    
    window.addEventListener('load', function () {
        const overlay = document.getElementById('loading-overlay-index');
        if (!overlay) return;

        overlay.style.transition = 'opacity 0.5s';

        setTimeout(function () {
            overlay.style.opacity = '0';
            setTimeout(function () {
                overlay.style.display = 'none';
            }, 500);
        }, 1000);
    });

    </script>
        <script>
        (function(){
            const tablet = document.getElementById('tablet-panel');
            const closeBtn = document.getElementById('close-tablet');
            const detailMore = document.getElementById('detail-more');
            const tabletImage = document.getElementById('tablet-image');
            const tabletTitle = document.getElementById('tablet-title');
            const tabletPeriodo = document.getElementById('tablet-periodo');
            const tabletDieta = document.getElementById('tablet-dieta');
            const tabletTamanho = document.getElementById('tablet-tamanho');
            const tabletText = document.getElementById('tablet-text');
            function openTablet(data){
                tabletImage.src = data.image || tabletImage.src;
                tabletTitle.textContent = data.title || '';
                tabletPeriodo.textContent = data.period || '';
                tabletDieta.textContent = data.diet || '';
                tabletTamanho.textContent = data.size || '';
                tabletText.textContent = data.text || '';
                tablet.style.display = 'block';
                tablet.classList.add('open');
                tablet.setAttribute('aria-hidden','false');
            }
            function closeTablet(){
                tablet.style.display = 'none';
                tablet.classList.remove('open');
                tablet.setAttribute('aria-hidden','true');
            }

            if (closeBtn) closeBtn.addEventListener('click', closeTablet);
            if (detailMore) detailMore.addEventListener('click', function(){
                openTablet({
                    image: 'img/Paleoartes/Acro.jfif',
                    title: 'Dilophosaurus',
                    period: 'Jurássico',
                    diet: 'Carnívoro',
                    size: '6 a 7 m',
                    text: 'Térópode ágil com duas cristas no crânio. Viveu há aproximadamente 193 milhões de anos, na América do Norte.'
                });
            });
            document.addEventListener('keydown', (e)=>{ if(e.key==='Escape') closeTablet(); });
        })();
        </script>
</body>
</html>
