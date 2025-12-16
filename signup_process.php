<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $agree = isset($_POST['agree']);

    // Validasi sederhana
    if (!$username || !$email || !$password) {
        $_SESSION['error'] = "Semua field wajib diisi!";
        header("Location: signup.php");
        exit();
    }

    if (!$agree) {
        $_SESSION['error'] = "Anda harus menyetujui terms & conditions!";
        header("Location: signup.php");
        exit();
    }

    // Cek apakah email sudah terdaftar
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = :email");
    $stmt->execute(['email' => $email]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = "Email sudah terdaftar!";
        header("Location: signup.php");
        exit();
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Simpan ke database
    $stmt = $pdo->prepare("INSERT INTO admins (username, email, password, created_at) VALUES (:username, :email, :password, NOW())");
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password' => $password_hash
    ]);

    $_SESSION['success'] = "Admin berhasil didaftarkan. Silahkan login!";
    header("Location: signin.php");
    exit();
}
