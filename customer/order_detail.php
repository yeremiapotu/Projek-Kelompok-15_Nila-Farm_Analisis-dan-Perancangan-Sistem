<?php
session_start();
include('../includes/db_connect.php');

// Cek Autentikasi dan Peran
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order = null;
$order_items = [];
$message = '';

// Ambil ID Pesanan dari URL
if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    header("Location: orders.php"); 
    exit();
}

$order_id = (int)$_GET['order_id'];

// Ambil Detail Pesanan Utama
$order_sql = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = $conn->query($order_sql);

if ($order_result->num_rows > 0) {
    $order = $order_result->fetch_assoc();
    
    // Ambil Rincian Item Pesanan
    $items_sql = "SELECT oi.quantity, oi.price_at_order, p.name AS product_name 
                  FROM order_details oi
                  JOIN products p ON oi.product_id = p.id
                  WHERE oi.order_id = $order_id";
                  
    $items_result = $conn->query($items_sql);
    
    if ($items_result && $items_result->num_rows > 0) {
        while ($item = $items_result->fetch_assoc()) {
            $order_items[] = $item;
        }
    } else {
        $message = '<div class="alert alert-warning">Tidak ada rincian produk untuk pesanan ini.</div>';
    }
} else {
    $message = '<div class="alert alert-danger">Pesanan tidak ditemukan atau Anda tidak memiliki akses.</div>';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Pesanan #<?= $order_id ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        @media print {
            .navbar, .btn-print-hide {
                display: none !important;
            }
            .container {
                margin-top: 0 !important;
            }
            .card, .shadow-sm {
                box-shadow: none !important;
                border: none !important;
            }
            .col-lg-5, .col-lg-7 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Nila Farm Tomohon</a>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav mb-2 mb-lg-0 text-center">
                <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="orders.php" class="nav-link active">Pesanan</a></li>
                <li><a href="../auth/logout.php" class="btn btn-danger ms-lg-3">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h2 class="mb-4 fw-bold">Detail Pesanan #<?= $order_id ?></h2>
    
    <?= $message ?>

    <?php if ($order): ?>
    
    <div class="row">
        
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-bold">Informasi Pesanan</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Tanggal Pesan:</span>
                        <strong><?= date('d M Y H:i', strtotime($order['order_date'])) ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Status Saat Ini:</span>
                        <span class="badge fs-6 
                            <?php 
                                $status = strtolower($order['status']);
                                if($status == 'pending' || $status == 'menunggu') echo 'bg-warning text-dark'; 
                                else if($status == 'processed') echo 'bg-info text-dark';
                                else if($status == 'completed' || $status == 'selesai') echo 'bg-success'; 
                                else if($status == 'cancelled' || $status == 'dibatalkan') echo 'bg-danger';
                                else echo 'bg-secondary';
                            ?>">
                            <?= ucfirst($order['status']) ?>
                        </span>
                    </li>
                    <li class="list-group-item">
                        <p class="mb-1 fw-bold">Nama Penerima:</p>
                        <?= htmlspecialchars($order['customer_name']) ?>
                    </li>
                    <li class="list-group-item">
                        <p class="mb-1 fw-bold">Nomor WhatsApp:</p>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $order['whatsapp_number']) ?>" target="_blank" class="btn btn-success btn-sm btn-print-hide">
                            <i class="fab fa-whatsapp me-1"></i>
                            <?= htmlspecialchars($order['whatsapp_number']) ?>
                        </a>
                        <span class="d-none d-print-inline"><?= htmlspecialchars($order['whatsapp_number']) ?></span>
                    </li>
                    <li class="list-group-item">
                        <p class="mb-1 fw-bold">Alamat Pengiriman:</p>
                        <?= nl2br(htmlspecialchars($order['shipping_address'])) ?>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white fw-bold">Rincian Produk</div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kuantitas (Qty)</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $grand_total = 0;
                            if (!empty($order_items)):
                                foreach ($order_items as $item): 
                                    $subtotal = $item['quantity'] * $item['price_at_order'];
                                    $grand_total += $subtotal;
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                                    <td><?= number_format($item['quantity'], 1) ?></td> 
                                    <td>Rp <?= number_format($item['price_at_order'], 0, ',', '.') ?></td>
                                    <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; 
                            else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Rincian produk tidak ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total Harga Produk:</td>
                                <td class="fw-bold">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-start text-danger small">
                                    *Catatan: Harga kirim akan ditambahkan oleh admin setelah konfirmasi WA.
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
    </div>
    
    <div class="mt-4 pt-3 border-top btn-print-hide">
        <a href="orders.php" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print me-1"></i> Cetak Detail Pesanan
        </button>
    </div>

    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>