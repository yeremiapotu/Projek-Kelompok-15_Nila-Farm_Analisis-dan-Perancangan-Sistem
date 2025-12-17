<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Mengambil daftar pesanan customer
$orders_sql = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY order_date DESC";
$orders_result = $conn->query($orders_sql);

// Cek apakah ada notifikasi sukses dari checkout.php
$success_message = '';
if (isset($_GET['status']) && $_GET['status'] == 'success' && isset($_GET['order_id'])) {
    $order_id = (int)$_GET['order_id'];
    $success_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Pesanan Berhasil Dibuat!</strong>. Admin akan segera menghubungi Anda melalui WhatsApp untuk konfirmasi.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Nila Farm - Pesanan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .table-hover tbody tr:hover {
            cursor: pointer;
            background-color: #f0f8ff !important;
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
                    <a href="index.php" class="nav-link" aria-current="page">Home</a>
                </li>
                <li class="nav-item">
                    <a href="orders.php" class="nav-link active">Pesanan</a>
                </li>
                <li>
                    <a href="../auth/logout.php" class="btn btn-danger ms-lg-3">Logout</a>
                </li>
            </ul>

        </div>
        
    </div>
</nav>

<div class="container mt-4">
    <h2>Status Pesanan</h2>
    
    <?= $success_message ?>
    <div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Tanggal Pesan</th>
                    <th>Total Harga Produk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders_result->num_rows > 0): ?>
                    <?php while ($order = $orders_result->fetch_assoc()): ?>
                    <tr style="cursor: pointer;">
                        <td><?= $order['id'] ?></td>
                        <td><?= date('d-m-Y', strtotime($order['order_date'])) ?></td>
                        <td>Rp <?= number_format($order['total_price'], 0, ',', '.') ?></td> 
                        <td>
                            <span class="badge 
                                <?php 
                                    $status = strtolower($order['status']);
                                    
                                    if($status == 'menunggu' || $status == 'pending') {
                                        echo 'bg-warning text-dark'; 
                                    } else if($status == 'processed') {
                                        echo 'bg-info text-dark';
                                    } else if($status == 'completed' || $status == 'selesai') {
                                        echo 'bg-success'; 
                                    } else if($status == 'cancelled') {
                                        echo 'bg-danger';
                                    } else {
                                        echo 'bg-secondary';
                                    }
                                ?>">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </td>
                        <td><a href="order_detail.php?order_id=<?= $order['id'] ?>" class="btn btn-sm btn-info">Lihat Detail</a></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center p-4">
                            <p class="lead text-muted">Belum ada pesanan yang dilakukan.</p>
                            <a href="index.php" class="btn btn-primary mt-2">Mulai Belanja</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>