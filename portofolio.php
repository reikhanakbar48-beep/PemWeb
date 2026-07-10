<?php
require_once 'config/database.php';

$company = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM company_profile WHERE id = 1"));
$portofolio = mysqli_query($conn, "SELECT * FROM portofolio ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - <?= htmlspecialchars($company['company_name']) ?></title>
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
                <li><a href="portofolio.php" class="active">Portofolio</a></li>
                <li><a href="price_list.php">Price List</a></li>
                <li><a href="booking.php">Booking</a></li>
                <li><a href="kontak.php">Kontak</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h3>Portofolio Foto</h3>
            <div class="underline"></div>
            <p>Hasil dokumentasi dari berbagai event bersama <?= htmlspecialchars($company['company_name']) ?></p>
        </div>
        
        <div class="portofolio-grid">
            <?php if (mysqli_num_rows($portofolio) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($portofolio)): ?>
                <div class="portofolio-item">
                    <?php if ($row['gambar'] && file_exists("uploads/portfolio/" . $row['gambar'])): ?>
                        <img src="uploads/portfolio/<?= $row['gambar'] ?>" alt="<?= $row['judul'] ?>">
                    <?php else: ?>
                        <img src="https://placehold.co/600x400/1a1a2e/ff6b35?text=<?= urlencode($row['judul']) ?>" alt="<?= $row['judul'] ?>">
                    <?php endif; ?>
                    <p><?= htmlspecialchars($row['judul']) ?></p>
                    <small><?= date('d F Y', strtotime($row['event_date'])) ?></small>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1;">Belum ada portofolio. Silakan tambahkan melalui admin panel.</p>
            <?php endif; ?>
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