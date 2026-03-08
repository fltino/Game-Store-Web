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

  if (strpos($result, 'Pembelian berhasil') !== false) {
    $_SESSION['transaction_message'] = $result; // Simpan pesan transaksi ke session
    header('Location: transaction-details.php'); // Redirect ke halaman transaksi
    exit();
  }

  $message = $result; // Jik  gagal, tampilkan pesan di halaman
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
  <link rel="stylesheet" href="user-card.css" />
  <link rel="stylesheet" href="../navbar.css" />
</head>

<body>
  <?php include '../navbar-user.php'; ?>


  <!-- Pesan Transaksi -->
  <div class="message">
    <?php
    if ($message != "") {
      echo "<p>$message</p>";
    }
    ?>
  </div>

  <!-- Game List Section -->
  <section class="game-list">
    <?php
    $isMember = $prosesUser->isMember($user_id);
    if (count($games) > 0) {
      foreach ($games as $game) {
        // Hitung harga diskon jika pengguna adalah anggota
        $originalPrice = $game['price'];
        $discountedPrice = $isMember ? $originalPrice * 0.8 : $originalPrice;

        echo '<div class="card">';
        echo '<img src="' . htmlspecialchars($game['image_path']) . '" alt="' . htmlspecialchars($game['title']) . '" />';
        echo '<div class="card-body">';
        echo '<span class="title">' . htmlspecialchars($game['title']) . '</span>';

        if ($isMember) {
          echo '<span class="price">Rp ' . number_format($discountedPrice, 0, ',', '.') . ' <small>(Asli: Rp ' . number_format($originalPrice, 0, ',', '.') . ')</small></span>';
        } else {
          echo '<span class="price">Rp ' . number_format($originalPrice, 0, ',', '.') . '</span>';
        }

        echo '<form method="POST">';
        echo '<input type="hidden" name="game_id" value="' . $game['id'] . '">';
        echo '<label for="payment_method">Metode Pembayaran:</label>';
        echo '<select name="payment_method" id="payment_method" required>';
        foreach ($paymentMethods as $method) {
          echo '<option value="' . htmlspecialchars($method['id']) . '">';
          echo htmlspecialchars($method['name']) . ' - ' . htmlspecialchars($method['description']);
          echo '</option>';
        }
        echo '</select>';
        echo '<button type="submit" name="buy_game" class="buy-game">Beli Sekarang</button>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
      }
    }
    ?>

<script src="game-card-user.js"></script>

</body>

</html>