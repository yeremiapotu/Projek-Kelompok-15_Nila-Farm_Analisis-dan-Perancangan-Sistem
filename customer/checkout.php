<?php
session_start();
include('../includes/db_connect.php');

// Cek apakah user adalah Customer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$product = null;

// Ambil Detail Produk Berdasarkan ID
if (!isset($_GET['product_id']) || empty($_GET['product_id'])) {
    header("Location: index.php");
    exit();
}

$product_id = (int)$_GET['product_id'];

// Query untuk mengambil detail produk
$product_sql = "SELECT * FROM products WHERE id = $product_id AND stock > 0";
$product_result = $conn->query($product_sql);

if ($product_result->num_rows > 0) {
    $product = $product_result->fetch_assoc();
    $unit = isset($product['stock_unit']) ? htmlspecialchars($product['stock_unit']) : 'Kg';
} else {
    $message = '<div class="alert alert-danger">Produk tidak ditemukan atau stok sudah habis. Silakan kembali ke katalog.</div>';
}

// PROSES PEMBELIAN
if ($_SERVER["REQUEST_METHOD"] == "POST" && $product) {
    $customer_name = $conn->real_escape_string($_POST['customer_name']);
    $whatsapp_number = $conn->real_escape_string($_POST['whatsapp_number']);
    $quantity = (float)$_POST['quantity'];
    $address = $conn->real_escape_string($_POST['address']);
    
    if ($quantity <= 0 || $quantity > $product['stock']) {
        $message = '<div class="alert alert-danger">Kuantitas tidak valid. Maksimum pembelian adalah ' . $product['stock'] . ' ' . $unit . '.</div>';
    } elseif (empty($customer_name) || empty($whatsapp_number) || empty($address)) {
        $message = '<div class="alert alert-danger">Nama, Nomor WhatsApp, dan Alamat wajib diisi.</div>';
    } else {
        $conn->begin_transaction();
        
        try {
            $total_price = $quantity * $product['price'];
        
            $order_sql = "INSERT INTO orders (user_id, total_price, shipping_address, order_date, status, customer_name, whatsapp_number) 
                          VALUES ($user_id, $total_price, '$address', NOW(), 'Menunggu', '$customer_name', '$whatsapp_number')";
            
            if ($conn->query($order_sql) === TRUE) {
                $order_id = $conn->insert_id;
                
                $detail_sql = "INSERT INTO order_details (order_id, product_id, quantity, price_at_order) 
                               VALUES ($order_id, $product_id, $quantity, " . $product['price'] . ")";
                
                if ($conn->query($detail_sql) === TRUE) {
                    
                    $new_stock = $product['stock'] - $quantity;
                    $stock_update_sql = "UPDATE products SET stock = $new_stock WHERE id = $product_id";
                    $conn->query($stock_update_sql);
                    
                    $conn->commit();
                    
                    header("Location: orders.php?status=success&order_id=$order_id");
                    exit();
                }
            }
            
            $conn->rollback();
            $message = '<div class="alert alert-danger">Gagal memproses pesanan. Error: ' . $conn->error . '</div>';

        } catch (Exception $e) {
            $conn->rollback();
            $message = '<div class="alert alert-danger">Kesalahan sistem: ' . $e->getMessage() . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Nila Farm - Checkout <?= $product ? htmlspecialchars($product['name']) : 'Produk' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .product-image-checkout {
            max-width: 80px;
            height: auto;
            border-radius: 5px;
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
                <li class="nav-item"><a href="index.php" class="nav-link" aria-current="page">Home</a></li>
                <li class="nav-item"><a href="orders.php" class="nav-link">Pesanan</a></li>
                <li><a href="../auth/logout.php" class="btn btn-danger ms-lg-3">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container my-3">
    <h2 class="mb-4 fw-bold border-bottom pb-2 text-center">Checkout Pesanan</h2>
    
    <?= $message ?>
    
    <?php if ($product): ?>
    
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white fw-bold">Konfirmasi Pembelian</div>
                <div class="card-body">
                    
                    <form method="POST" action="checkout.php?product_id=<?= $product_id ?>">
                        
                        <h4 class="mb-3">Produk yang Dipesan</h4>
                        <div class="p-3 mb-4 border rounded bg-light d-flex align-items-center">
                            <?php if (!empty($product['image'])): ?>
                                <img src="../assets/product_images/<?= htmlspecialchars($product['image']) ?>" 
                                     alt="<?= htmlspecialchars($product['name']) ?>" class="product-image-checkout me-3">
                            <?php endif; ?>
                            <div>
                                <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($product['name']) ?></h5>
                                <p class="mb-0">Harga: Rp <?= number_format($product['price'], 0, ',', '.') ?> / <?= $unit ?></p>
                                <p class="text-muted small mb-0">Stok tersedia: <?= $product['stock'] ?> <?= $unit ?></p>
                            </div>
                        </div>

                        <hr>

                        <h4 class="mb-3">Informasi Kontak</h4>
                        <div class="mb-3">
                            <label for="customer_name" class="form-label fw-bold">1. Nama Lengkap Penerima</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                        </div>
                        <div class="mb-4">
                            <label for="whatsapp_number" class="form-label fw-bold">2. Nomor WhatsApp Aktif</label>
                            <input type="tel" class="form-control" id="whatsapp_number" name="whatsapp_number" required placeholder="Cth: 0812xxxxxx">
                            <div class="form-text">Admin akan menghubungi nomor ini untuk konfirmasi pesanan anda.</div>
                        </div>
                        
                        <h4 class="mb-3">Detail Pesanan</h4>
                        <div class="mb-4">
                            <label for="quantity" class="form-label fw-bold">3. Masukkan Kuantitas (<?= $unit ?>)</label>
                            <input type="number" step="0.1" min="0.1" max="<?= $product['stock'] ?>" class="form-control" id="quantity" name="quantity" required oninput="calculateTotal()">
                            <div class="form-text">Maksimum pembelian adalah <?= $product['stock'] ?> <?= $unit ?></div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="address" class="form-label fw-bold">4. Alamat Pengiriman Lengkap</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                            <div class="form-text text-danger">Pastikan memasukan alamat yang benar.</div>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between align-items-center fw-bold fs-5 mb-4 p-3 bg-warning-subtle rounded border">
                            <span>Total Harga :</span>
                            <span id="total_price_display" class="text-success">Rp 0</span>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 fw-bold py-2">Buat Pesanan</button>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function calculateTotal() {
            const quantity = parseFloat(document.getElementById('quantity').value);
            const price = parseFloat(<?= $product['price'] ?>);
            const maxStock = parseFloat(<?= $product['stock'] ?>);
            const unit = "<?= $unit ?>";
            
            if (isNaN(quantity) || quantity <= 0) {
                document.getElementById('total_price_display').innerText = 'Rp 0';
                return;
            }

            if (quantity > maxStock) {
                alert(`Kuantitas melebihi stok yang tersedia. Maksimum: ${maxStock} ${unit}`);
                document.getElementById('quantity').value = maxStock;
                calculateTotal();
                return;
            }
            
            const total = quantity * price;
            document.getElementById('total_price_display').innerText = 'Rp ' + total.toLocaleString('id-ID');
        }

        document.addEventListener('DOMContentLoaded', calculateTotal);
    </script>
    
    <?php else: ?>
        <a href="index.php" class="btn btn-primary">Kembali ke Katalog</a>
    <?php endif; ?>
</div>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 Kelompok 15 - Universitas Negeri Manado.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>