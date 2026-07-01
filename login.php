<?php
require __DIR__ . '/config.php';

if (!empty($_SESSION['logged_in']) && !empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailValue = trim($_POST['email'] ?? '');
    $email = filter_var($emailValue, FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email) {
        $errors[] = 'Introduz um email válido.';
    }

    if ($password === '') {
        $errors[] = 'Introduz a tua palavra-passe.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, display_name, password_hash FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Email ou palavra-passe incorretos.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['display_name'] = $user['display_name'];
            $_SESSION['logged_in'] = true;

            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar sessão - DinoVerse</title>
<link rel="icon" type="image/png" sizes="32x32" href="img/Carga/DinoVerse.png">
<link rel="stylesheet" href="styles/auth.css">
</head>
<body class="auth-page auth-login">
<main class="auth-shell">
  <section class="auth-panel">
    <div class="auth-brand" aria-label="DinoVerse">
      <img src="img/Carga/DinoVerse.png" alt="">
      <div>
        <strong>DINOVERSE</strong>
        <span>Museu Virtual dos Dinossauros</span>
      </div>
    </div>

    <form class="auth-card" method="post" action="login.php" novalidate>
      <p class="auth-kicker">Acesso reservado</p>
      <h1>Iniciar sessão</h1>
      <p class="auth-intro">Entra na tua conta para visitar as salas, consultar o teu tempo de exploração e continuar a experiência no museu.</p>

      <?php foreach ($errors as $error): ?>
        <div class="auth-alert error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endforeach; ?>

      <div class="auth-field">
        <label for="email">Email</label>
        <input
          type="email"
          name="email"
          id="email"
          value="<?= htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8') ?>"
          placeholder="nome@exemplo.com"
          autocomplete="email"
          required
          autofocus
        >
      </div>

      <div class="auth-field">
        <label for="password">Palavra-passe</label>
        <input
          type="password"
          name="password"
          id="password"
          placeholder="A tua palavra-passe"
          autocomplete="current-password"
          required
        >
      </div>

      <button class="auth-submit" type="submit">Entrar no museu</button>
      <p class="auth-switch">Ainda não tens conta? <a href="register.php">Criar conta</a></p>
    </form>
  </section>

  <aside class="auth-side" aria-hidden="true">
    <div class="auth-side-content">
      <h2>Exploração 3D personalizada</h2>
      <p>A sessão guarda o teu acesso às salas Triásico, Jurássico e Cretácico, mantendo as estatísticas de visita associadas à tua conta.</p>
    </div>
  </aside>
</main>
</body>
</html>
