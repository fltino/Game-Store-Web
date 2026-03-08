<?php
require_once 'config.php'; // Menyertakan koneksi database

class ProsesUser
{
    private $db;

    public function __construct()
    {
        $this->db = (new Config())->getConnection();
    }

    // Fungsi untuk mengambil data game berdasarkan ID
    public function getGameById($game_id)
    {
        $sql = "SELECT * FROM cardgame WHERE id = :game_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':game_id', $game_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Fungsi untuk mengambil data user berdasarkan ID
    public function getUserById($user_id)
    {
        $sql = "SELECT * FROM users WHERE id = :user_id"; // Misalnya ada tabel 'users'
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Fungsi untuk mengambil data transaksi berdasarkan user_id dan game_id
    public function getTransactionDetails($user_id, $game_id)
    {
        $sql = "SELECT t.id AS transaction_id, t.total, t.status, g.title, g.price, u.name AS user_name 
                FROM transaksi t
                JOIN cardgame g ON t.game_id = g.id
                JOIN users u ON t.user_id = u.id
                WHERE t.user_id = :user_id AND t.game_id = :game_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':game_id', $game_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// Cek apakah parameter user_id dan game_id ada dalam URL
if (isset($_GET['user_id']) && isset($_GET['game_id'])) {
    $user_id = $_GET['user_id'];
    $game_id = $_GET['game_id'];

    $prosesUser = new ProsesUser();
    $transaction = $prosesUser->getTransactionDetails($user_id, $game_id);

    if (!$transaction) {
        echo "Data transaksi tidak ditemukan.";
    } else {
        // Tampilkan struk pembelian
?>
        <h2>Struk Pembelian</h2>
        <table border="1">
            <tr>
                <th>ID Transaksi</th>
                <td><?= $transaction['transaction_id']; ?></td>
            </tr>
            <tr>
                <th>Nama User</th>
                <td><?= $transaction['user_name']; ?></td>
            </tr>
            <tr>
                <th>Judul Game</th>
                <td><?= $transaction['title']; ?></td>
            </tr>
            <tr>
                <th>Harga Game</th>
                <td>Rp <?= number_format($transaction['price'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <th>Total Pembayaran</th>
                <td>Rp <?= number_format($transaction['total'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><?= $transaction['status']; ?></td>
            </tr>
        </table>
<?php
    }
} else {
    echo "Parameter user_id dan game_id tidak ditemukan.";
}
?>