<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Peminjaman Alat</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f4f6f9;
        }

        /* Navbar */
        .navbar{
            background:#007bff;
            color:white;
            padding:15px 25px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar h2{
            font-size:24px;
        }

        .logout-btn{
            text-decoration:none;
            background:#dc3545;
            color:white;
            padding:10px 18px;
            border-radius:8px;
            transition:0.3s;
        }

        .logout-btn:hover{
            background:#bb2d3b;
        }

        /* Container */
        .container{
            padding:30px;
        }

        /* Welcome */
        .welcome-box{
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            margin-bottom:25px;
        }

        .welcome-box h1{
            color:#333;
            margin-bottom:10px;
        }

        .welcome-box p{
            color:#28a745;
            font-size:18px;
        }

        /* Menu Dashboard */
        .menu-container{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
            gap:20px;
        }

        .menu-card{
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            transition:0.3s;
            text-align:center;
        }

        .menu-card:hover{
            transform:translateY(-5px);
        }

        .menu-card h3{
            color:#333;
            margin-bottom:15px;
        }

        .menu-card p{
            color:#666;
            margin-bottom:20px;
        }

        .menu-btn{
            display:inline-block;
            text-decoration:none;
            background:#007bff;
            color:white;
            padding:10px 18px;
            border-radius:8px;
            transition:0.3s;
        }

        .menu-btn:hover{
            background:#0056b3;
        }

        /* Footer */
        footer{
            text-align:center;
            padding:20px;
            margin-top:30px;
            color:#666;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <h2>Aplikasi Peminjaman Alat</h2>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>
    </div>

    <!-- Container -->
    <div class="container">

        <!-- Welcome -->
        <div class="welcome-box">
            <h1>Selamat Datang Admin</h1>
            <p>Login berhasil ke sistem aplikasi peminjaman alat.</p>
        </div>

        <!-- Menu Dashboard -->
        <div class="menu-container">

            <div class="menu-card">
                <h3>Data Alat</h3>
                <p>Kelola semua data alat yang tersedia.</p>
                <a href="#" class="menu-btn">Masuk</a>
            </div>

            <div class="menu-card">
                <h3>Peminjaman</h3>
                <p>Tambah dan kelola data peminjaman alat.</p>
                <a href="#" class="menu-btn">Masuk</a>
            </div>

            <div class="menu-card">
                <h3>Pengembalian</h3>
                <p>Kelola proses pengembalian alat.</p>
                <a href="#" class="menu-btn">Masuk</a>
            </div>

            <div class="menu-card">
                <h3>Laporan</h3>
                <p>Cetak laporan peminjaman dan pengembalian.</p>
                <a href="#" class="menu-btn">Masuk</a>
            </div>

        </div>

    </div>

    <!-- Footer -->
    <footer>
        © 2026 Aplikasi Peminjaman Alat
    </footer>

</body>
</html>