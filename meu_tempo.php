<?php

require __DIR__ . '/config.php';

if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId      = (int)$_SESSION['user_id'];
$displayName = $_SESSION['display_name'] ?? 'Visitante';


$sql = "
SELECT 
    room_id,
    SUM(duration_ms) / 1000 AS total_seconds,
    SEC_TO_TIME(SUM(duration_ms) / 1000) AS total_time_hhmmss,
    COUNT(*) AS num_registros
FROM visit_logs
WHERE user_id = :uid
GROUP BY room_id
";
$stmt = $pdo->prepare($sql);
$stmt->execute([':uid' => $userId]);
$rows = $stmt->fetchAll();


$sqlTotal = "
SELECT 
    SUM(duration_ms) / 1000 AS total_seconds,
    SEC_TO_TIME(SUM(duration_ms) / 1000) AS total_time_hhmmss
FROM visit_logs
WHERE user_id = :uid
";
$stmtTotal = $pdo->prepare($sqlTotal);
$stmtTotal->execute([':uid' => $userId]);
$total = $stmtTotal->fetch();

$totalSeconds = (int)($total['total_seconds'] ?? 0);
$totalHHMMSS  = $total['total_time_hhmmss'] ?? '00:00:00';
$totalMinutes = round($totalSeconds / 60);


$salas = [
    'triasico'  => ['label' => 'Triássico',  'seconds' => 0, 'minutes' => 0.0, 'time' => '00:00:00', 'visitas' => 0],
    'jurassico' => ['label' => 'Jurássico', 'seconds' => 0, 'minutes' => 0.0, 'time' => '00:00:00', 'visitas' => 0],
    'cretacico' => ['label' => 'Cretácico', 'seconds' => 0, 'minutes' => 0.0, 'time' => '00:00:00', 'visitas' => 0],
    'principal' => ['label' => 'Principal', 'seconds' => 0, 'minutes' => 0.0, 'time' => '00:00:00', 'visitas' => 0],
];


foreach ($rows as $r) {
    $roomKey = strtolower((string)$r['room_id']); 

    
    if ($roomKey === 'jurasico') {
        $roomKey = 'jurassico';
    }

    if (isset($salas[$roomKey])) {
        $salas[$roomKey]['seconds'] = (int)$r['total_seconds'];
        $salas[$roomKey]['minutes'] = round((int)$r['total_seconds'] / 60);
        $salas[$roomKey]['time']    = $r['total_time_hhmmss'] ?? '00:00:00';
        $salas[$roomKey]['visitas'] = (int)$r['num_registros'];
    }
}


