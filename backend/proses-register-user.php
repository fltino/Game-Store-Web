<?php
require_once 'Config.php'; // Koneksi ke database

class User
{
    private $conn;

    public function __construct()
    {
        $config = new Config();
        $this->conn = $config->getConnection();
    }

    public function registerUser($fullname, $email, $username, $password)
    {
        try {
            // Query untuk menyimpan data user tanpa hash password
            $query = "INSERT INTO loginusers (fullname, email, username, password) 
                      VALUES (:fullname, :email, :username, :password)";

            $stmt = $this->conn->prepare($query);

            // Bind parameter
            $stmt->bindParam(':fullname', $fullname);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $password);

            // Eksekusi query
            if ($stmt->execute()) {
                echo "login berhasil";
                header("Location: ../frontend/login-user/login-user.php"); // Arahkan ke halaman login
            } else {
                return "Registrasi gagal!";
            }
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }
}

// Contoh penggunaan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password']; // Tanpa hashing password

    $user = new User();
    $message = $user->registerUser($fullname, $email, $username, $password);
    echo $message; // Tampilkan pesan
}
