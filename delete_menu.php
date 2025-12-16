<?php
session_start();
include 'db.php';

// Proteksi halaman
if (!isset($_SESSION['admin_id'])) {
    header("Location: signin.php");
    exit();
}

// Validasi ID
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int) $_GET['id'];

// Hapus menu berdasarkan ID
$stmt = $pdo->prepare("DELETE FROM menu WHERE id = :id");
$stmt->execute(['id' => $id]);

// Redirect setelah delete
$_SESSION['success'] = "Menu berhasil dihapus!";
header("Location: dashboard.php");
exit();
