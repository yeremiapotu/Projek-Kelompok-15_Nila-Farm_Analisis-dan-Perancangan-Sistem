<?php
session_start();
include('../includes/db_connect.php');
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: ../auth/login.php"); exit(); }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $sql = "DELETE FROM products WHERE id=$id";
    $conn->query($sql);
}

header("Location: stocks.php");
exit();
?>