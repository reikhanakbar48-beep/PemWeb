<?php
require_once 'config/database.php';

$company = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM company_profile WHERE id = 1"));
$paket = mysqli_query($conn, "SELECT * FROM paket ORDER BY id ASC LIMIT 4");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($company['company_name']) ?> - Photo Box Profesional</title>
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="katalog.php">Katalog</a></li>
                <li><a href="portofolio.php">Portofolio</a></li>
                <li><a href="price_list.php">Price List</a></li>
                <li><a href="booking.php">Booking</a></li>
                <li><a href="kontak.php">Kontak</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">✨ Premium Photo Box Service ✨</div>
            <h2>Abadikan Momen Terbaikmu<br>dengan Photo Box</h2>
            <p>Photo box profesional untuk berbagai acara: pernikahan, ulang tahun, corporate event, dan masih banyak lagi</p>
            <div class="hero-buttons">
                <a href="booking.php" class="btn">🎉 Booking Sekarang</a>
                <a href="katalog.php" class="btn btn-outline">📦 Lihat Paket</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h3>Tentang Kami</h3>
            <div class="underline"></div>
        </div>
        <p style="text-align: center; max-width: 800px; margin: 0 auto; color: var(--gray-600);">
            <?= nl2br(htmlspecialchars($company['description'])) ?>
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h3>Paket Unggulan</h3>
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
                    <p><?= htmlspecialchars(substr($row['deskripsi'], 0, 80)) ?>...</p>
                    <p>📅 <?= htmlspecialchars($row['durasi']) ?></p>
                    <p class="harga">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                    <a href="booking.php" class="btn">Pesan Sekarang</a>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1;">Belum ada paket tersedia.</p>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="katalog.php" class="btn btn-outline" style="border-color: var(--primary); color: var(--primary);">Lihat Semua Paket →</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h3>Layanan Unggulan</h3>
            <div class="underline"></div>
        </div>
        <div class="layanan-grid">
            <div class="layanan-card">
                <div class="icon">📸</div>
                <h4>Photo Box</h4>
                <p>Berbagai tema menarik untuk foto seru bersama tamu undangan. Lengkap dengan aksesoris dan properti keren.</p>
            </div>
            <div class="layanan-card">
                <div class="icon">🎥</div>
                <h4>Video Booth</h4>
                <p>Rekam pesan singkat dan kesan seru dari tamu undangan. Video bisa langsung dibagikan ke sosial media.</p>
            </div>
            <div class="layanan-card">
                <div class="icon">🖨️</div>
                <h4>Cetak Cepat</h4>
                <p>Foto langsung dicetak dalam hitungan detik. Hasil cetak berkualitas tinggi dengan berbagai ukuran.</p>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <p>📍 <?= nl2br(htmlspecialchars($company['address'])) ?></p>
        <p>📞 WhatsApp: <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $company['phone']) ?>" target="_blank"><?= htmlspecialchars($company['phone']) ?></a> | ✉️ Email: <a href="mailto:<?= $company['email'] ?>"><?= htmlspecialchars($company['email']) ?></a></p>
        <p>🕒 <?= htmlspecialchars($company['operational_hours']) ?></p>
        <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($company['company_name']) ?>. All rights reserved.</p>
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>