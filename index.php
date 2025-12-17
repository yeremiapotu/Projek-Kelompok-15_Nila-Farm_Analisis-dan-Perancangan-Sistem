<?php
// index.php

session_start();
// Jika pengguna sudah login, alihkan mereka ke dashboard yang sesuai
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/index.php");
        exit();
    } else {
        header("Location: customer/index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nila Farm Tomohon</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('assets/hero-bg.jpeg'); /* Ganti dengan path gambar pertanian/kolam Anda */
            background-size: cover;
            background-position: center;
            height: 80vh;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .product-card {
            transition: transform 0.3s;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        
        <a class="navbar-brand fw-bold" href="index.php">Nila Farm Tomohon</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            
            <ul class="navbar-nav mb-2 mb-lg-0 text-center">
                <li class="nav-item">
                    <a class="nav-link active" href="#tentang">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="#kontak">Kontak</a>
                </li>
                <li>
                    <a class="btn btn-outline-light ms-3" href="auth/login.php">Login</a>
                </li>
            </ul>

        </div>
        
    </div>
</nav>

<!-- <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php"> Nila Farm</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#tentang">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary ms-3" href="auth/login.php">Login / Pesan</a>
                </li>
            </ul>
        </div>
    </div>
</nav> -->

<header class="hero-section">
    <div>
        <h1 class="display-3 fw-bold">Nila Farm</h1>
        <p class="lead mb-4">Pusat Ikan Nila Segar & Berkualitas. Langsung dari Kolam Kami!</p>
        <a href="auth/login.php" class="btn btn-warning btn-lg me-2">Mulai Berbelanja</a>
        <a href="#tentang" class="btn btn-outline-light btn-lg">Pelajari Lebih Lanjut</a>
    </div>
</header>

<section id="tentang" class="container my-5 py-5">
    <div class="row">
        <div class="col-md-6">
            <h2>Tentang Nila Farm</h2>
            <p class="lead">Kami berkomitmen menyediakan ikan nila terbaik yang dibudidayakan secara alami dan berkelanjutan.</p>
            <p>Nila Farm berlokasi di daerah strategis dan menggunakan air bersih yang terjamin mutunya, menghasilkan ikan nila dengan cita rasa unggul dan tekstur daging yang padat. Kualitas dan kesegaran adalah prioritas utama kami untuk Anda.</p>
            <p>Semua produk kami disortir dan diproses pada hari yang sama untuk menjamin kesegaran maksimal saat tiba di tangan pelanggan.</p>
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-center">
            
        </div>
    </div>
</section>

<hr>

<section class="container my-5 py-5 text-center">
    <h2>Mengapa Memilih Ikan Nila dari Kami?</h2>
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card product-card p-3 shadow-sm">
                <h3>Segar Maksimal</h3>
                <p>Ikan dipanen dan dikirim segera. Jaminan kesegaran!</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card product-card p-3 shadow-sm">
                <h3>Kualitas Unggul</h3>
                <p>Dibudidayakan menggunakan pakan terbaik dan air yang terkontrol mutunya.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card product-card p-3 shadow-sm">
                <h3>Harga Terbaik</h3>
                <p>Kami adalah pemasok langsung, sehingga harga lebih kompetitif.</p>
            </div>
        </div>
    </div>
</section>

<hr>

<section id="kontak" class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Hubungi Kami</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <p>Alamat: Jl. SMP Kristen, Paslaten Dua, Tomohon</p>
                <p>WhatsApp: 0811 134 1705</p>
                <p class="mt-4">Siap untuk memesan? <a href="auth/login.php" class="text-primary fw-bold">Login di sini</a>.</p>
            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2025 Kelompok 15 - Universitas Negeri Manado.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>