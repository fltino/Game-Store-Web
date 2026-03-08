<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Game Store</title>
  <link rel="stylesheet" href="styles.css" />
  <link rel="stylesheet" href="../navbar.css" />
</head>

<body>
  <?php include '../navbar-admin.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h2>🎮 GameStore Admin</h2>
      <p>Kelola game, transaksi, dan verifikasi pembayaran dengan mudah</p>
      <a href="../game-card/game-card-admin.php" class="cta-button">Kelola Game</a>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="stats">
    <div class="stat-card">
      <div class="stat-icon">🎮</div>
      <h3>Kelola Game</h3>
      <p>Tambah, edit, dan hapus game</p>
      <a href="../game-card/game-card-admin.php" class="stat-link">Buka →</a>
    </div>
    <div class="stat-card">
      <div class="stat-icon">✅</div>
      <h3>Verifikasi</h3>
      <p>Verifikasi transaksi pending</p>
      <a href="../game-card/verifikasi-admin.php" class="stat-link">Buka →</a>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📊</div>
      <h3>History Transaksi</h3>
      <p>Lihat semua riwayat transaksi</p>
      <a href="../game-card/riwayat-transaksi-admin.php" class="stat-link">Buka →</a>
    </div>
  </section>

  <!-- Footer Section -->
  <footer>
    <p>&copy; 2024 Game Store. All Rights Reserved.</p>
  </footer>
</body>

</html>