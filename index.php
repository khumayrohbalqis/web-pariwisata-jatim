<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NatureQuest - Beranda</title>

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

        .hero-section {
            background-image: url('img/mount-bromo-wallpaper-preview.jpg');
            background-size: cover;
            background-position: center;
            position: relative;
            flex: 1;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-section .overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(30, 41, 59, 0.55);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 2rem;
        }

        .hero-content h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            text-shadow: 0 4px 16px rgba(0,0,0,0.5);
        }

        .hero-content p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 2rem;
            text-shadow: 0 2px 8px rgba(0,0,0,0.4);
        }

        .custom-navbar {
            background-color: #fff;
        }

        .nav-link {
            font-weight: 500;
            color: #333 !important;
            transition: color 0.2s, transform 0.2s;
        }

        .nav-link:hover {
            color: #6f42c1 !important;
            transform: scale(1.05);
        }

        footer {
            background-color: #1e293b;
            color: white;
            text-align: center;
            padding: 1rem 0;
            font-size: 0.95rem;
        }

        footer a {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg custom-navbar shadow-sm py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php" style="font-family:'Poppins',sans-serif;font-weight:700;font-size:2rem;">
                <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" alt="Logo" width="30" height="30" class="me-2">
                NatureQuest
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-2">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kategori.php">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="favorit.php">Favorit</a>
                    </li>
                    <!-- Tidak ada login/logout lagi -->
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="overlay"></div>
        <div class="container hero-content py-5">
            <h1>Jelajahi Keindahan Jawa Timur</h1>
            <p>
                NatureQuest adalah jendela Anda menuju petualangan tak terbatas. 
                Temukan destinasi impian dan jelajahi keindahan yang tersembunyi.
            </p>
            <a href="kategori.php" class="btn btn-primary btn-lg">Mulai Eksplorasi</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> NatureQuest. All rights reserved.</p>
    </footer>

    <!-- Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script sistem favorit (hilang saat browser ditutup) -->
    <script>
        function addToFavorite(id) {
            let favorit = sessionStorage.getItem("fav");
            favorit = favorit ? JSON.parse(favorit) : [];

            if (!favorit.includes(id)) {
                favorit.push(id);
                sessionStorage.setItem("fav", JSON.stringify(favorit));
                alert("Ditambahkan ke favorit (sementara).");
            } else {
                alert("Sudah ada di favorit.");
            }
        }
    </script>
</body>
</html>
