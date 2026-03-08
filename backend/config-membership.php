<?php
$host = 'localhost'; // atau IP server jika tidak menggunakan localhost
$dbname = 'dbgamestore'; // nama database Anda
$username = 'root'; // username database, biasanya root untuk XAMPP
$password = ''; // password untuk root (kosongkan jika tidak ada)

try {
    // Membuat koneksi ke database
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Set PDO untuk menangani error dalam mode exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Jika gagal koneksi, tampilkan pesan error
    echo "Koneksi gagal: " . $e->getMessage();
}
?>
