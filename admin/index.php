<?php
session_start();
include('../includes/db_connect.php');

// Cek apakah user adalah Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Menggunakan status dalam huruf kapital seperti di database
$total_sql = "SELECT COUNT(*) AS total_pesanan,
              SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS total_menunggu,
              SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS total_selesai,
              SUM(CASE WHEN status = 'Dibatalkan' THEN 1 ELSE 0 END) AS total_dibatalkan
              FROM orders";
$stats_result = $conn->query($total_sql);
$stats = $stats_result->fetch_assoc();

// Ambil Daftar Pesanan
$orders_sql = "SELECT o.*, u.username 
              FROM orders o JOIN users u ON o.user_id = u.id 
              ORDER BY o.order_date DESC LIMIT 10";
$orders_result = $conn->query($orders_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        /* Gaya tambahan agar form inline terlihat rapi */
        .action-buttons form {
            display: inline-block;
            margin-right: 5px;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 bg-primary text-white p-4" style="min-height: 100vh;">
            <h3 class="mb-4 border-bottom pb-2 text-light">Nila Farm Admin</h3>
            
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-dark active bg-light rounded" href="index.php">
                        📊 Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="stocks.php">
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
            <h1 class="mb-4 border-bottom pb-2">Dashboard Admin</h1>

            <?php 
                if (isset($_GET['msg']) && isset($_GET['type'])) {
                    $alert_type = htmlspecialchars($_GET['type']);
                    $alert_msg = htmlspecialchars($_GET['msg']);
                    echo '<div class="alert alert-' . $alert_type . ' alert-dismissible fade show" role="alert">
                        ' . $alert_msg . '
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
                }
            ?>
            
            <div class="row g-4 mb-5">
                
                <div class="col-md-3">
                    <div class="card shadow-sm border-primary">
                        <div class="card-body">
                            <h5 class="card-title text-muted text-uppercase small">TOTAL PESANAN</h5>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="card-text display-4 text-primary fw-bold mb-0"><?= $stats['total_pesanan'] ?></p>
                                <span class="fs-1 text-primary">🛒</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card shadow-sm border-warning">
                        <div class="card-body">
                            <h5 class="card-title text-muted text-uppercase small">MENUNGGU</h5>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="card-text display-4 text-warning fw-bold mb-0"><?= $stats['total_menunggu'] ?></p>
                                <span class="fs-1 text-warning">⏳</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card shadow-sm border-success">
                        <div class="card-body">
                            <h5 class="card-title text-muted text-uppercase small">SELESAI</h5>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="card-text display-4 text-success fw-bold mb-0"><?= $stats['total_selesai'] ?></p>
                                <span class="fs-1 text-success">✅</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3"> 
                    <div class="card shadow-sm border-danger">
                        <div class="card-body">
                            <h5 class="card-title text-muted text-uppercase small">DIBATALKAN</h5>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="card-text display-4 text-danger fw-bold mb-0"><?= $stats['total_dibatalkan'] ?></p>
                                <span class="fs-1 text-danger">❌</span>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Daftar Pesanan Terbaru (10 Transaksi)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = $orders_result->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold"><?= $order['id'] ?></td>
                                    <td><?= htmlspecialchars($order['username']) ?></td>
                                    <td><?= date('d-m-Y', strtotime($order['order_date'])) ?></td>
                                    
                                    <td>Rp <?= number_format($order['total_price'], 0, ',', '.') ?></td>
                                    
                                    <td>
                                        <span class="badge rounded-pill 
                                            <?php 
                                                $status_display = strtolower($order['status']);
                                                if($status_display == 'menunggu') echo 'bg-warning text-dark'; 
                                                else if($status_display == 'selesai') echo 'bg-success'; 
                                                else if($status_display == 'dibatalkan') echo 'bg-danger'; 
                                                else echo 'bg-secondary';
                                            ?>">
                                            <?= ucfirst($order['status']) ?>
                                        </span>
                                    </td>
                                    <td class="action-buttons" style="min-width: 250px;">
                                        <a href="order_detail.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-info text-white me-2 shadow-sm">
                                            Detail
                                        </a>

                                        <?php 
                                            $current_status = strtolower($order['status']);
                                            if ($current_status !== 'selesai' && $current_status !== 'dibatalkan'): 
                                        ?>
                                            <form method="POST" action="process_complete.php" style="display:inline;">
                                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-success shadow-sm" 
                                                        onclick="return confirm('Anda yakin ingin menyelesaikan pesanan?');">
                                                    Selesai
                                                </button>
                                            </form>

                                            <form method="POST" action="process_cancel.php" style="display:inline;">
                                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger shadow-sm" 
                                                        onclick="return confirm('ANDA YAKIN INGIN MEMBATALKAN pesanan? Tindakan ini tidak dapat diurungkan.');">
                                                    Batalkan
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-secondary" disabled>Aksi Ditutup</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-muted small">
                    Data terbaru diurutkan berdasarkan tanggal pesanan.
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>