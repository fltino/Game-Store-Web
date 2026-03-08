<?php
session_start();

require_once '../../backend/proses-admin.php';

$prosesAdmin = new ProsesAdmin();
$games = $prosesAdmin->getAllGames();

// Handle upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload'])) {
  $imagePath = $prosesAdmin->uploadImage($_FILES['game-image']);
  if (strpos($imagePath, 'data:image') === false) {
    echo "<p>$imagePath</p>";
  } else {
    $result = $prosesAdmin->uploadGame($_POST['game-title'], $_POST['genre'], $_POST['price'], $imagePath);
    if ($result === true) { header("Location: game-card-admin.php"); exit(); }
    else echo "<p>$result</p>";
  }
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
  $game_id = $_POST['game_id'];
  $game = $prosesAdmin->getGameById($game_id);
  $image = $_FILES['game-image'];
  if ($image['error'] == UPLOAD_ERR_NO_FILE) {
    $imagePath = $game['image_path'];
  } else {
    $imagePath = $prosesAdmin->uploadImage($image);
  }
  $result = $prosesAdmin->updateGame($game_id, $_POST['game-title'], $_POST['genre'], $_POST['price'], $imagePath);
  if ($result) { header("Location: game-card-admin.php"); exit(); }
  else echo "<p>Gagal mengupdate game.</p>";
}

// Handle delete
if (isset($_GET['delete'])) {
  $prosesAdmin->deleteGame($_GET['delete']);
  header("Location: game-card-admin.php"); exit();
}

// Get edit data if requested
$editGame = null;
if (isset($_GET['edit'])) {
  $editGame = $prosesAdmin->getGameById($_GET['edit']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Game Store</title>
  <link rel="stylesheet" href="admin.css" />
  <link rel="stylesheet" href="../navbar.css" />
</head>

<body>
  <?php include '../navbar-admin.php'; ?>

  <!-- Button to open popup -->
  <div class="add-game-container">
    <button id="openPopup" class="btn-add-game">+ Add New Game</button>
  </div>

  <!-- Popup Form -->
  <div id="popupForm" class="popup-overlay">
    <div class="popup-content">
      <span class="close-popup" id="closePopup">&times;</span>
      <h2>Unggah Game Baru</h2>
      <form method="POST" action="game-card-admin.php" enctype="multipart/form-data">
        <label for="game-title">Judul Game:</label>
        <input type="text" id="game-title" name="game-title" required />

        <label for="genre">Genre:</label>
        <input type="text" id="genre" name="genre" required />

        <label for="price">Harga:</label>
        <input type="text" id="price" name="price" required />

        <label for="game-image">Pilih Gambar:</label>
        <input type="file" id="game-image" name="game-image" accept="image/*" required />

        <button type="submit" name="upload">Unggah Game</button>
      </form>
    </div>
  </div>

  <!-- Edit Game Popup -->
  <div id="editPopupForm" class="popup-overlay" <?php if($editGame): ?>style="display:flex"<?php endif; ?>>
    <div class="popup-content">
      <span class="close-popup" id="closeEditPopup">&times;</span>
      <h2>Edit Game</h2>
      <form method="POST" action="game-card-admin.php" enctype="multipart/form-data">
        <input type="hidden" name="game_id" value="<?php echo $editGame ? $editGame['id'] : ''; ?>">
        <label>Judul Game:</label>
        <input type="text" name="game-title" value="<?php echo $editGame ? htmlspecialchars($editGame['title']) : ''; ?>" required />
        <label>Genre:</label>
        <input type="text" name="genre" value="<?php echo $editGame ? htmlspecialchars($editGame['genre']) : ''; ?>" required />
        <label>Harga:</label>
        <input type="text" name="price" value="<?php echo $editGame ? htmlspecialchars($editGame['price']) : ''; ?>" required />
        <label>Gambar Baru (Opsional):</label>
        <input type="file" name="game-image" accept="image/*" />
        <button type="submit" name="update">Update Game</button>
      </form>
    </div>
  </div>

  <!-- Game List Section -->
  <section class="game-list">
      <?php
      // Cek apakah ada game
      if (count($games) > 0) {
        foreach ($games as $game) {
          echo '<div class="game-card">';
          echo '<img src="' . htmlspecialchars($game['image_path']) . '" alt="' . htmlspecialchars($game['title']) . '" />';
          echo '<div class="game-card-body">';
          echo '<h2>' . htmlspecialchars($game['title']) . '</h2>';
          echo '<p>Genre: ' . htmlspecialchars($game['genre']) . '</p>';
          echo '<p>Harga: <span>Rp ' . number_format($game['price'], 0, ',', '.') . '</span></p>';
          echo '<div class="game-card-actions">';
          echo '<a href="?delete=' . $game['id'] . '" class="delete-game" onclick="return confirm(\'Hapus game ini?\')" >Delete</a>';
          echo '<a href="?edit=' . $game['id'] . '" class="edit-game">Edit</a>';
          echo '</div>';
          echo '</div>';
          echo '</div>';
        }
      } else {
        echo '<p>Belum ada game tersedia.</p>';
      }
      ?>
    </section>
  </header>

  <script>
    const openPopup = document.getElementById('openPopup');
    const closePopup = document.getElementById('closePopup');
    const popupForm = document.getElementById('popupForm');
    const closeEditPopup = document.getElementById('closeEditPopup');
    const editPopupForm = document.getElementById('editPopupForm');

    openPopup.addEventListener('click', () => { popupForm.style.display = 'flex'; });
    closePopup.addEventListener('click', () => { popupForm.style.display = 'none'; });
    popupForm.addEventListener('click', (e) => { if (e.target === popupForm) popupForm.style.display = 'none'; });

    closeEditPopup.addEventListener('click', () => { editPopupForm.style.display = 'none'; });
    editPopupForm.addEventListener('click', (e) => { if (e.target === editPopupForm) editPopupForm.style.display = 'none'; });
  </script>

  <!-- Footer -->
</body>

</html>