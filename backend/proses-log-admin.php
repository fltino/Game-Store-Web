<?php
// Mulai sesi untuk menyimpan informasi login
session_start();

// Panggil file konfigurasi untuk koneksi ke database
include 'config.php';  // Pastikan path-nya benar

// Buat objek Config
$config = new Config();

// Mendapatkan koneksi database
$pdo = $config->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    try {
        // Query untuk mencari user
        $sql = "SELECT * FROM loginadmin WHERE username = :username AND password = :password";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':username', $user);
        $stmt->bindParam(':password', $pass);
        $stmt->execute();

        // Periksa apakah data ditemukan
        if ($stmt->rowCount() > 0) {
            // Login berhasil
            $_SESSION['username'] = $user;
            header("Location: ../frontend/home-admin/index.php"); // Path relatif ke dashboard
            exit();
        } else {
            // Login gagal
            echo "<p style='color:red;'>Username atau password salah!</p>";
        }
    } catch (PDOException $e) {
        echo "Terjadi kesalahan pada query: " . $e->getMessage();
    }
}
