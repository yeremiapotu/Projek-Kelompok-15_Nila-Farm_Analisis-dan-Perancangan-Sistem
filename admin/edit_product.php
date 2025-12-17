<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$message = '';
$product = null;

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: stocks.php");
    exit();
}

$product_id = (int)$_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = $conn->real_escape_string($_POST['description']);
    
    $current_image = $conn->real_escape_string($_POST['current_image']);
    $image_path = $current_image;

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
                
                if ($current_image && file_exists($target_dir . $current_image)) {
                    unlink($target_dir . $current_image);
                }
            } else {
                $message = '<div class="alert alert-danger">Maaf, terjadi kesalahan saat mengunggah file baru.</div>';
            }
        } else {
            $message = '<div class="alert alert-danger">File yang diunggah bukan gambar.</div>';
        }
    }
    
    if (empty($message) || strpos($message, 'success') !== false) {
        $sql = "UPDATE products SET name='$name', price=$price, stock=$stock, description='$description', image=" . ($image_path ? "'$image_path'" : "NULL") . " WHERE id=$product_id";

        if ($conn->query($sql) === TRUE) {
            header("Location: stocks.php?status=updated");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Error database: ' . $conn->error . '</div>';
        }
    }
}


$sql = "SELECT * FROM products WHERE id = $product_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
} else {
    header("Location: stocks.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Edit Produk <?= htmlspecialchars($product['name']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .product-image {
            max-width: 150px;
            height: auto;
            border: 1px solid #ccc;
            padding: 5px;
            border-radius: 5px;
        }
    </style>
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
            <h1 class="mb-4 border-bottom pb-2">Edit Produk</h1>
            
            <?= $message ?>
            <a href="stocks.php" class="btn btn-primary mb-3">Kembali</a>
            
            <div class="card shadow-lg">
                <div class="card-header bg-warning text-dark fw-bold">
                    Edit Produk <?= $product['name'] ?>
                </div>
                <div class="card-body">
                    <form method="POST" action="edit_product.php?id=<?= $product_id ?>" enctype="multipart/form-data">
                        
                        <input type="hidden" name="current_image" value="<?= htmlspecialchars($product['image']) ?>">

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi Produk</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Harga per Kg (Rp)</label>
                            <input type="number" class="form-control" id="price" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stok (Kg)</label>
                            <input type="number" class="form-control" id="stock" name="stock" min="0" value="<?= htmlspecialchars($product['stock']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Gambar Saat Ini:</label>
                            <div>
                                <?php if (!empty($product['image'])): ?>
                                    <img src="../assets/product_images/<?= htmlspecialchars($product['image']) ?>" alt="Gambar Produk" class="product-image">
                                <?php else: ?>
                                    <p class="text-muted">Tidak ada gambar saat ini.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label">Ganti Gambar Produk (Opsional)</label>
                            <input class="form-control" type="file" id="image" name="image" accept="image/*">
                            <div class="form-text">Unggah file baru untuk mengganti gambar saat ini.</div>
                        </div>
                        
                        <button type="submit" class="btn btn-warning fw-bold me-2">Simpan Perubahan</button>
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