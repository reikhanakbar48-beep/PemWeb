<?php
require_once 'config/database.php';
$company = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM company_profile WHERE id = 1"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - <?= htmlspecialchars($company['company_name']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="container">
        <div class="logo">
            <?php if ($company['logo_url'] && file_exists("assets/" . $company['logo_url'])): ?>
                <img src="assets/<?= $company['logo_url'] ?>" alt="Logo">
            <?php endif; ?>
            <div>
                <h1><?= htmlspecialchars($company['company_name']) ?></h1>
                <p>Abadikan Momen Terbaikmu</p>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="katalog.php">Katalog</a></li>
                <li><a href="portofolio.php">Portofolio</a></li>
                <li><a href="price_list.php">Price List</a></li>
                <li><a href="booking.php">Booking</a></li>
                <li><a href="kontak.php" class="active">Kontak</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h3>Hubungi Kami</h3>
            <div class="underline"></div>
            <p>Siap membantu Anda 24/7 melalui kontak di bawah ini</p>
        </div>
        
        <div class="kontak-info">
            <div class="kontak-detail">
                <h4>📞 Telepon & WhatsApp</h4>
                <p>📱 <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $company['phone']) ?>" target="_blank" style="color: var(--primary); text-decoration: none;"><?= htmlspecialchars($company['phone']) ?></a></p>
                
                <h4 style="margin-top: 25px;">✉️ Email</h4>
                <p><a href="mailto:<?= $company['email'] ?>" style="color: var(--primary); text-decoration: none;"><?= htmlspecialchars($company['email']) ?></a></p>
                
                <h4 style="margin-top: 25px;">🕒 Jam Operasional</h4>
                <p><?= htmlspecialchars($company['operational_hours']) ?></p>
                
                <h4 style="margin-top: 25px;">📍 Alamat</h4>
                <p><?= nl2br(htmlspecialchars($company['address'])) ?></p>
                
                <h4 style="margin-top: 25px;">📱 Follow Kami</h4>
                <p>
                    <a href="#" style="color: var(--primary); text-decoration: none; margin-right: 15px;">📷 Instagram</a>
                    <a href="#" style="color: var(--primary); text-decoration: none; margin-right: 15px;">🎵 TikTok</a>
                    <a href="#" style="color: var(--primary); text-decoration: none;">📘 Facebook</a>
                </p>
            </div>   
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="booking.php" class="btn">📅 Booking Sekarang</a>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <p>📍 <?= nl2br(htmlspecialchars($company['address'])) ?></p>
        <p>📞 WhatsApp: <?= htmlspecialchars($company['phone']) ?> | ✉️ Email: <?= htmlspecialchars($company['email']) ?></p>
        <p>🕒 <?= htmlspecialchars($company['operational_hours']) ?></p>
        <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($company['company_name']) ?>. All rights reserved.</p>
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>