<?php
session_start();
require_once '../../backend/proses-user.php'; // Sertakan proses user untuk pembelian game
require_once '../../backend/proses-admin.php';

if (!isset($_SESSION['user_id'])) {
    die("Anda harus login untuk membeli game.");
}

$user_id = $_SESSION['user_id']; // Ambil user ID dari session
$message = ""; // Menampung pesan transaksi

// Membuat objek ProsesUser
$prosesUser = new ProsesUser();

// Jika form dibayar
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['buy_game'])) {
    // Ambil ID game yang dibeli
    $game_id = $_POST['game_id'];
    // Ambil ID metode pembayaran yang dipilih
    $payment_method_id = $_POST['payment_method'];

    // Proses pembelian game
    $result = $prosesUser->buyGame($user_id, $game_id, $payment_method_id);
    $message = $result; // Menampilkan hasil transaksi
}

// Mendapatkan status transaksi terbaru
$transaction_status = $prosesUser->getTransactionStatus($user_id);

// Membuat objek ProsesAdmin
$prosesAdmin = new ProsesAdmin();
$games = $prosesAdmin->getAllGames(); // Mengambil data semua game
$paymentMethods = $prosesAdmin->getAllPaymentMethods(); // Mendapatkan semua metode pembayaran
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Game Store</title>
    <link rel="stylesheet" href="game-card-user.css" />
</head>

<body>
    <!-- Navbar -->
    <header>
        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="../game-card-user/game-card-user.php">Browse Games</a></li>
                <li><a href="logout.php">Logout</a></li>
                <li><a href="user-histroy.php">Riwayat Transaksi</a></li>

            </ul>
        </nav>
        </nav>
    </header>

    <!-- Pesan Transaksi -->
    <div class="message">
        <?php
        if ($message != "") {
            echo "<p>$message</p>";
        }
        ?>
    </div>

    <!-- Status Transaksi Pengguna -->
    <div class="status">
        <p>Status Transaksi Terbaru Anda: <?php echo htmlspecialchars($transaction_status); ?></p>
    </div>

    <!-- Game List Section -->
    <section class="game-list">
        <?php
        if (count($games) > 0) {
            foreach ($games as $game) {
                echo '<div class="game-card">';
                echo '<img src="' . htmlspecialchars($game['image_path']) . '" alt="' . htmlspecialchars($game['title']) . '" />';
                echo '<h2>' . htmlspecialchars($game['title']) . '</h2>';
                echo '<p>Genre: ' . htmlspecialchars($game['genre']) . '</p>';
                echo '<p>Price: $' . htmlspecialchars($game['price']) . '</p>';

                // Form untuk membeli game
                echo '<form method="POST">';
                echo '<input type="hidden" name="game_id" value="' . $game['id'] . '">';

                // Dropdown untuk memilih metode pembayaran
                echo '<label for="payment_method">Pilih Metode Pembayaran:</label>';
                echo '<select name="payment_method" id="payment_method" required>';
                foreach ($paymentMethods as $method) {
                    echo '<option value="' . htmlspecialchars($method['id']) . '">';
                    echo htmlspecialchars($method['name']) . ' - ' . htmlspecialchars($method['description']);
                    echo '</option>';
                }
                echo '</select>';

                echo '<button type="submit" name="buy_game" class="buy-game">BUY</button>';
                echo '</form>';

                echo '</div>';
            }
        } else {
            echo '<p>No games available</p>';
        }
        ?>
    </section>

</body>

</html>