foreach ($salas as $k => $info) {
    if ($totalSeconds > 0) {
        $salas[$k]['percent'] = round(($info['seconds'] / $totalSeconds) * 100);
    } else {
        $salas[$k]['percent'] = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>O meu tempo no Museu - DINOVERSE</title>
<style>
    :root{
        --gold: #f0c75e;
        --gold-soft: #d8a33d;
        --bg-main: #050506;
        --text-muted: #c3b9a4;
    }
    *{box-sizing:border-box;margin:0;padding:0;}
    body{
        font-family: "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
        background:#050506;
        color:#f5f2e9;
        padding:20px;
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:flex-start;
    }
    .layout{
        width:1240px;
        max-width:100%;
        background:#070707;
        border-radius:18px;
        border:1px solid rgba(255,255,255,0.05);
        padding:24px 32px 24px;
        position:relative;
        overflow:hidden;
        box-shadow:0 30px 60px rgba(0,0,0,0.9);
    }

    .hero-dino{
        position:absolute;

        right:-40px;
        top:-10px;

        width:750px;
        height:180px;

        background-size:contain;

        pointer-events:none;
        z-index:1;
    }

    .hero-icon,
    .hero-time-content{
        position:relative;
        z-index:5;
    }

    
    .hero-top{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        margin-bottom:18px;
    }

    .hero-text h1{
        font-size:34px;
        font-weight:700;
        margin-bottom:6px;
        line-height:1;
    }
    .hero-text h1 span{
        color:#f0c75e;
    }
    .hero-text p{
        color:#cfc7b8;
        font-size:13px;
    }

    .hero-logo{
        display:none;
    }

    .hero-time{
        display:flex;
        align-items:center;
        gap:24px;
        border:1px solid rgba(240,199,94,0.35);
        border-radius:14px;
        padding:18px 26px;
        min-height:150px;
        overflow:hidden;
        margin-bottom:26px;

        background:
            linear-gradient(
                90deg,
                rgba(20,14,8,0.98) 0%,
                rgba(20,14,8,0.90) 25%,
                rgba(20,14,8,0.55) 45%,
                rgba(20,14,8,0.15) 65%,
                rgba(20,14,8,0) 100%
            ),
            url('img/Carga/Trexs_fondo.png');

        background-repeat:no-repeat;
        background-position:right center;

        
        background-size:1150px auto;
    }

.hero-icon,
.hero-time-content{
    position:relative;
    z-index:2;
}

    .hero-icon{
        width:74px;
        height:74px;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:34px;
        color:#fff2c8;
        background: radial-gradient(circle at 30% 0, #ffe9a9 0, #f0b643 45%, #8b4b15 100%);
        border:2px solid rgba(255,220,150,0.95);
        box-shadow:0 0 20px rgba(255,200,100,0.6);
        flex:0 0 auto;
    }

    .hero-time-content{
        position:relative;
        z-index:1;
    }

    .hero-time-label{
        font-size:12px;
        text-transform:uppercase;
        letter-spacing:1.5px;
        color:#f3d39a;
        font-weight:700;
        margin-bottom:4px;
    }

    .hero-time-value{
        font-size:42px;
        font-weight:700;
        line-height:1;
        letter-spacing:1px;
        color:#f7f3ea;
        margin-bottom:6px;
    }

    .hero-time-seconds{
        font-size:13px;
        color:#d8b56b;
    }

    

    .section-title{
        margin-bottom:12px;
        font-size:13px;
        text-transform:uppercase;
        letter-spacing:2px;
        color:#f0d6a0;
        display:flex;
        align-items:center;
        gap:8px;
    }
    .section-title span.icon{
        font-size:18px;
    }

    .room-cards{
        display:flex;
        gap:16px;
        margin-bottom:22px;
    }
    .room-card{
        flex:1 1 0;
        border-radius:18px;
        padding:14px 16px;
        color:#fff;
        position:relative;
        overflow:hidden;
        display:flex;
        flex-direction:column;
        justify-content:space-between;
    }
    .room-card::before{
        content:"";
        position:absolute;
        inset:0;
        background-position:right bottom;
        background-repeat:no-repeat;
        background-size:contain;
        opacity:0.85;
        pointer-events:none;
    }
    .room-inner{
        position:relative;
        z-index:1;
    }
    .room-header{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:10px;
    }
    .room-name{
        font-size:13px;
        font-weight:700;
        text-transform:uppercase;
        letter-spacing:1px;
    }
    .room-icon-circle{
        width:32px;
        height:32px;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:18px;
        color:#fff7ea;
        background:
            radial-gradient(circle at 30% 0, #ffe8b0 0, #f3b54f 40%, #7b3b16 100%);
        border:2px solid rgba(255,230,170,0.9);
        box-shadow:
            0 0 10px rgba(0,0,0,0.8),
            0 0 14px rgba(255,200,120,0.45);
    }
    .room-time{
        font-size:24px;
        font-weight:600;
    }
    .room-percent{
        font-size:12px;
        color:#fce8c0;
        margin-top:4px;
    }
    .room-bar-outer{
        margin-top:10px;
        height:6px;
        border-radius:999px;
        background:rgba(0,0,0,0.45);
        overflow:hidden;
    }
    .room-bar-inner{
        height:100%;
        border-radius:999px;
    }

    .room-triasico{
        background:#3b2410;
        border:1px solid rgba(255,180,100,0.6);
    }
    .room-triasico::before{
        background-image:url('img/Carga/Postosuchus_fondo.png');
        mix-blend-mode:screen;
    }
    .room-triasico .room-bar-inner{
        background:linear-gradient(90deg,#ffb347,#ff8c3b);
    }

    .room-jurassico{
        background:#1f3b21;
        border:1px solid rgba(140,220,160,0.6);
    }
    .room-jurassico::before{
        background-image:url('img/Carga/Brachi_fondo.png');
        mix-blend-mode:screen;
    }
    .room-jurassico .room-bar-inner{
        background:linear-gradient(90deg,#7fffd4,#5adf88);
    }

    .room-cretacico{
        background:#3a1114;
        border:1px solid rgba(255,120,120,0.6);
    }
    .room-cretacico::before{
        background-image:url('img/Carga/Trex_fondo.png');
        mix-blend-mode:screen;
    }
    .room-cretacico .room-bar-inner{
        background:linear-gradient(90deg,#ff6b6b,#ff3b3b);
    }

    

    .table-wrapper{
        margin-top:6px;
        border-radius:14px;
        overflow:hidden;
        border:1px solid rgba(255,255,255,0.06);
        background:#120e0b;
    }
    table{
        border-collapse:collapse;
        width:100%;
        color:#f6efe2;
        font-size:13px;
    }
    th,td{
        padding:10px 16px;
        border-bottom:1px solid rgba(255,255,255,0.06);
    }
    th{
        font-size:12px;
        text-transform:uppercase;
        letter-spacing:1px;
        color:#d7c49b;
        background:rgba(0,0,0,0.5);
    }
    tr:last-child td{
        border-bottom:none;
    }
    tbody tr:nth-child(even){
        background:rgba(0,0,0,0.25);
    }

    .cell-room{
        display:flex;
        align-items:center;
        gap:10px;
    }
    .dot{
        width:9px;
        height:9px;
        border-radius:50%;
    }
    .dot-triasico{background:#ffb347;}
    .dot-jurassico{background:#7fffd4;}
    .dot-cretacico{background:#ff6b6b;}
    .dot-principal{background:#f5e2c0;}

    

    .actions{
        margin-top:16px;
        display:flex;
        gap:12px;
    }
    .btn{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:8px 16px;
        border-radius:999px;
        font-size:13px;
        cursor:pointer;
        border:1px solid rgba(240,199,94,0.85);
        background:transparent;
        color:#f5e4bc;
        text-decoration:none;
    }
    .btn span.icon{
        font-size:14px;
    }

    @media (max-width: 900px){
        body{padding:10px;}
        .layout{padding:16px;}
        .hero-top{flex-direction:column;gap:10px;}
        .hero-logo{align-self:flex-start;}
        .hero-time{background-size:cover;}
        .room-cards{flex-direction:column;}
    }
</style>
</head>
<body>

<div class="layout">

    
    <div class="hero-top">
        <div class="hero-text">
            <h1>Olá, <span><?= htmlspecialchars($displayName) ?></span></h1>
            <p>Aqui podes ver quanto tempo passaste em cada sala do Museu dos Eras 3D.</p>
        </div>
        <img src="img/Carga/DinoVerse.png" alt="DINOVERSE" class="hero-logo">
    </div>

    <div class="hero-time">
        <div class="hero-icon">⏳</div>
        <div class="hero-time-content">
            <div class="hero-time-label">TEMPO TOTAL NO MUSEU</div>
            <div class="hero-time-value"><?= htmlspecialchars($totalHHMMSS) ?></div>
            <div class="hero-time-seconds"><?= $totalMinutes ?> minutos</div>
        </div>

        <div class="hero-dino"></div>

    </div>

    
    <div class="section-title">
        <span class="icon">🦶</span>
        <span>Tempo por sala</span>
    </div>

    <div class="room-cards">

        <div class="room-card room-triasico">
            <div class="room-inner">
                <div class="room-header">
                    <div class="room-name">Sala Triássico</div>
                    <div class="room-icon-circle">⛰️</div>
                </div>
                <div class="room-time"><?= htmlspecialchars($salas['triasico']['time']) ?></div>
                <div class="room-percent"><?= $salas['triasico']['percent'] ?>% do tempo total</div>
                <div class="room-bar-outer">
                    <div class="room-bar-inner" style="width:<?= $salas['triasico']['percent'] ?>%;"></div>
                </div>
            </div>
        </div>

        <div class="room-card room-jurassico">
            <div class="room-inner">
                <div class="room-header">
                    <div class="room-name">Sala Jurássico</div>
                    <div class="room-icon-circle">🌿</div>
                </div>
                <div class="room-time"><?= htmlspecialchars($salas['jurassico']['time']) ?></div>
                <div class="room-percent"><?= $salas['jurassico']['percent'] ?>% do tempo total</div>
                <div class="room-bar-outer">
                    <div class="room-bar-inner" style="width:<?= $salas['jurassico']['percent'] ?>%;"></div>
                </div>
            </div>
        </div>

        <div class="room-card room-cretacico">
            <div class="room-inner">
                <div class="room-header">
                    <div class="room-name">Sala Cretácico</div>
                    <div class="room-icon-circle">☄️</div>
                </div>
                <div class="room-time"><?= htmlspecialchars($salas['cretacico']['time']) ?></div>
                <div class="room-percent"><?= $salas['cretacico']['percent'] ?>% do tempo total</div>
                <div class="room-bar-outer">
                    <div class="room-bar-inner" style="width:<?= $salas['cretacico']['percent'] ?>%;"></div>
                </div>
            </div>
        </div>

    </div>

    
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Sala</th>
                    <th>Número de visitas</th>
                    <th>Tempo total (minutos)</th>
                    <th>Tempo total (hh:mm:ss)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="cell-room">
                        <span class="dot dot-triasico"></span>
                        <span>Triássico</span>
                    </td>
                    <td><?= $salas['triasico']['visitas'] ?></td>
                    <td><?= $salas['triasico']['minutes'] ?></td>
                    <td><?= htmlspecialchars($salas['triasico']['time']) ?></td>
                </tr>
                <tr>
                    <td class="cell-room">
                        <span class="dot dot-jurassico"></span>
                        <span>Jurássico</span>
                    </td>
                    <td><?= $salas['jurassico']['visitas'] ?></td>
                    <td><?= $salas['jurassico']['minutes'] ?></td>
                    <td><?= htmlspecialchars($salas['jurassico']['time']) ?></td>
                </tr>
                <tr>
                    <td class="cell-room">
                        <span class="dot dot-cretacico"></span>
                        <span>Cretácico</span>
                    </td>
                    <td><?= $salas['cretacico']['visitas'] ?></td>
                    <td><?= $salas['cretacico']['minutes'] ?></td>
                    <td><?= htmlspecialchars($salas['cretacico']['time']) ?></td>
                </tr>
                <tr>
                    <td class="cell-room">
                        <span class="dot dot-principal"></span>
                        <span>Principal</span>
                    </td>
                    <td><?= $salas['principal']['visitas'] ?></td>
                    <td><?= $salas['principal']['minutes'] ?></td>
                    <td><?= htmlspecialchars($salas['principal']['time']) ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    
    <div class="actions">
        <button class="btn" id="btn-voltar-museu">
            <span class="icon">↩</span>
            <span>Voltar ao museu</span>
        </button>

        <a href="logout.php" class="btn">
            <span class="icon">⏻</span>
            <span>Terminar sessão</span>
        </a>
    </div>

</div>

<script>
document.getElementById('btn-voltar-museu').addEventListener('click', function () {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        window.location.href = 'index.php';
    }
});
</script>

</body>
</html>