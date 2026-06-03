<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Aplikasi Peminjaman Alat')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background-color: #f5f7fb;
            font-family: Arial, Helvetica, sans-serif;
        }

        .navbar{
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .sidebar{
            min-height: 100vh;
            background: #0d6efd;
            color: white;
            padding-top: 20px;
        }

        .sidebar a{
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: 0.3s;
        }

        .sidebar a:hover{
            background: rgba(255,255,255,0.2);
        }

        .content{
            padding: 20px;
        }

        .card{
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        footer{
            margin-top: 30px;
        }

    </style>

    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">

        <a class="navbar-brand fw-bold" href="/">
            <i class="bi bi-tools"></i>
            Peminjaman Alat
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                @auth

                    <li class="nav-item">
                        <span class="nav-link">
                            Halo, {{ auth()->user()->name }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <a href="/logout" class="nav-link">
                            Logout
                        </a>
                    </li>

                @else

                    <li class="nav-item">
                        <a href="/" class="nav-link">
                            Login
                        </a>
                    </li>

                @endauth

            </ul>

        </div>

    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        @auth
        <div class="col-md-2 sidebar">

            <h5 class="text-center mb-4">
                MENU
            </h5>

            @if(auth()->user()->role == 'admin')

                <a href="/admin/dashboard">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="/admin/alat">
                    <i class="bi bi-box-seam"></i>
                    Data Alat
                </a>

                <a href="/admin/peminjaman">
                    <i class="bi bi-journal-text"></i>
                    Peminjaman
                </a>

            @elseif(auth()->user()->role == 'petugas')

                <a href="/petugas/dashboard">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="/petugas/pengembalian">
                    <i class="bi bi-arrow-repeat"></i>
                    Pengembalian
                </a>

            @elseif(auth()->user()->role == 'peminjam')

                <a href="/peminjaman/dashboard">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="/peminjaman">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Pinjam Alat
                </a>

                <a href="/peminjaman/riwayat">
                    <i class="bi bi-clock-history"></i>
                    Riwayat
                </a>

            @endif

        </div>
        @endif

        <!-- Content -->
        <div class="@auth col-md-10 @else col-md-12 @endauth content">

            @yield('content')

        </div>

    </div>
</div>

<!-- Footer -->
<footer class="bg-white text-center p-3 shadow-sm">
    © 2025 Aplikasi Peminjaman Alat
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>