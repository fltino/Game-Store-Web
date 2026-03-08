<?php
require_once 'config-membership.php';

class Transaksi {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function verifyUser($email, $password) {
        $query = "SELECT * FROM user WHERE email = :email AND password = :password";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC); // Returns user if found
    }

    public function createTransaction($user_id, $metode_pembayaran, $total_harga, $diskon, $harga_akhir) {
        $query = "INSERT INTO transaksi (user_id, metode_pembayaran, total_harga, diskon, harga_akhir)
                  VALUES (:user_id, :metode_pembayaran, :total_harga, :diskon, :harga_akhir)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':metode_pembayaran', $metode_pembayaran);
        $stmt->bindParam(':total_harga', $total_harga);
        $stmt->bindParam(':diskon', $diskon);
        $stmt->bindParam(':harga_akhir', $harga_akhir);
        return $stmt->execute();
    }

    public function updateMembership($user_id) {
        // Tambahkan satu bulan ke tanggal sekarang
        $expired_date = date('Y-m-d', strtotime('+1 month'));

        $query = "UPDATE user SET membership = 'yes', membership_expired = :expired_date WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':expired_date', $expired_date);
        return $stmt->execute();
    }
}
?>
