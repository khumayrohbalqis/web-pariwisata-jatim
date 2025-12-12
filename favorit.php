<?php
session_start();
include "koneksi.php";

// Jika belum login -> alihkan ke login.php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user'];

// Prepare query dengan pengecekan
$result = $conn->prepare("SELECT * FROM favorit WHERE user_email=?");
if (!$result) {
    die("Query prepare gagal: " . $conn->error);
}

$result->bind_param("s", $user_email);
$result->execute();
$favorit = $result->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Favorit - NatureQuest</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg custom-navbar shadow-sm py-2 bg-white">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php" style="font-family:'Poppins',sans-serif;font-weight:700;font-size:2rem;">
            <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" alt="Logo" width="30" height="30" class="me-2" style="filter:drop-shadow(0 2px 6px rgba(58,63,206,0.18));">
            NatureQuest
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav gap-2 align-items-center">
                <li class="nav-item"><a class="nav-link nav-anim" href="index.php"><span>Beranda</span></a></li>
                <li class="nav-item"><a class="nav-link nav-anim" href="kategori.php"><span>Kategori</span></a></li>
                <li class="nav-item"><a class="nav-link nav-anim active" href="favorit.php"><span>Favorit</span></a></li>
                <li class="nav-item">
                    <form method="POST" action="">
                        <button type="submit" name="logout" class="btn btn-outline-danger btn-sm">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-5">
    <h2 class="text-center mb-4">Destinasi Favorit Anda</h2>
    <div class="row">
        <?php if ($favorit && $favorit->num_rows > 0): ?>
            <?php while($row = $favorit->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <img src="<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['destinasi']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['destinasi']) ?></h5>
                            <p class="card-text text-muted"><?= htmlspecialchars($row['deskripsi']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">Belum ada destinasi favorit. Tambahkan dari halaman kategori!</p>
        <?php endif; ?>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
