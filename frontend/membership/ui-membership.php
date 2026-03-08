<html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE-edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>GAMING</title>
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet"/>
        <link rel="stylesheet" href="../navbar.css">
        <link rel="stylesheet" href="./style-membership.css">
    </head>
    <body>
        <?php include '../navbar-user.php'; ?>
        <section class="home" id="home">
         <div class="home-content"> 

            <h3>Join Our</h3>
            <h1>Membership</h1>
            <h3><span class="multiple-text">Get Your 20% Discount</span></h3>

            <p>
                Kini saatnya Anda bergabung dengan membership eksklusif kami! Dengan hanya <b>Rp129.000/bulan</b>, 
                Anda bisa menikmati berbagai keuntungan yang tidak bisa Anda dapatkan di tempat lain.
            </p>

            <a href="ui-membership-payment.php" class="btn">Join Membership</a>
         </div>
         
         <div class="home-img">
            <span class="bg-blur"></span>
            <img src="../../assets/cs.png" alt="Home Image">
            <span class="bg-blur"></span>
        </div>
        </section>

        <section class="benefit">
            <div class="benefit-content">
                <h2 class="section-header">OUR BENEFITS</h2>
            </div>
            <div class="benefit-grid">
                <div class="benefit-card">
                    <span><i class="ri-discount-percent-fill"></i></span>
                    <h4>Get Your 20% Discount</h4>
                    <p>Nikmati potongan harga besar di setiap pembelian game favorit Anda.</p>
                </div>
            
            <div class="benefit-card">
                <span><i class="ri-gamepad-fill"></i></span>
                <h4>Exclusive Access Privilege</h4>
                <p>Akses eksklusif ke game-game terbaru sebelum dirilis secara umum.</p>
            </div>
            <div class="benefit-card">
                <span><i class="ri-mail-ai-fill"></i></span>
                <h4>Special Offers</h4>
                <p>Dapatkan game premium dan konten tambahan dengan harga yang jauh lebih murah.</p>
            </div>
            <div class="benefit-card">
                <span><i class="ri-customer-service-2-fill"></i></span>
                    <h4>Priority Support</h4>
                        <p>Jika Anda memiliki masalah atau pertanyaan, tim kami siap membantu Anda dengan cepat dan efisien.</p>
                    </div>
            <span class="bg-blur"></span>     
            </div>
        </section>
        <section class="class-container">
            <div class="class-img">
                <span class="bg-blur"></span>
                <img src="../../assets/why.jpg" alt="class" class="class-img1">
                <img src="../../assets/whyy.jpeg" alt="class" class="class-img2">
            </div>
            <div class="class-content">
                <h2 class="section-header">WHY JOIN US?</h2>
                <p>
                    Jangan lewatkan kesempatan emas! Bergabunglah dengan membership toko game kami seharga Rp129.000 per bulan dan nikmati diskon 20% di setiap pembelian game, akses awal ke game terbaru, penawaran khusus, serta dukungan pelanggan prioritas. Nikmati pengalaman bermain game yang lebih baik, lebih murah, dan lebih istimewa. Daftar sekarang dan rasakan semua manfaatnya!
                </p>
                <a href="ui-membership-payment.php" class="btn">Join Now</a>
            </div>
        </section>
        
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script>const typed = new Typed('.multiple-text', {
        strings: ['Get Your 20% Discount', 'Exclusive Access Privilege','Special Offers','Priority Support'],
        typeSpeed: 40,
        backSpeed: 40,
        backDelay: 1000,
        loop: true,
      });</script>
    </body>
</html>