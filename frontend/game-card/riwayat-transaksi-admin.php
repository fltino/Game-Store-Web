<?php
include "../../backend/proses-admin.php";

$prosesAdmin = new ProsesAdmin();
$data = $prosesAdmin->getAllTransactionsForAdmin();

// Pastikan array memiliki kunci yang benar
$transactions = isset($data['transactions']) ? $data['transactions'] : [];
$total_income = isset($data['total_income']) ? $data['total_income'] : 0;
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Transaction History</title>
    <link rel="stylesheet" href="riwayat-transaksi-admin.css">
    <link rel="stylesheet" href="../navbar.css">
</head>

<body>
    <?php include '../navbar-admin.php'; ?>

    <div class="container">
        <h1>Riwayat Transaksi</h1>
        <p class="total-income">Total Pendapatan: $<?= number_format($total_income, 2) ?></p>
        <?php if (!empty($transactions)): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Nama Pengguna</th>
                            <th>Judul Game</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td><?= htmlspecialchars($transaction['transaksi_id']) ?></td>
                                <td><?= htmlspecialchars($transaction['user_name']) ?></td>
                                <td><?= htmlspecialchars($transaction['game_title']) ?></td>
                                <td><?= htmlspecialchars($transaction['tanggal']) ?></td>
                                <td><?= htmlspecialchars($transaction['status']) ?></td>
                                <td>$<?= number_format($transaction['total'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="no-data">Tidak ada data transaksi</p>
        <?php endif; ?>
    </div>
</body>

</html>