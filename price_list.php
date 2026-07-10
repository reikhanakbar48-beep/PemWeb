<?php
require_once 'config/database.php';

$company = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM company_profile WHERE id = 1"));
$paket = mysqli_query($conn, "SELECT * FROM paket ORDER BY id ASC");
$addons = mysqli_query($conn, "SELECT * FROM add_ons ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Price List - <?= htmlspecialchars($company['company_name']) ?></title>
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
                <li><a href="price_list.php" class="active">Price List</a></li>
                <li><a href="booking.php">Booking</a></li>
                <li><a href="kontak.php">Kontak</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h3>Daftar Harga</h3>
            <div class="underline"></div>
            <p>Harga sudah termasuk operator, peralatan, dan aksesoris</p>
        </div>
        
        <h3 style="margin-top: 20px;">🎁 Paket Photo Box</h3>
        <table class="price-table">
            <thead>
                <tr>
                    <th>Paket</th>
                    <th>Durasi</th>
                    <th>Cetak</th>
                    <th>Aksesoris</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($paket) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($paket)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['nama_paket']) ?></strong><br><small><?= htmlspecialchars($row['deskripsi']) ?></small></td>
                        <td><?= htmlspecialchars($row['durasi']) ?></td>
                        <td><?= htmlspecialchars($row['cetak']) ?></td>
                        <td><?= htmlspecialchars($row['aksesoris']) ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align: center;">Belum ada data paket</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <h3 style="margin-top: 40px;">➕ Add-Ons (Tambahan)</h3>
        <table class="price-table">
            <thead>
                <tr><th>Item</th><th>Keterangan</th><th>Harga</th></tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($addons) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($addons)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_item']) ?></td>
                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align: center;">Belum ada data add-ons</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div style="text-align: center; margin-top: 40px;">
            <p style="color: var(--gray-600);">📞 Untuk informasi lebih lanjut, silakan hubungi kami melalui WhatsApp atau email</p>
            <a href="booking.php" class="btn" style="margin-top: 20px;">Booking Sekarang</a>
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