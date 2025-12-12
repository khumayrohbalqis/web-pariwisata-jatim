<?php
session_start();

// Jika sudah login, langsung ke kategori.php
if (isset($_SESSION['user'])) {
    header("Location: kategori.php");
    exit();
}

// Simulasi data user di session (tanpa database)
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

$error = "";

// Proses login
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login'])) {
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    foreach ($_SESSION['users'] as $u) {
        if ($u['email'] === $email && $u['password'] === $password) {
            $_SESSION['user'] = $email;
            header("Location: kategori.php");
            exit();
        }
    }
    $error = "Email atau kata sandi salah.";
}

// Proses register
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['register'])) {
    $name = trim($_POST['regName']);
    $email = strtolower(trim($_POST['regEmail']));
    $pwd = $_POST['regPassword'];
    $pwd2 = $_POST['regPassword2'];

    if ($pwd !== $pwd2) {
        $error = "Kata sandi tidak cocok.";
    } elseif (strlen($pwd) < 4) {
        $error = "Kata sandi minimal 4 karakter.";
    } else {
        foreach ($_SESSION['users'] as $u) {
            if ($u['email'] === $email) {
                $error = "Email sudah terdaftar.";
                break;
            }
        }
        if ($error === "") {
            $_SESSION['users'][] = [
                "name" => $name,
                "email" => $email,
                "password" => $pwd
            ];
            $_SESSION['user'] = $email;
            header("Location: kategori.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Masuk - NatureQuest</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{
      --accent:#6f42c1;
      --accent-dark:#59359c;
      --muted:#9aa7b2;
      --bg:#ffffff;
    }
    html,body{height:100%;margin:0;font-family:'Poppins',sans-serif;}
    .login-wrapper{min-height:100vh;display:flex;align-items:stretch;}
    .left-panel{
      flex:1.3;
      background-image:url('img/mount-bromo-wallpaper-preview.jpg');
      background-size:cover;background-position:center;
      position:relative;display:flex;align-items:center;justify-content:flex-start;
      color:#fff;padding-left:6%;
    }
    .left-panel::before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(3,7,18,0.35),rgba(3,7,18,0.55));}
    .quote{
      position:relative;z-index:2;max-width:520px;
      font-size:2rem;font-weight:700;line-height:1.1;padding:2rem 1rem;
      text-shadow:0 8px 24px rgba(3,7,18,0.45);
    }
    .right-panel{
      flex:1;
      background:var(--bg);
      display:flex;align-items:center;justify-content:center;
      padding:50px 40px;
      box-shadow:-8px 0 30px rgba(15,23,42,0.06);
    }
    .card-login{width:100%;max-width:360px;border:0;background:transparent;}
    .login-icon{width:84px;height:84px;margin:0 auto 12px;display:block;}
    .title{text-align:center;font-size:1.8rem;font-weight:700;margin-bottom:8px;color:#0f1724;}
    .form-control{
      border-radius:999px;background:#f4f6f8;border:0;padding:12px 18px;font-size:0.95rem;
      box-shadow:none;height:48px;
    }
    .form-control:focus{box-shadow:0 6px 18px rgba(111,66,193,0.15);outline:none;border:0;}
    .btn-primary-pill{
      width:100%;border-radius:999px;
      background:linear-gradient(90deg,var(--accent),var(--accent-dark));
      border:0;padding:12px 16px;font-weight:700;
      box-shadow:0 8px 20px rgba(111,66,193,0.15);
    }
    .small-muted{text-align:center;color:var(--muted);font-size:0.85rem;margin-top:12px}
    .toggle-link{display:block;text-align:center;margin-top:10px;color:var(--accent);cursor:pointer}
    .error{color:#c02626;font-size:0.9rem;margin-top:8px;text-align:center}
    .hidden{display:none;}
  </style>
</head>
<body>
  <div class="login-wrapper">
    <div class="left-panel">
      <div class="quote">
        “Gak perlu bingung rencanain<br>liburan kamu — biar NatureQuest yang bantu.”
      </div>
    </div>

    <div class="right-panel">
      <div class="card-login">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="icon" class="login-icon">
        <div class="title" id="formTitle">Masuk</div>

        <?php if ($error): ?>
          <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Form Login -->
        <form method="POST" id="loginForm">
          <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
          <input type="password" name="password" class="form-control mb-2" placeholder="Kata sandi" required>
          <button class="btn btn-primary btn-primary-pill mt-3" type="submit" name="login">MASUK</button>
          <p class="small-muted mt-3">Belum punya akun?
            <span class="toggle-link" id="showRegister">Buat akun di sini</span>
          </p>
        </form>

        <!-- Form Register -->
        <form method="POST" id="registerForm" class="hidden">
          <input type="text" name="regName" class="form-control mb-3" placeholder="Nama lengkap" required>
          <input type="email" name="regEmail" class="form-control mb-3" placeholder="Email" required>
          <input type="password" name="regPassword" class="form-control mb-2" placeholder="Kata sandi" required>
          <input type="password" name="regPassword2" class="form-control mb-2" placeholder="Ulangi kata sandi" required>
          <button class="btn btn-primary btn-primary-pill mt-3" type="submit" name="register">DAFTAR</button>
          <p class="small-muted mt-3">Sudah punya akun?
            <span class="toggle-link" id="showLogin">Masuk di sini</span>
          </p>
        </form>
      </div>
    </div>
  </div>

  <script>
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const showRegister = document.getElementById('showRegister');
    const showLogin = document.getElementById('showLogin');
    const formTitle = document.getElementById('formTitle');

    showRegister.addEventListener('click', () => {
      loginForm.classList.add('hidden');
      registerForm.classList.remove('hidden');
      formTitle.textContent = 'Buat Akun';
    });

    showLogin.addEventListener('click', () => {
      registerForm.classList.add('hidden');
      loginForm.classList.remove('hidden');
      formTitle.textContent = 'Masuk';
    });
  </script>
</body>
</html>
 