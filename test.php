<?php
/**
 * test.php — Diagnostic page for Railway deployments
 *
 * Access at /test.php to verify PHP, environment variables, and DB connectivity.
 * Remove or restrict this file before going to production.
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DinoVerse — Diagnostic</title>
    <style>
        body { font-family: monospace; background: #0d1117; color: #c9d1d9; padding: 2rem; margin: 0; }
        h1   { color: #58a6ff; border-bottom: 1px solid #30363d; padding-bottom: .5rem; }
        h2   { color: #79c0ff; margin-top: 2rem; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { text-align: left; padding: .4rem .8rem; border: 1px solid #30363d; }
        th   { background: #161b22; color: #8b949e; }
        .ok  { color: #3fb950; font-weight: bold; }
        .err { color: #f85149; font-weight: bold; }
        .warn{ color: #d29922; font-weight: bold; }
        pre  { background: #161b22; padding: 1rem; border-radius: 6px; overflow-x: auto; }
    </style>
</head>
<body>

<h1>🦕 DinoVerse — Deployment Diagnostic</h1>
<p>Generated at: <strong><?= htmlspecialchars(date('Y-m-d H:i:s T')) ?></strong></p>

<!-- ── 1. PHP Info ─────────────────────────────────────────────────────── -->
<h2>1. PHP Runtime</h2>
<table>
    <tr><th>Key</th><th>Value</th></tr>
    <tr><td>PHP version</td><td><?= htmlspecialchars(PHP_VERSION) ?></td></tr>
    <tr><td>SAPI</td><td><?= htmlspecialchars(PHP_SAPI) ?></td></tr>
    <tr><td>OS</td><td><?= htmlspecialchars(PHP_OS_FAMILY) ?></td></tr>
    <tr><td>display_errors</td><td><?= ini_get('display_errors') ? '<span class="ok">On</span>' : '<span class="warn">Off</span>' ?></td></tr>
    <tr><td>error_reporting</td><td><?= htmlspecialchars((string) ini_get('error_reporting')) ?></td></tr>
    <tr><td>error_log</td><td><?= htmlspecialchars(ini_get('error_log') ?: '(default)') ?></td></tr>
    <tr>
        <td>PDO MySQL extension</td>
        <td>
            <?php if (extension_loaded('pdo_mysql')): ?>
                <span class="ok">Loaded</span>
            <?php else: ?>
                <span class="err">NOT loaded — install php-mysql / php-pdo</span>
            <?php endif; ?>
        </td>
    </tr>
</table>

<!-- ── 2. Environment Variables ───────────────────────────────────────── -->
<h2>2. Database Environment Variables</h2>
<table>
    <tr><th>Variable</th><th>Set?</th><th>Value (password masked)</th></tr>
    <?php
    $dbVars = ['MYSQLHOST', 'MYSQLPORT', 'MYSQLDATABASE', 'MYSQLUSER', 'MYSQLPASSWORD'];
    foreach ($dbVars as $var):
        $val = getenv($var);
        $set = $val !== false && $val !== '';
        $display = !$set
            ? '<span class="err">NOT SET</span>'
            : ($var === 'MYSQLPASSWORD'
                ? '<span class="ok">*** (set, ' . strlen($val) . ' chars)</span>'
                : '<span class="ok">' . htmlspecialchars($val) . '</span>');
    ?>
    <tr>
        <td><?= htmlspecialchars($var) ?></td>
        <td><?= $set ? '<span class="ok">Yes</span>' : '<span class="err">No</span>' ?></td>
        <td><?= $display ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<!-- ── 3. Database Connectivity ───────────────────────────────────────── -->
<h2>3. Database Connectivity</h2>
<?php
$dbHost = getenv('MYSQLHOST')     ?: 'localhost';
$dbPort = getenv('MYSQLPORT')     ?: '3306';
$dbName = getenv('MYSQLDATABASE') ?: 'if0_41859344_museo';
$dbUser = getenv('MYSQLUSER')     ?: 'root';
$dbPass = getenv('MYSQLPASSWORD') ?: '';

$dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";

echo '<table><tr><th>Step</th><th>Result</th></tr>';

// Step 1 — attempt connection
try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_TIMEOUT            => 5,
    ]);
    echo '<tr><td>PDO connect</td><td><span class="ok">OK</span></td></tr>';
} catch (PDOException $e) {
    echo '<tr><td>PDO connect</td><td><span class="err">FAILED: '
        . htmlspecialchars($e->getMessage()) . '</span></td></tr>';
    echo '</table>';
    // Also log to stderr for Railway logs
    file_put_contents('php://stderr', '[test.php] DB connect failed: ' . $e->getMessage() . "\n");
    goto end_of_page;
}

// Step 2 — server version
try {
    $version = $pdo->query('SELECT VERSION() AS v')->fetchColumn();
    echo '<tr><td>MySQL version</td><td><span class="ok">' . htmlspecialchars($version) . '</span></td></tr>';
} catch (PDOException $e) {
    echo '<tr><td>MySQL version</td><td><span class="err">' . htmlspecialchars($e->getMessage()) . '</span></td></tr>';
}

// Step 3 — list tables
try {
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    $tableList = $tables ? implode(', ', array_map('htmlspecialchars', $tables)) : '<span class="warn">No tables found</span>';
    echo '<tr><td>Tables in <em>' . htmlspecialchars($dbName) . '</em></td><td>' . $tableList . '</td></tr>';
} catch (PDOException $e) {
    echo '<tr><td>SHOW TABLES</td><td><span class="err">' . htmlspecialchars($e->getMessage()) . '</span></td></tr>';
}

// Step 4 — users table row count
try {
    $count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    echo '<tr><td>Row count in <em>users</em></td><td><span class="ok">' . (int)$count . ' rows</span></td></tr>';
} catch (PDOException $e) {
    echo '<tr><td>Row count in <em>users</em></td><td><span class="err">' . htmlspecialchars($e->getMessage()) . '</span></td></tr>';
}

echo '</table>';

end_of_page:
?>

<!-- ── 4. Error Log Tail ───────────────────────────────────────────────── -->
<h2>4. Recent PHP Error Log (<code>/tmp/php_errors.log</code>)</h2>
<?php
$logFile = '/tmp/php_errors.log';
if (file_exists($logFile) && is_readable($logFile)) {
    $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $tail  = array_slice($lines, -30); // last 30 lines
    echo '<pre>' . htmlspecialchars(implode("\n", $tail)) . '</pre>';
} else {
    echo '<p class="warn">Log file not found or not readable — no PHP errors have been logged yet.</p>';
}
?>

<!-- ── 5. PDO Error Log Tail ──────────────────────────────────────────── -->
<h2>5. PDO Connection Error Log (<code>/tmp/pdo_errors.log</code>)</h2>
<?php
$pdoLog = '/tmp/pdo_errors.log';
if (file_exists($pdoLog) && is_readable($pdoLog)) {
    $lines = file($pdoLog, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $tail  = array_slice($lines, -20);
    echo '<pre>' . htmlspecialchars(implode("\n", $tail)) . '</pre>';
} else {
    echo '<p class="ok">No PDO connection errors logged — connection is healthy.</p>';
}
?>

<!-- ── 6. Full phpinfo() ───────────────────────────────────────────────── -->
<h2>6. Full phpinfo()</h2>
<details>
    <summary style="cursor:pointer;color:#58a6ff;">Click to expand phpinfo()</summary>
    <?php phpinfo(); ?>
</details>

</body>
</html>
