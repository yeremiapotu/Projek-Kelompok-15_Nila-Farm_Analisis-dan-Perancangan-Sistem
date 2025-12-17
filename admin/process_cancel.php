<?php
session_start();
include('../includes/db_connect.php');

// Verifikasi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $order_id = $conn->real_escape_string($_POST['order_id']);

    // Mengubah status pesanan menjadi dibatalkan
    $update_sql = "UPDATE orders SET status = 'Dibatalkan' WHERE id = '$order_id'";

    if ($conn->query($update_sql) === TRUE) {
        $msg = urlencode("Pesanan #{$order_id} berhasil dibatalkan.");
        $type = 'success';
    } else {
        $msg = urlencode("Gagal membatalkan pesanan #{$order_id}: " . $conn->error);
        $type = 'danger';
    }

    // Redirect kembali ke halaman dashboard
    header("Location: index.php?msg=$msg&type=$type");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>