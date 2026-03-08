<?php
require_once '../../backend/proses-admin.php';

$admin = new ProsesAdmin();
$transactions = $admin->getPendingTransactions(); // Ambil data transaksi yang statusnya "Pending"

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['transaction_id'])) {
        $transaction_id = $_POST['transaction_id'];
        $result = $admin->completeTransaction($transaction_id); // Verifikasi transaksi
        echo $result; // Menampilkan hasil transaksi
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Transaksi</title>
    <link rel="stylesheet" href="verifikasi-admin.css">
    <link rel="stylesheet" href="../navbar.css">
</head>

<body>
    <?php include '../navbar-admin.php'; ?>

    <div class="container">
        <h2>Daftar Transaksi Pending</h2>
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>ID User</th>
                    <th>ID Game</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="6">Tidak ada transaksi pending.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?= htmlspecialchars($transaction['id']); ?></td>
                            <td><?= htmlspecialchars($transaction['user_id']); ?></td>
                            <td><?= htmlspecialchars($transaction['game_id']); ?></td>
                            <td><?= number_format($transaction['total'], 2); ?></td>
                            <td><?= htmlspecialchars($transaction['status']); ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="transaction_id" value="<?= htmlspecialchars($transaction['id']); ?>">
                                    <button type="submit" class="btn-verify">Verifikasi</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="verifikasi-admin.js"></script>
</body>

</html>
