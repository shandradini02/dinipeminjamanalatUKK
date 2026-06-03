<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Alat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #0d6efd, #6ea8fe);
            color: white;
        }

        .feature-card {
            transition: 0.3s;
            border: none;
            border-radius: 15px;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        footer {
            background: #0d6efd;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            Peminjaman Alat
        </a>

        <a href="/login" class="btn btn-light">
            Login
        </a>
    </div>
</nav>

<!-- Hero -->
<section class="hero text-center">
    <div class="container">

        <h1 class="display-4 fw-bold">
            Sistem Peminjaman Alat
        </h1>

        <p class="lead mt-3">
            Platform untuk mempermudah proses peminjaman alat secara online,
            cepat, aman, dan efisien.
        </p>

        <a href="/login" class="btn btn-light btn-lg mt-4 px-4">
            Mulai Sekarang
        </a>

    </div>
</section>

<!-- Fitur -->
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Fitur Utama</h2>
            <p class="text-muted">
                Kelola peminjaman alat dengan mudah
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card feature-card p-4 text-center h-100">
                    <h4>📦</h4>
                    <h5 class="mt-3">Manajemen Alat</h5>
                    <p class="text-muted">
                        Kelola data alat dengan mudah dan terstruktur.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card p-4 text-center h-100">
                    <h4>📝</h4>
                    <h5 class="mt-3">Peminjaman Online</h5>
                    <p class="text-muted">
                        Ajukan peminjaman alat kapan saja secara online.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card p-4 text-center h-100">
                    <h4>📊</h4>
                    <h5 class="mt-3">Riwayat Peminjaman</h5>
                    <p class="text-muted">
                        Pantau seluruh aktivitas peminjaman dengan detail.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Footer -->
<footer class="text-white text-center py-3">
    © 2025 Peminjaman Alat
</footer>

</body>
</html>