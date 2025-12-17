<?php
session_start();
include('../includes/db_connect.php');

// Cek apakah user adalah Customer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit();
}

$products_sql = "SELECT * FROM products ORDER BY name ASC"; 
$products_result = $conn->query($products_sql);

function truncate_description($text, $limit) {
    if (strlen($text) > $limit) {
        $text = substr($text, 0, $limit);
        $text = substr($text, 0, strrpos($text, ' ')); 
        $text = trim($text) . '...';
    }
    return $text;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Nila Farm - Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .hero-banner {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('../assets/hero-bg.jpeg') no-repeat center center;
            background-size: cover;
            height: 350px; 
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.8);
            margin-bottom: 0;
        }
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 10px;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }
        .product-image {
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .image-placeholder {
            height: 200px;
            background-color: #f8f9fa;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-weight: bold;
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
                <li class="nav-item"><a href="index.php" class="nav-link active" aria-current="page">Home</a></li>
                <li class="nav-item"><a href="orders.php" class="nav-link">Pesanan</a></li>
                <li><a href="../auth/logout.php" class="btn btn-danger ms-lg-3">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="hero-banner mb-5">
    <div class="text-center">
        <h1 class="display-3 fw-bolder">Ikan Nila Segar Terbaik</h1>
        <p class="lead">Langsung dari kolam air deras Tomohon untuk kualitas rasa terbaik.</p>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-center mb-5 fw-bold border-bottom pb-3">Katalog Produk</h2>
    <div class="row row-cols-1 row-cols-md-1 row-cols-lg-3 g-4"> 
        <?php while ($product = $products_result->fetch_assoc()): ?>
        <div class="col">
            <div class="card h-100 product-card shadow-sm border-0">
                
                <?php
                    $stock_color = $product['stock'] < 10 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success';
                    $unit = isset($product['stock_unit']) ? htmlspecialchars($product['stock_unit']) : 'Kg'; 
                    $is_in_stock = $product['stock'] > 0;
                ?>
                
                <?php if (!empty($product['image'])): ?>
                    <img src="../assets/product_images/<?= htmlspecialchars($product['image']) ?>" 
                         class="card-img-top product-image" alt="<?= htmlspecialchars($product['name']) ?>">
                <?php else: ?>
                    <div class="image-placeholder text-center <?= $stock_color ?>">
                        <span class="fs-4 mb-2">📸</span>
                        Gambar Tidak Tersedia
                    </div>
                <?php endif; ?>
                
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-primary fw-bold"><?= htmlspecialchars($product['name']) ?></h5>
                    
                    <?php 
                    if (isset($product['description']) && !empty($product['description'])): 
                    ?>
                        <p class="card-text text-muted small mb-3">
                            <?= truncate_description(htmlspecialchars($product['description']), 70) ?>
                        </p>
                    <?php endif; ?>
                    
                    <p class="card-text fs-4 fw-bolder text-dark">
                        Rp <?= number_format($product['price'], 0, ',', '.') ?>
                        <span class="fs-6 text-muted fw-normal">/ <?= $unit ?></span>
                    </p>
                    
                    <div class="mt-auto">
                        <?php if ($is_in_stock): ?>
                            <a href="checkout.php?product_id=<?= $product['id'] ?>" class="btn btn-success w-100 fw-bold">Beli Sekarang</a>
                        <?php else: ?>
                            <button class="btn btn-danger w-100 fw-bold" disabled>Stok Habis</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 Kelompok 15 - Universitas Negeri Manado.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>