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
  <?php include '../navbar-user.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h2>Welcome to GameStore</h2>
      <p>Your one-stop shop for all the best games!</p>
      <a href="../membership/ui-membership.php" class="cta-button">Join Membership</a>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features">
    <div class="feature">
      <div class="feature-icon">🎮</div>
      <h3>Latest Releases</h3>
      <p>Stay updated with the latest releases in the gaming world!</p>
    </div>
    <div class="feature">
      <div class="feature-icon">💰</div>
      <h3>Exclusive Deals</h3>
      <p>Get the best deals and offers on your favorite games.</p>
    </div>
    <div class="feature">
      <div class="feature-icon">👥</div>
      <h3>Join Our Community</h3>
      <p>Be a part of an ever-growing gaming community!</p>
    </div>
  </section>

  <!-- Call to Action Section -->
  <section class="cta-section">
    <a href="../game-card/game-card-user.php" class="cta-button">Browse Our Games</a>
  </section>

  <!-- Footer Section -->
  <footer>
    <p>&copy; 2024 Game Store. All Rights Reserved.</p>
  </footer>
</body>

</html>