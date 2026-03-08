<?php
require_once '../../backend/proses-admin.php'; // Termasuk file untuk kelas ProsesAdmin

// Membuat objek ProsesAdmin
$prosesAdmin = new ProsesAdmin();

// Cek apakah ada ID game yang diberikan dalam URL
if (isset($_GET['id'])) {
    $game_id = $_GET['id'];
    // Ambil data game berdasarkan ID
    $game = $prosesAdmin->getGameById($game_id);
}

// Proses jika form di-submit untuk update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $title = $_POST['game-title'];
    $genre = $_POST['genre'];
    $price = $_POST['price'];
    $image = $_FILES['game-image'];

    // Cek apakah ada gambar baru yang diunggah
    if ($image['error'] == UPLOAD_ERR_NO_FILE) {
        // Jika tidak ada gambar baru, gunakan gambar lama
        $imagePath = $game['image_path'];
    } else {
        // Jika ada gambar baru, upload gambar baru
        $imagePath = $prosesAdmin->uploadImage($image);
        if (is_string($imagePath)) {
            echo "<p>$imagePath</p>";
            return;
        }
    }

    // Proses update game
    $updateResult = $prosesAdmin->updateGame($game_id, $title, $genre, $price, $imagePath);
    if ($updateResult) {
        header("Location: game-card-admin.php"); // Redirect setelah berhasil update
        exit();
    } else {
        echo "<p>Gagal mengupdate game.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Game</title>
    <link rel="stylesheet" href="admin.css" />
</head>

<body>
    <header>
        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="../game-card-user/game-card-user.php">Browse Games</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- Edit Game Form -->
    <section class="edit-section">
        <h2>Edit Game: <?php echo htmlspecialchars($game['title']); ?></h2>
        <form method="POST" action="edit-game.php?id=<?php echo $game['id']; ?>" enctype="multipart/form-data">
            <label for="game-title">Judul Game:</label>
            <input type="text" id="game-title" name="game-title" value="<?php echo htmlspecialchars($game['title']); ?>" required /><br /><br />

            <label for="genre">Genre:</label>
            <input type="text" id="genre" name="genre" value="<?php echo htmlspecialchars($game['genre']); ?>" required /><br /><br />

            <label for="price">Harga:</label>
            <input type="text" id="price" name="price" value="<?php echo htmlspecialchars($game['price']); ?>" required /><br /><br />

            <label for="game-image">Pilih Gambar Baru (Optional):</label>
            <input type="file" id="game-image" name="game-image" accept="image/*" /><br /><br />

            <button type="submit" name="update">Update Game</button>
        </form>
    </section>
</body>

</html>