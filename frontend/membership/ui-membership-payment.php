<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pembayaran Membership</title>
    <style>
        body {
            font-family: -apple-system, sans-serif;
            background-color: #000;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 400px;
            margin: 150px auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        input, select, button {
            width: 100%;
            max-width: 390px;
            padding: 10px;
            margin: 10px 0;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #9400FF;
            color: black;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #1ed760;
        }
        .container h2{
            text-align: center;
        }

        .navbar {
        display: flex;
        align-items: center;
        background-color: #9400FF; 
        padding: 10px 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .btn-back {
        text-decoration: none;
        color: white;
        background-color: #0056b3; /* Warna biru gelap */
        padding: 10px 15px;
        border-radius: 5px;
        font-size: 16px;
        transition: background-color 0.3s ease;
        }

        .btn-back:hover {
        background-color: #003d80; /* Warna saat hover */
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <a href="ui-membership.php" class="btn-back">Kembali</a>
        </nav>
    </header>
    <div class="container">
        <h2>Payment Membership</h2>

        <form method="POST" action="../../backend/proses-payment.php">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required><br>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required><br>

            <label for="payment_method">Metode Pembayaran:</label>
            <select name="payment_method" id="payment_method" required>
                <option value="gopay">GoPay</option>
                <option value="shopeepay">ShopeePay</option>
                <option value="ovo">OVO</option>
                <option value="ovo">DANA</option>
            </select><br>

            <button type="submit"><b>Lanjutkan Pembayaran</b></button>
        </form>
    </div>
</body>
</html>
