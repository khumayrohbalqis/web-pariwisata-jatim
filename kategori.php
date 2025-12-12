<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Destinasi - NatureQuest</title>

    <!-- Font & Bootstrap -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Style -->
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .category-btn {
            margin: 0 0.25rem;
            border-radius: 20px;
            border: 1px solid #6f42c1;
            background: #fff;
            color: #6f42c1;
            padding: 0.3rem 1rem;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }

        .category-btn.active, 
        .category-btn:hover {
            background: #6f42c1;
            color: #fff;
        }

        .fav-btn {
            background: none;
            border: none;
            color: #6f42c1;
            font-size: 1.7rem;
            cursor: pointer;
            transition: color 0.2s;
        }

        .fav-btn.favorited {
            color: #e91e63;
        }

        footer {
            background-color: #1e293b;
            color: white;
            text-align: center;
            padding: 1rem 0;
            font-size: 0.95rem;
            margin-top: auto;
        }

        footer a {
            color: #fff;
            text-decoration: underline;
        }

        footer a:hover {
            color: #d1c4e9;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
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
                    <li class="nav-item">
                        <a class="nav-link nav-anim" href="index.php"><span>Beranda</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-anim active" href="kategori.php"><span>Kategori</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-anim" href="favorit.php"><span>Favorit</span></a>
                    </li>
                    <?php if (isset($_SESSION['user'])): ?>
                        <li class="nav-item">
                            <form method="POST" action="">
                                <button type="submit" name="logout" class="btn btn-outline-danger btn-sm">Logout</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link nav-anim" href="login.php"><span>Login</span></a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- PHP Logout -->
    <?php
    if (isset($_POST['logout'])) {
        session_destroy();
        echo "<script>alert('Anda telah logout'); window.location='login.php';</script>";
    }
    ?>

    <!-- Kategori -->
    <main class="container my-5">
        <div class="text-center mb-4">
            <h2 style="font-family:'Poppins',sans-serif;font-weight:700;">Tentukan Pilihan Destinasi Sesuai Keinginanmu</h2>
            <hr style="width:60px;border:2px solid #6f42c1;opacity:0.7;margin:auto;margin-bottom:18px;">
        </div>

        <div class="d-flex justify-content-center mb-4 flex-wrap">
            <button class="category-btn active" data-category="Semua">Semua</button>
            <button class="category-btn" data-category="Gunung">Gunung</button>
            <button class="category-btn" data-category="Pantai">Pantai</button>
            <button class="category-btn" data-category="Taman Nasional">Taman Nasional</button>
            <button class="category-btn" data-category="Air Terjun">Air Terjun</button>
            <button class="category-btn" data-category="Kota">Kota</button>
        </div>

        <div class="row" id="destinasi-list"></div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> NatureQuest. All rights reserved. | <a href="#">Kontak Kami</a></p>
    </footer>

    <!-- Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="main.js"></script>
</body>
</html>
