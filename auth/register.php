<?php
session_start();
include('../includes/db_connect.php');

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($password) || empty($confirm_password)) {
        $message = "<div class='alert alert-danger text-center small py-2'><i class='fas fa-exclamation-triangle'></i> Semua kolom harus diisi.</div>";
    } elseif ($password !== $confirm_password) {
        $message = "<div class='alert alert-danger text-center small py-2'><i class='fas fa-exclamation-triangle'></i> Konfirmasi password tidak cocok.</div>";
    } else {

        // Cek apakah Username sudah ada
        $check_sql = "SELECT id FROM users WHERE username = '$username'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            $message = "<div class='alert alert-warning text-center small py-2'><i class='fas fa-exclamation-triangle'></i> Username sudah digunakan. Silakan pilih username lain.</div>";
        } else {
            $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'customer')";
            
            if ($conn->query($sql) === TRUE) {
                $message = "<div class='alert alert-success text-center small py-2'><i class='fas fa-check-circle'></i> Pendaftaran berhasil! Silakan <a href='login.php' class='alert-link fw-bold'>Login di sini</a>.</div>";
            } else {
                $message = "<div class='alert alert-danger text-center small py-2'><i class='fas fa-exclamation-triangle'></i> Terjadi kesalahan: " . $conn->error . "</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Nila Farm - Registrasi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        body {
            background-color: #f0f4f7; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card-register {
            border-radius: 15px;
            overflow: hidden;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg card-register border-0">
                <div class="card-header bg-success text-white text-center py-3">
                    <i class="fas fa-user-plus fa-2x mb-1"></i> 
                    <h5 class="mb-0 fw-bold">Daftar Akun Nila Farm</h5>
                    <p class="mb-0 small">Siap memesan ikan segar?</p>
                </div>
                
                <div class="card-body p-4">
                    
                    <?= $message ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label small fw-bold text-muted">USERNAME</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Nama pengguna yang unik" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-bold text-muted">PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Buat password" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="confirm_password" class="form-label small fw-bold text-muted">KONFIRMASI PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Ulangi password" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 fw-bold py-2 mb-3">
                            <i class="fas fa-user-check me-1"></i> DAFTAR SEKARANG
                        </button>
                    </form>
                    
                    <p class="text-center small text-muted">
                        Sudah punya akun? <a href="login.php" class="text-success fw-bold">Login di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>