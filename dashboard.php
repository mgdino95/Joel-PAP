<?php

require __DIR__ . '/config.php';

if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$sql = "
SELECT 
    u.id,
    u.display_name,
    u.email,
    SUM(v.duration_ms) / 1000 AS total_seconds,
    SEC_TO_TIME(SUM(v.duration_ms) / 1000) AS total_time_hhmmss
FROM visit_logs v
LEFT JOIN users u ON v.user_id = u.id
WHERE v.user_id IS NOT NULL
GROUP BY u.id, u.display_name, u.email
ORDER BY total_seconds DESC
LIMIT 10
";

$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Dashboard - Estatísticas Museu</title>
<style>
body{font-family:Segoe UI,sans-serif;background:#111;color:#eee;margin:0;padding:20px;}
table{border-collapse:collapse;width:100%;max-width:900px;background:#222;}
th,td{border:1px solid #444;padding:8px 10px;font-size:14px;}
th{background:#333;}
tr:nth-child(even){background:#1a1a1a;}
h1{margin-bottom:15px;}
</style>
</head>
<body>
<h1>Top 10 utilizadores por tempo total</h1>
<table>
  <tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Tempo total (segundos)</th>
    <th>Tempo total (hh:mm:ss)</th>
  </tr>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['id'] ?? '-') ?></td>
      <td><?= htmlspecialchars($r['display_name'] ?? 'Visitante') ?></td>
      <td><?= htmlspecialchars($r['email'] ?? '-') ?></td>
      <td><?= (int)$r['total_seconds'] ?></td>
      <td><?= htmlspecialchars($r['total_time_hhmmss']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
