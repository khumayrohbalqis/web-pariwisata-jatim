<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keluar - NatureQuest</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(120deg, #4346d6, #7144d1);
      font-family: 'Poppins', sans-serif;
      color: #fff;
    }
    .logout-box {
      text-align: center;
      background: rgba(255,255,255,0.1);
      padding: 40px 50px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      backdrop-filter: blur(8px);
      max-width: 380px;
    }
    .logout-box img {
      width: 90px;
      height: 90px;
      margin-bottom: 15px;
      filter: drop-shadow(0 3px 8px rgba(0,0,0,0.3));
    }
    h2 {
      font-weight: 700;
      margin-bottom: 10px;
      color: #fff;
    }
    p {
      font-size: 0.95rem;
      color: #e2e8f0;
      margin-bottom: 25px;
    }
    .btn-primary {
      background: linear-gradient(90deg,#0b5ed7,#0a4fb0);
      border: none;
      border-radius: 999px;
      padding: 10px 28px;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-primary:hover {
      background: linear-gradient(90deg,#0a4fb0,#09408c);
    }
  </style>
</head>
<body>
  <div class="logout-box">
    <img src="https://cdn-icons-png.flaticon.com/512/1828/1828479.png" alt="Logout Icon">
    <h2>Keluar dari Akun</h2>
    <p>Kamu yakin ingin keluar dari <strong>NatureQuest</strong>?</p>
    <button class="btn btn-primary" id="logoutBtn">Ya, Keluar</button>
  </div>

  <script>
    const logoutBtn = document.getElementById('logoutBtn');
    logoutBtn.addEventListener('click', () => {
      // Hapus sesi pengguna dari localStorage
      localStorage.removeItem('currentUser');

      // Redirect kembali ke halaman login
      window.location.href = 'login.html';
    });

    // Jika tidak ada user yang login, langsung arahkan ke login.html
    const currentUser = localStorage.getItem('currentUser');
    if (!currentUser) {
      window.location.href = 'login.html';
    }
  </script>
</body>
</html>
