<?php
session_start();
include('../includes/db_connect.php');

// Cek apakah user adalah Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$order_id = (int)$_GET['id'];
$order = null;
$order_items = [];
$message = '';

// Ambil Detail Pesanan Utama
$order_sql = "SELECT o.*, u.username 
              FROM orders o
              JOIN users u ON o.user_id = u.id
              WHERE o.id = $order_id";
$order_result = $conn->query($order_sql);

if ($order_result->num_rows > 0) {
    $order = $order_result->fetch_assoc();
    
    // Ambil Rincian Item Pesanan
    $items_sql = "SELECT od.quantity, od.price_at_order, p.name AS product_name, 
                         'Kg' AS unit_name 
                  FROM order_details od
                  JOIN products p ON od.product_id = p.id
                  WHERE od.order_id = $order_id";
    $items_result = $conn->query($items_sql);
    
    if ($items_result->num_rows > 0) {
        while ($item = $items_result->fetch_assoc()) {
            $order_items[] = $item;
        }
    }
} else {
    $message = '<div class="alert alert-danger mt-4">Pesanan tidak ditemukan.</div>';
}

// Hitung Total
$grand_total = $order['total_price']; 

// andle pesan
if (isset($_GET['msg']) && isset($_GET['type'])) {
    $alert_type = htmlspecialchars($_GET['type']);
    $alert_msg = htmlspecialchars($_GET['msg']);
    $message = '<div class="alert alert-' . $alert_type . ' alert-dismissible fade show" role="alert">
        ' . $alert_msg . '
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Pesanan #<?= $order_id ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 bg-primary text-white p-4" style="min-height: 100vh;">
            <h3 class="mb-4 border-bottom pb-2 text-light">Nila Farm Admin</h3>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link text-light" href="index.php">📊 Dashboard</a></li>
                <li class="nav-item"><a class="nav-link text-light" href="stocks.php">📦 Kelola Stok Produk</a></li>
                <li class="nav-item"><hr class="text-white-50"></li>
                <li class="nav-item"><a class="nav-link bg-danger rounded text-light" href="../auth/logout.php">🚪 Logout</a></li>
            </ul>
        </div>
        
        <main class="col-md-9 ms-sm-auto col-lg-9 p-4">
            <h2 class="mb-4 fw-bold border-bottom pb-2">Detail Pesanan</h2>
            
            <?= $message ?>

            <?php if ($order): ?>
            <a href="index.php" class="btn btn-primary mb-3">Kembali</a>
            
            <div class="card shadow-lg">
                
                <div class="card-header bg-primary text-white fw-bold d-flex justify-content-between align-items-center">
                    Detail Pesanan
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4 border-end">
                            <h5 class="fw-bold text-primary mb-3">👤 Informasi Pelanggan</h5>
                            <p class="mb-1">User: <?= htmlspecialchars($order['username']) ?></p>
                            <p class="mb-1">Nama Penerima: <?= htmlspecialchars($order['customer_name']) ?></p>
                            <p class="mb-1">Kontak WA: <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $order['whatsapp_number']) ?>" target="_blank" class="text-success fw-bold">
                                    <?= htmlspecialchars($order['whatsapp_number']) ?>
                                </a>
                            </p>
                            <p class="mb-4">Alamat: <br><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
                            
                            </div>

                        <div class="col-lg-8">
                            <h5 class="fw-bold text-success mb-3">📦 Rincian Produk Dipesan</h5>
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr class="table-light">
                                        <th>Produk</th>
                                        <th>Qty</th>
                                        <th class="text-end">Harga/Kg</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order_items as $item): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                                            <td><?= number_format($item['quantity'], 1) ?> <?= htmlspecialchars($item['unit_name']) ?></td>
                                            <td class="text-end">Rp <?= number_format($item['price_at_order'], 0, ',', '.') ?></td>
                                            <td class="text-end">Rp <?= number_format($item['quantity'] * $item['price_at_order'], 0, ',', '.') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-primary">
                                        <td colspan="3" class="text-end fw-bolder fs-5">TOTAL AKHIR:</td>
                                        <td class="text-end fw-bolder fs-5">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>