<html>
    <head>
        <link rel="stylesheet" href="../frontend/membership/style-payment.css">
    </head>
    <body>
        <?php
    // Sertakan file koneksi database
    include('config-membership.php'); // Sesuaikan path ke config.php jika perlu

    // Ambil data dari form
    $email = $_POST['email'];
    $password = $_POST['password'];
    $payment_method = $_POST['payment_method'];

    // Harga membership
    $membership_price = 129000;

    // Cek apakah email dan password valid
    $query = "SELECT * FROM loginusers WHERE email = :email AND password = :password";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Jika user ditemukan
    if ($user) {
    // Simpan transaksi pembayaran membership ke tabel transaksimembership
    $query_transaksi = "INSERT INTO transaksimembership (user_id, total_price, payment_method) 
                        VALUES (:user_id, :total_price, :payment_method)";
    $stmt_transaksi = $conn->prepare($query_transaksi);
    $stmt_transaksi->bindParam(':user_id', $user['id']);
    $stmt_transaksi->bindParam(':total_price', $membership_price); // Harga membership
    $stmt_transaksi->bindParam(':payment_method', $payment_method);
    $stmt_transaksi->execute();

    // Update membership menjadi 'yes' dan set expired date menjadi satu bulan dari sekarang
    $membership_expired = date('Y-m-d', strtotime('+1 month'));
    $query_update_membership = "UPDATE loginusers SET membership = 'yes', membership_expired = :expired_date WHERE id = :user_id";
    $stmt_update = $conn->prepare($query_update_membership);
    $stmt_update->bindParam(':user_id', $user['id']);
    $stmt_update->bindParam(':expired_date', $membership_expired);
    $stmt_update->execute();

    // Tampilkan pesan sukses
    echo "
    <div class='transaction-container success'>
        <h2>Transaksi Berhasil!</h2>
        <p>Pembayaran membership berhasil. Membership Anda aktif hingga <strong>$membership_expired</strong>.</p>
        <a href='../frontend/home-user/index.php' class='btn-back'>Kembali ke Beranda</a>
    </div>";
    } else {
    // Tampilkan pesan gagal
    echo "
    <div class='transaction-container error'>
        <h2>Transaksi Gagal</h2>
        <p>Email atau password salah. Silakan coba lagi.</p>
        <a href='../frontend/home-user/index.php' class='btn-back'>Kembali ke Pembayaran</a>
    </div>";
    }
    ?>

    </body>
</html>
