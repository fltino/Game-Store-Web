<?php
require_once 'config.php'; // Sertakan file koneksi database

class ProsesLogin
{
    private $db;

    public function __construct()
    {
        $this->db = (new Config())->getConnection();
    }

    public function login($username, $password)
    {
        $sql = "SELECT * FROM loginusers WHERE username = :username";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':username', $username);

        try {
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Verifikasi password plaintext
                if ($password === $user['password']) {
                    // Password valid, simpan session user
                    session_start();
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['fullname'] = $user['fullname'];

                    // Redirect ke halaman utama
                    header("Location: ../frontend/home-user/index.php");
                    exit();
                } else {
                    return "Password salah!";
                }
            } else {
                return "Username tidak ditemukan!";
            }
        } catch (PDOException $e) {
            return "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}

// Proses form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $login = new ProsesLogin();
    $result = $login->login($username, $password);
    echo $result; // Menampilkan hasil login
}
