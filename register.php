<?php
require __DIR__ . '/config.php';

if (!empty($_SESSION['logged_in']) && !empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = false;
$emailValue = '';
$displayNameValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailValue = trim($_POST['email'] ?? '');
    $displayNameValue = trim($_POST['display_name'] ?? '');
    $email = filter_var($emailValue, FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$email) {
        $errors[] = 'Introduz um email válido.';
    }

    if ($displayNameValue === '') {
        $errors[] = 'Introduz o teu nome.';
    } elseif (mb_strlen($displayNameValue) < 2 || mb_strlen($displayNameValue) > 60) {
        $errors[] = 'O nome deve ter entre 2 e 60 caracteres.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'A palavra-passe deve ter pelo menos 8 caracteres.';
    }

    if ($password !== $password2) {
        $errors[] = 'As palavras-passe não coincidem.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = 'Já existe uma conta com esse email.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (email, display_name, password_hash)
                 VALUES (?, ?, ?)'
            );
            $stmt->execute([$email, $displayNameValue, $hash]);

            $success = true;
            $emailValue = '';
            $displayNameValue = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Criar conta - DinoVerse</title>
<link rel="icon" type="image/png" sizes="32x32" href="img/Carga/DinoVerse.png">
<link rel="stylesheet" href="styles/auth.css">
</head>
<body class="auth-page auth-register">
<main class="auth-shell">
  <section class="auth-panel">
    <div class="auth-brand" aria-label="DinoVerse">
      <img src="img/Carga/DinoVerse.png" alt="">
      <div>
        <strong>DINOVERSE</strong>
        <span>Museu Virtual dos Dinossauros</span>
      </div>
    </div>

    <form class="auth-card" method="post" action="register.php" novalidate>
      <p class="auth-kicker">Novo visitante</p>
      <h1>Criar conta</h1>
      <p class="auth-intro">Regista-te para entrar no museu, explorar as salas em 3D e guardar o histórico das tuas visitas.</p>

      <?php foreach ($errors as $error): ?>
        <div class="auth-alert error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endforeach; ?>

      <?php if ($success): ?>
        <div class="auth-alert success" role="status">Conta criada com sucesso. <a href="login.php">Iniciar sessão</a></div>
      <?php endif; ?>

      <div class="auth-field">
        <label for="display_name">Nome <small>2 a 60 caracteres</small></label>
        <input
          type="text"
          name="display_name"
          id="display_name"
          value="<?= htmlspecialchars($displayNameValue, ENT_QUOTES, 'UTF-8') ?>"
          placeholder="O teu nome"
          autocomplete="name"
          minlength="2"
          maxlength="60"
          required
          autofocus
        >
      </div>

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
        >
      </div>

      <div class="auth-field">
        <label for="password">Palavra-passe <small>mínimo 8 caracteres</small></label>
        <input
          type="password"
          name="password"
          id="password"
          placeholder="Cria uma palavra-passe"
          autocomplete="new-password"
          minlength="8"
          required
        >
      </div>

      <div class="auth-field">
        <label for="password2">Confirmar palavra-passe</label>
        <input
          type="password"
          name="password2"
          id="password2"
          placeholder="Repete a palavra-passe"
          autocomplete="new-password"
          minlength="8"
          required
        >
      </div>

      <button class="auth-submit" type="submit">Criar conta</button>
      <p class="auth-switch">Já tens conta? <a href="login.php">Iniciar sessão</a></p>
    </form>
  </section>

  <aside class="auth-side" aria-hidden="true">
    <div class="auth-side-content">
      <h2>O teu bilhete digital</h2>
      <p>Com uma conta, cada visita fica associada ao teu perfil e podes acompanhar o tempo passado em cada sala do DinoVerse.</p>
    </div>
  </aside>
</main>
</body>
</html>
