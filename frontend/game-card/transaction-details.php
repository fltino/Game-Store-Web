<?php
session_start();
require_once '../../backend/proses-user.php';

if (!isset($_SESSION['user_id'])) {
    die("Anda harus login untuk melihat transaksi.");
}

$user_id = $_SESSION['user_id'];
$prosesUser = new ProsesUser();

// Ambil transaksi terbaru pengguna
$transaction = $prosesUser->getLatestTransaction($user_id);
$message = isset($_SESSION['transaction_message']) ? $_SESSION['transaction_message'] : '';
unset($_SESSION['transaction_message']); // Hapus pesan setelah ditampilkan
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="transaction-details.css">
</head>

<body>
    <header>
        <nav> <!-- Memperbaiki tag <nav> -->
            <ul>
                <li><a href="../home-user/index.php">Home</a></li>
                <li><a href="../game-card-user/game-card-user.php">Browse Games</a></li>
                <li><a href="../membership/ui-membership.php">Membership</a></li>
                <li><a href="user-histroy.php">Riwayat Transaksi</a></li>
                <li><a href="../login-user/login-user.php">Logout</a></li>
            </ul>
        </nav> <!-- Tutup tag <nav> -->
    </header>

    <?php if ($message): ?>
        <div class="message">
            <p><?php echo htmlspecialchars($message); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($transaction): ?>
        <section class="transaction-details">
            <h2>Detail Transaksi</h2>
            <ul>
                <li><strong>ID Transaksi:</strong> <?php echo htmlspecialchars($transaction['id']); ?></li>
                <li><strong>Nama Game:</strong> <?php echo htmlspecialchars($transaction['game_title']); ?></li>
                <li><strong>Harga:</strong> $<?php echo htmlspecialchars($transaction['total']); ?></li>
                <li><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($transaction['payment_method']); ?></li>
                <li><strong>Status:</strong> <?php echo htmlspecialchars($transaction['status']); ?></li>
                <li><strong>Tanggal:</strong> <?php echo htmlspecialchars($transaction['tanggal']); ?></li>
            </ul>
        </section>
    <?php else: ?>
        <p>Transaksi tidak ditemukan.</p>
    <?php endif; ?>

    <footer>
        <a href="game-card-user.php" class="btn-back">Kembali ke Game List</a>
    </footer>

    <script src="transaction-details.js"></script>
</body>

</html>