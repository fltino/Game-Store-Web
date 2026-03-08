<?php
require_once 'config.php';

class ProsesAdmin
{
    private $conn;

    public function __construct()
    {
        $database = new Config();
        $this->conn = $database->getConnection(); // Pastikan menggunakan $this->conn
    }

    // Fungsi untuk mengambil semua data games
    public function getAllGames()
    {
        $sql = "SELECT id, title, genre, price, image_path FROM cardgame";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fungsi untuk mendapatkan satu data game berdasarkan ID
    public function getGameById($id)
    {
        $sql = "SELECT * FROM cardgame WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Fungsi untuk mengunggah game baru
    public function uploadGame($title, $genre, $price, $imagePath)
    {
        if (empty($title) || empty($genre) || empty($price) || empty($imagePath)) {
            return "Semua field harus diisi.";
        }

        $sql = "INSERT INTO cardgame (title, genre, price, image_path) VALUES (:title, :genre, :price, :image_path)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':genre', $genre);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':image_path', $imagePath);

        if ($stmt->execute()) {
            return true; // Berhasil upload game
        } else {
            return "Gagal mengunggah game.";
        }
    }

    // Fungsi untuk mengunggah hanya gambar baru
    public function uploadImage($image)
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $imageExtension = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));

        if (!in_array($imageExtension, $allowedExtensions)) {
            return "Hanya gambar dengan format JPG, PNG, atau GIF yang diperbolehkan.";
        }

        // Convert image to base64
        $imageData = file_get_contents($image['tmp_name']);
        $base64 = base64_encode($imageData);
        $mimeType = mime_content_type($image['tmp_name']);
        
        return 'data:' . $mimeType . ';base64,' . $base64;
    }










    // Fungsi untuk memperbarui game
    public function updateGame($id, $title, $genre, $price, $imagePath)
    {
        try {
            // Pastikan query update, bukan insert
            $sql = "UPDATE cardgame SET title = :title, genre = :genre, price = :price, image_path = :image_path WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':genre', $genre);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':image_path', $imagePath);

            return $stmt->execute(); // Update data yang sudah ada
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    // Fungsi untuk menghapus game
    public function deleteGame($id)
    {
        $query = "DELETE FROM cardgame WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Fungsi untuk mendapatkan transaksi yang statusnya Pending
    public function getPendingTransactions()
    {
        $sql = "SELECT id, user_id, game_id, total, status, tanggal FROM transaksi WHERE status = 'Pending'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Debugging: Cek hasil query


        return $transactions;
    }

    // Fungsi untuk mengubah status transaksi menjadi "Completed"
    public function getTransactionStatus($user_id)
    {
        // Ambil status transaksi terbaru berdasarkan user_id
        $sql = "SELECT status FROM transaksi WHERE user_id = :user_id ORDER BY tanggal DESC LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['status'] : 'Tidak ada transaksi';
    }
    public function completeTransaction($transaction_id)
    {
        $sql = "UPDATE transaksi SET status = 'Completed' WHERE id = :transaction_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':transaction_id', $transaction_id);

        try {
            $stmt->execute();
            // Redirect ke halaman transaksi-pending.php setelah transaksi berhasil diverifikasi
            header("Location: ../game-card/verifikasi-admin.php");
            exit; // Pastikan script tidak dilanjutkan setelah redirect
        } catch (PDOException $e) {
            return "Gagal memverifikasi transaksi: " . $e->getMessage();
        }
    }
    public function getPaymentMethods()
    {
        $stmt = $this->conn->query("SELECT id, nama_metode FROM pembayaran");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function processPayment($user_id, $game_id, $pembayaran_id)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO transaksi (user_id, game_id, pembayaran_id, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $game_id, $pembayaran_id, 'completed']);
            return true;
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }
    // Fungsi untuk mendapatkan detail game berdasarkan ID
    public function getGameDetails($game_id)
    {
        $sql = "SELECT * FROM cardgame WHERE id = :game_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':game_id', $game_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);  // Mengembalikan hasil sebagai array
    }
    // Fungsi untuk mengambil semua metode pembayaran
    // Fungsi untuk mengambil semua metode pembayaran

    public function getAllPaymentMethods()
    {
        $query = "SELECT id, name, description FROM pembayaran"; // Ambil data kolom yang diperlukan
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllTransactionsForAdmin()
    {
        $sql = "SELECT t.id AS transaksi_id, t.tanggal, t.status, t.total, 
                    g.title AS game_title, u.fullname AS user_name
                FROM transaksi t
                JOIN cardgame g ON t.game_id = g.id
                JOIN loginusers u ON t.user_id = u.id
                ORDER BY t.tanggal DESC";

        $stmt = $this->conn->prepare($sql);

        try {
            $stmt->execute();
            $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Hitung total pendapatan
            $total_income = 0;
            foreach ($transactions as $transaction) {
                $total_income += $transaction['total'];
            }

            return [
                'transactions' => $transactions,
                'total_income' => $total_income,
            ];
        } catch (PDOException $e) {
            return [
                'transactions' => [],
                'total_income' => 0,
                'error' => "Error: " . $e->getMessage(),
            ];
        }
    }


}
