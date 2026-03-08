<?php
session_start();
require_once '../../backend/proses-user.php';

if (!isset($_SESSION['user_id'])) {
    die("Anda harus login untuk melihat riwayat transaksi.");
}

$user_id = $_SESSION['user_id']; // Ambil user ID dari session

// Membuat objek ProsesUser
$prosesUser = new ProsesUser();

// Mendapatkan riwayat transaksi pengguna
$transactions = $prosesUser->getTransactionHistory($user_id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="user-history.css" />
    <link rel="stylesheet" href="../navbar.css" />
</head>

<body>
    <?php include '../navbar-user.php'; ?>

    <h1>Riwayat Transaksi</h1>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Transaksi ID</th>
                <th>Game</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($transactions) > 0) {
                foreach ($transactions as $transaction) {
                    $statusClass = $transaction['status'] === 'Completed' ? 'status-completed' : 'status-pending';
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($transaction['transaksi_id']) . '</td>';
                    echo '<td>' . htmlspecialchars($transaction['game_title']) . '</td>';
                    echo '<td>' . htmlspecialchars($transaction['tanggal']) . '</td>';
                    echo '<td class="' . $statusClass . '">' . htmlspecialchars($transaction['status']) . '</td>';
                    echo '<td>Rp ' . number_format($transaction['total'], 0, ',', '.') . '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="5">Tidak ada riwayat transaksi</td></tr>';
            }
            ?>
        </tbody>
    </table>
    </div>

</body>

</html>