<?php
require_once 'config/database.php';

$company = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM company_profile WHERE id = 1"));
$paket = mysqli_query($conn, "SELECT * FROM paket ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Paket - <?= htmlspecialchars($company['company_name']) ?></title>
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
                <li><a href="katalog.php" class="active">Katalog</a></li>
                <li><a href="portofolio.php">Portofolio</a></li>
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
            <h3>Katalog Paket Photo Box</h3>
            <div class="underline"></div>
            <p>Pilih paket yang sesuai dengan kebutuhan acara Anda</p>
        </div>
        
        <div class="katalog-grid">
            <?php if (mysqli_num_rows($paket) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($paket)): ?>
                <div class="paket-card">
                    <div class="image-wrapper">
                        <?php if ($row['gambar'] && file_exists("uploads/catalog/" . $row['gambar'])): ?>
                            <img src="uploads/catalog/<?= $row['gambar'] ?>" alt="<?= $row['nama_paket'] ?>">
                        <?php else: ?>
                            <img src="https://placehold.co/600x400/1a1a2e/ff6b35?text=<?= urlencode($row['nama_paket']) ?>" alt="<?= $row['nama_paket'] ?>">
                        <?php endif; ?>
                    </div>
                    <h3><?= htmlspecialchars($row['nama_paket']) ?></h3>
                    <p><?= htmlspecialchars($row['deskripsi']) ?></p>
                    <p>📅 Durasi: <?= htmlspecialchars($row['durasi']) ?></p>
                    <p>🖨️ Cetak: <?= htmlspecialchars($row['cetak']) ?></p>
                    <p>🎭 Aksesoris: <?= htmlspecialchars($row['aksesoris']) ?></p>
                    <p class="harga">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                    <a href="booking.php" class="btn">Pesan Sekarang</a>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1;">Belum ada paket tersedia. Silakan tambahkan paket melalui admin panel.</p>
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