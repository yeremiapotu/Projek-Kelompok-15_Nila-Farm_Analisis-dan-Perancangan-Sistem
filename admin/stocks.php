<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Mengambil daftar produk
$products_sql = "SELECT * FROM products ORDER BY name ASC";
$products_result = $conn->query($products_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Kelola Stok Produk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 bg-primary text-white p-4" style="min-height: 100vh;">
            <h3 class="mb-4 border-bottom pb-2 text-light">Nila Farm Admin</h3>
            
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white" href="index.php">
                        📊 Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark active bg-light rounded" href="stocks.php">
                        📦 Kelola Stok Produk
                    </a>
                </li>
                <li class="nav-item">
                    <hr class="text-white-50">
                    <a class="nav-link bg-danger rounded text-light" href="../auth/logout.php">
                        🚪 Logout
                    </a>
                </li>
            </ul>
        </div>
        
        <main class="col-md-9 ms-sm-auto col-lg-9 p-4">
            <h1 class="mb-4 border-bottom pb-2">Kelola Stok Produk</h1>
            
            <a href="add_product.php" class="btn btn-success mb-4 shadow-sm fw-bold">Tambah Produk Baru</a>

            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white fw-bold">
                    Daftar Produk Nila Farm
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Produk</th>
                                    <th class="text-end">Harga (Rp)</th>
                                    <th>Stok (Kg)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($product = $products_result->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold"><?= $product['id'] ?></td>
                                    <td><?= $product['name'] ?></td>
                                    <td class="text-end fw-medium"><?= number_format($product['price'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge rounded-pill p-2 
                                            <?php 
                                                if($product['stock'] <= 5) echo 'bg-danger';
                                                else if($product['stock'] <= 20) echo 'bg-warning text-dark';
                                                else echo 'bg-success';
                                            ?>">
                                            <?= $product['stock'] ?> Kg
                                        </span>
                                    </td>
                                    <td>
                                        <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-warning me-2">
                                            Edit
                                        </a>
                                        <a href="delete_product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus produk ini?');">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-muted small">
                    Gunakan tombol Edit untuk menyesuaikan harga atau stok produk.
                </div>
            </div>
            </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>