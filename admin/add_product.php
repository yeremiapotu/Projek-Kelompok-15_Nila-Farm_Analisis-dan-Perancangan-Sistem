<?php
session_start();
include('../includes/db_connect.php');

// Cek autentikasi dan role Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = $conn->real_escape_string($_POST['description']);
    $image_path = NULL; 

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/product_images/";
        $file_name = basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $unique_name = time() . '_' . uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $unique_name;

        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
                $message = '<div class="alert alert-danger">Maaf, hanya file JPG, JPEG, PNG & GIF yang diizinkan.</div>';
            } else if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = $unique_name;
            } else {
                $message = '<div class="alert alert-danger">Maaf, terjadi kesalahan saat mengunggah file Anda.</div>';
            }
        } else {
            $message = '<div class="alert alert-danger">File yang diunggah bukan gambar.</div>';
        }
    }
    
    if (empty($message) || strpos($message, 'success') !== false) {
        
        $sql = "INSERT INTO products (name, price, stock, description, image) VALUES ('$name', $price, $stock, '$description', " . ($image_path ? "'$image_path'" : "NULL") . ")";

        if ($conn->query($sql) === TRUE) {
            $message = '<div class="alert alert-success">Produk **' . htmlspecialchars($name) . '** berhasil ditambahkan!</div>';
            header("Location: stocks.php?status=added");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Error database: ' . $conn->error . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Tambah Produk Baru</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 bg-primary text-white p-4" style="min-height: 100vh;">
            <h3 class="mb-4 border-bottom pb-2 text-light">Nila Farm Admin</h3>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link text-white" href="index.php">📊 Dashboard</a></li>
                <li class="nav-item"><a class="nav-link text-light" href="stocks.php">📦 Kelola Stok Produk</a></li>
                <li class="nav-item"><hr class="text-white-50"><a class="nav-link bg-danger rounded text-light" href="../auth/logout.php">🚪 Logout</a></li>
            </ul>
        </div>
        
        <main class="col-md-9 ms-sm-auto col-lg-9 p-4">
            <h1 class="mb-4 border-bottom pb-2">Tambah Produk Baru</h1>
            
            <?= $message ?>
            <a href="stocks.php" class="btn btn-primary mb-3">Kembali</a>
            
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white">
                    Form Input Produk
                </div>
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi Produk</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Harga per Kg (Rp)</label>
                            <input type="number" class="form-control" id="price" name="price" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stok Awal (Kg)</label>
                            <input type="number" class="form-control" id="stock" name="stock" min="0" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">Gambar Produk (Max 2MB)</label>
                            <input class="form-control" type="file" id="image" name="image" accept="image/*">
                            <div class="form-text">JPG, JPEG, PNG, atau GIF saja.</div>
                        </div>
                        
                        <button type="submit" class="btn btn-success fw-bold me-2">Simpan Produk</button>
                        <a href="stocks.php" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
            
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>