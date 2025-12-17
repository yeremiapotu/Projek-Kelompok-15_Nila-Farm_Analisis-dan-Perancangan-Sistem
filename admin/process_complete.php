<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin' || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['order_id'])) {
    
    $order_id = (int)$_POST['order_id'];
    
    $new_status = 'Selesai'; 
    
    $update_sql = "UPDATE orders 
                   SET status = '$new_status'
                   WHERE id = $order_id";

    if ($conn->query($update_sql) === TRUE) {
        $message = "Pesanan berhasil diselesaikan";
        $alert_type = 'success';
    } else {
        $message = "Gagal menyelesaikan pesanan #$order_id. Error: " . $conn->error;
        $alert_type = 'danger';
    }
    
    header("Location: index.php?msg=" . urlencode($message) . "&type=" . urlencode($alert_type));
    exit();
    
} else {
    $message = "ID Pesanan tidak ditemukan. Aksi dibatalkan.";
    header("Location: index.php?msg=" . urlencode($message) . "&type=warning");
    exit();
}
?>