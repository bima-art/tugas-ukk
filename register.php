<?php
session_start();
require_once 'db.php';

$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $password2 = $_POST['password2'] ?? '';

  if($name === '') $errors[] = 'Nama wajib diisi';
  if($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid';
  if(strlen($password) < 6) $errors[] = 'Password minimal 6 karakter';
  if($password !== $password2) $errors[] = 'Password dan konfirmasi tidak cocok';

  if(empty($errors)){
    // cek email unik
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->fetch_assoc()){
      $errors[] = 'Email sudah terdaftar';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);

      // ROLE DISET OTOMATIS JADI SISWA
      $role = 'siswa';

      $ins = $mysqli->prepare("INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)");
      $ins->bind_param('ssss', $name, $email, $hash, $role);
      $ins->execute();

      if($ins->affected_rows){
       

        header('Location: login.php');
        exit;
      } else {
        $errors[] = 'Gagal menyimpan user';
      }
    }
  }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <!-- Background Daun -->
    <div class="nature-background">
        <div class="floating-leaf leaf-1"></div>
        <div class="floating-leaf leaf-2"></div>
        <div class="floating-leaf leaf-3"></div>
        <div class="floating-leaf leaf-4"></div>
    </div>

    <div class="login-container">
        <div class="wellness-card">
            <div class="organic-border"></div>

            <div class="mindful-header">
                <div class="zen-logo">
                    <div class="zen-glow"></div>
                    <!-- Logo daun -->
                    <svg width="50" height="50" viewBox="0 0 24 24">
                        <path fill="#4caf50" d="M12 2C8 2 4 6 4 10c0 6 8 12 8 12s8-6 8-12c0-4-4-8-8-8z"/>
                    </svg>
                </div>
                <h1>Register</h1>
                <p>Buat akun baru kamu</p>
            </div>
            <?php if(!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                <?php foreach($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- FORM REGISTER -->
            <form method="post">

                <div class="organic-field">
                    <input type="text" name="name" required placeholder=" ">
                    <label>Nama</label>
                    <span class="growth-indicator"><div class="leaf-sprout"></div></span>
                    <div class="field-nature"></div>
                </div>

                <div class="organic-field">
                    <input type="email" name="email" required placeholder=" ">
                    <label>Email</label>
                    <span class="growth-indicator"><div class="leaf-sprout"></div></span>
                    <div class="field-nature"></div>
                </div>

                <div class="organic-field">
                    <input type="password" name="password" required placeholder=" ">
                    <label>Password</label>
                    <span class="growth-indicator"><div class="leaf-sprout"></div></span>
                    <div class="field-nature"></div>
                </div>

                <div class="organic-field">
                    <input type="password" name="password2" required placeholder=" ">
                    <label>Konfirmasi Password</label>
                    <span class="growth-indicator"><div class="leaf-sprout"></div></span>
                    <div class="field-nature"></div>
                </div>

                <button class="harmony-button">
                    <span class="button-earth"></span>
                    <span class="button-text">Daftar</span>
                    <span class="button-aura"></span>
                </button>
            </form>

            <div class="nurture-signup">
                Sudah punya akun?
                <a href="login.php" class="growth-link">Login</a>
            </div>

        </div>
    </div>

</body>
</html>
