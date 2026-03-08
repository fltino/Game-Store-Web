<?php
require_once 'config.php';
class
ProsesUser
{
    private $db;

    public function __construct()
    {
        $this->db = (new Config())->getConnection();
    }

    public function getGameById($game_id)
    {
        $sql = "SELECT * FROM cardgame WHERE id = :game_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['game_id' => $game_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function buyGame($user_id, $game_id, $payment_method_id)
    {
        // Cek apakah game ada di database
        $game = $this->getGameById($game_id);
        if (!$game) {
            return "Game tidak ditemukan!";
        }

        // Ambil harga asli game
        $originalPrice = $game['price'];

        // Cek apakah pengguna adalah anggota dengan keanggotaan aktif
        $isMember = $this->isMember($user_id);

        // Hitung harga dengan diskon jika pengguna adalah anggota
        $total = $isMember ? $originalPrice * 0.8 : $originalPrice;

        // Status awal transaksi
        $status = 'Pending'; // Atau gunakan 'Pending' jika diperlukan

        // Masukkan transaksi ke tabel
        $sql = "INSERT INTO transaksi (user_id, game_id, pembayaran_id, status, total, tanggal) 
                VALUES (:user_id, :game_id, :pembayaran_id, :status, :total, NOW())";

        $stmt = $this->db->prepare($sql);

        try {
            $stmt->execute([
                'user_id' => $user_id,
                'game_id' => $game_id,
                'pembayaran_id' => $payment_method_id,
                'status' => $status,
                'total' => $total
            ]);

            // Ambil ID transaksi
            $transaction_id = $this->db->lastInsertId();

            // Simpan ke session untuk detail transaksi
            $_SESSION['transaction_id'] = $transaction_id;

            // Redirect ke halaman detail transaksi
            header("Location: transaction-details.php");
            exit();
        } catch (PDOException $e) {
            return "Gagal melakukan transaksi: " . $e->getMessage();
        }
    }






    public function getTransactionStatus($user_id)
    {
        // Ambil status transaksi terbaru berdasarkan user_id
        $sql = "SELECT status FROM transaksi WHERE user_id = :user_id ORDER BY tanggal DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['status'] : 'Tidak ada transaksi';
    }

    public function processPayment($user_id, $game_id, $pembayaran_id)
    {
        try {
            $stmt = $this->db->prepare("INSERT INTO transaksi (user_id, game_id, pembayaran_id, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $game_id, $pembayaran_id, 'completed']);
            return true;
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    public function getLatestTransaction($user_id)
    {
        $sql = "SELECT t.*, c.title AS game_title, p.name AS payment_method 
            FROM transaksi t
            JOIN cardgame c ON t.game_id = c.id
            JOIN pembayaran p ON t.pembayaran_id = p.id
            WHERE t.user_id = :user_id
            ORDER BY t.tanggal DESC LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

        // Debug untuk memastikan data status diambil
        error_log(print_r($transaction, true));

        return $transaction;
    }


    public function getTransactionHistory($user_id)
    {
        $sql = "SELECT t.id AS transaksi_id, t.tanggal, t.status, t.total, g.title AS game_title
            FROM transaksi t
            JOIN cardgame g ON t.game_id = g.id
            WHERE t.user_id = :user_id
            ORDER BY t.tanggal DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function isMember($user_id) {
        $query = "SELECT membership, membership_expired FROM loginusers WHERE id = :user_id";
        $stmt = $this->db->prepare($query); // Siapkan query
    
        try {
            // Bind parameter menggunakan bindValue atau langsung dalam execute
            $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
    
            // Ambil hasil query
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
            // Periksa apakah pengguna memiliki keanggotaan aktif
            if ($result && $result['membership'] === 'yes' && strtotime($result['membership_expired']) > time()) {
                return true; // Keanggotaan masih aktif
            }
    
            return false; // Tidak aktif atau tidak memiliki keanggotaan
        } catch (PDOException $e) {
            // Tangani kesalahan query
            error_log("Error in isMember: " . $e->getMessage());
            return false; // Default jika terjadi kesalahan
        }
    }
    
    
}
