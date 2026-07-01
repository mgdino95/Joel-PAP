<?php
/**
 * init-db.php
 *
 * Initialises the MySQL database from if0_41859344_museo.sql on first run.
 * Safe to execute multiple times — it checks whether the tables already exist
 * before importing, so it is a no-op on subsequent runs.
 *
 * Environment variables (Railway MySQL plugin names take priority; the generic
 * DB_* names are accepted as fallbacks so both naming conventions work):
 *
 *   MYSQLHOST      / DB_HOST
 *   MYSQLPORT      / DB_PORT
 *   MYSQLDATABASE  / DB_NAME
 *   MYSQLUSER      / DB_USER
 *   MYSQLPASSWORD  / DB_PASSWORD
 */

// ---------------------------------------------------------------------------
// 1. Resolve connection parameters
// ---------------------------------------------------------------------------
$host = getenv('MYSQLHOST')     ?: (getenv('DB_HOST')     ?: 'localhost');
$port = getenv('MYSQLPORT')     ?: (getenv('DB_PORT')     ?: '3306');
$name = getenv('MYSQLDATABASE') ?: (getenv('DB_NAME')     ?: 'if0_41859344_museo');
$user = getenv('MYSQLUSER')     ?: (getenv('DB_USER')     ?: 'root');
$pass = getenv('MYSQLPASSWORD') ?: (getenv('DB_PASSWORD') ?: '');

$sqlFile = __DIR__ . '/if0_41859344_museo.sql';

// ---------------------------------------------------------------------------
// 2. Helper: write a timestamped log line to STDOUT
// ---------------------------------------------------------------------------
function log_msg(string $msg): void
{
    echo '[' . date('Y-m-d H:i:s') . '] init-db: ' . $msg . PHP_EOL;
}

// ---------------------------------------------------------------------------
// 3. Verify the SQL dump exists
// ---------------------------------------------------------------------------
if (!file_exists($sqlFile)) {
    log_msg('ERROR — SQL file not found: ' . $sqlFile);
    exit(1);
}

// ---------------------------------------------------------------------------
// 4. Connect to MySQL (retry up to 30 s to allow the DB container to start)
// ---------------------------------------------------------------------------
$pdo     = null;
$dsn     = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$maxAttempts = 15;          // 15 × 2 s = 30 s maximum wait
$attempt     = 0;

while ($attempt < $maxAttempts) {
    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        log_msg("Connected to MySQL at {$host}:{$port} (database: {$name}).");
        break;
    } catch (PDOException $e) {
        $attempt++;
        log_msg("Connection attempt {$attempt}/{$maxAttempts} failed: " . $e->getMessage());
        if ($attempt >= $maxAttempts) {
            log_msg('ERROR — Could not connect to MySQL after ' . $maxAttempts . ' attempts. Aborting.');
            exit(1);
        }
        sleep(2);
    }
}

// ---------------------------------------------------------------------------
// 5. Idempotency check — skip import if the `users` table already exists
// ---------------------------------------------------------------------------
$stmt   = $pdo->query("SHOW TABLES LIKE 'users'");
$exists = $stmt->fetchColumn();

if ($exists !== false) {
    log_msg("Table 'users' already exists — skipping import. Database is ready.");
    exit(0);
}

// ---------------------------------------------------------------------------
// 6. Read and execute the SQL dump
// ---------------------------------------------------------------------------
log_msg("Table 'users' not found — importing schema from " . basename($sqlFile) . ' …');

$sql = file_get_contents($sqlFile);
if ($sql === false) {
    log_msg('ERROR — Could not read SQL file: ' . $sqlFile);
    exit(1);
}

// Split on statement delimiters (;) while ignoring delimiter characters that
// appear inside string literals or comments.  For a standard phpMyAdmin dump
// (no stored procedures / DELIMITER directives) a simple split on ";\n" is
// reliable and avoids pulling in a full SQL parser.
$statements = array_filter(
    array_map('trim', explode(";\n", $sql)),
    fn(string $s): bool => $s !== ''
);

$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');

$imported = 0;
$errors   = 0;

foreach ($statements as $statement) {
    // Skip pure-comment blocks and empty lines
    if (preg_match('/^(\s*--[^\n]*\n?)*\s*$/', $statement)) {
        continue;
    }

    try {
        $pdo->exec($statement);
        $imported++;
    } catch (PDOException $e) {
        // Duplicate-object errors (1050 table exists, 1060 duplicate column,
        // 1061 duplicate key) are harmless — treat them as warnings.
        $code = (int) $e->getCode();
        if (in_array($code, [1050, 1060, 1061], true)) {
            log_msg("WARNING (skipped duplicate): " . $e->getMessage());
        } else {
            log_msg('ERROR executing statement: ' . $e->getMessage());
            log_msg('Statement was: ' . mb_substr($statement, 0, 200));
            $errors++;
        }
    }
}

$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

// ---------------------------------------------------------------------------
// 7. Report outcome
// ---------------------------------------------------------------------------
if ($errors > 0) {
    log_msg("Import finished with {$errors} error(s) and {$imported} successful statement(s).");
    exit(1);
}

log_msg("Import complete — {$imported} statement(s) executed successfully. Database is ready.");
exit(0);
