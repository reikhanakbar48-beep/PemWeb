<?php
require_once 'config/database.php';

$company = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM company_profile WHERE id = 1"));
$paket = mysqli_query($conn, "SELECT * FROM paket ORDER BY harga ASC");
$addons = mysqli_query($conn, "SELECT * FROM add_ons ORDER BY harga ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_booking'])) {
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $wa = mysqli_real_escape_string($conn, $_POST["wa"]);
    $tanggal = mysqli_real_escape_string($conn, $_POST["tanggal"]);
    $paket_id = (int)$_POST["paket_id"];
    $catatan = mysqli_real_escape_string($conn, $_POST["catatan"]);
    $total_harga = (int)$_POST["total_harga"];
    
    $addons_selected = isset($_POST['addons']) ? $_POST['addons'] : [];
    $addons_string = implode(',', $addons_selected);
    
    $query = "INSERT INTO bookings (customer_name, customer_email, customer_phone, event_date, paket_id, add_ons_ids, catatan, total_harga, status) 
              VALUES ('$nama', '$email', '$wa', '$tanggal', $paket_id, '$addons_string', '$catatan', $total_harga, 'pending')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Terima kasih $nama! Booking Anda berhasil. Admin akan segera menghubungi Anda.'); window.location.href='booking.php';</script>";
    } else {
        echo "<script>alert('Gagal melakukan booking: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - <?= htmlspecialchars($company['company_name']) ?></title>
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
                <li><a href="booking.php" class="active">Booking</a></li>
                <li><a href="kontak.php">Kontak</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h3>Form Booking</h3>
            <div class="underline"></div>
            <p>Isi form di bawah ini untuk melakukan pemesanan jasa photo box</p>
        </div>
        
        <div class="booking-form">
            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" required>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>No. WhatsApp</label>
                    <input type="tel" name="wa" required>
                </div>
                
                <div class="form-group">
                    <label>Tanggal Event</label>
                    <input type="date" name="tanggal" required>
                </div>
                
                <div class="form-group">
                    <label>Pilih Paket</label>
                    <select id="paket_id" name="paket_id" required>
                        <option value="">-- Pilih Paket --</option>
                        <?php mysqli_data_seek($paket, 0); while ($row = mysqli_fetch_assoc($paket)): ?>
                        <option value="<?= $row['id'] ?>" data-harga="<?= $row['harga'] ?>">
                            <?= htmlspecialchars($row['nama_paket']) ?> - Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Pilih Add-Ons (boleh lebih dari satu)</label>
                    <select id="addons" name="addons[]" multiple size="4">
                        <?php mysqli_data_seek($addons, 0); while ($row = mysqli_fetch_assoc($addons)): ?>
                        <option value="<?= $row['nama_item'] ?>" data-harga-addon="<?= $row['harga'] ?>">
                            <?= htmlspecialchars($row['nama_item']) ?> (+Rp <?= number_format($row['harga'], 0, ',', '.') ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                    <small>💡 Tekan Ctrl (Windows) atau Cmd (Mac) untuk memilih lebih dari satu</small>
                </div>
                
                <div class="form-group">
                    <label>Catatan (Alamat dan Request)</label>
                    <textarea name="catatan" rows="3" placeholder="Contoh: Alamat lengkap acara, tema yang diinginkan, request khusus..."></textarea>
                </div>
                
                <div class="total-card">
                    <label>💰 TOTAL HARGA</label>
                    <div id="total-harga">Rp 0</div>
                    <input type="hidden" id="total_hidden" name="total_harga" value="0">
                    <small style="color: rgba(255,255,255,0.7);">Total akan berubah otomatis saat Anda memilih paket dan add-ons</small>
                </div>
                
                <button type="submit" name="submit_booking" class="btn" style="width: 100%; margin-top: 10px;">📨 Kirim Booking</button>
            </form>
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

<script>
const paketSelect = document.getElementById('paket_id');
const addonsSelect = document.getElementById('addons');
const totalElement = document.getElementById('total-harga');
const totalHidden = document.getElementById('total_hidden');

function hitungTotal() {
    let total = 0;
    
    const selectedOption = paketSelect.options[paketSelect.selectedIndex];
    if (selectedOption && selectedOption.value) {
        total += parseInt(selectedOption.getAttribute('data-harga')) || 0;
    }
    
    for (let i = 0; i < addonsSelect.selectedOptions.length; i++) {
        total += parseInt(addonsSelect.selectedOptions[i].getAttribute('data-harga-addon')) || 0;
    }
    
    totalElement.innerHTML = `Rp ${total.toLocaleString('id-ID')}`;
    totalHidden.value = total;
}

paketSelect.addEventListener('change', hitungTotal);
addonsSelect.addEventListener('change', hitungTotal);
</script>

<script src="js/script.js"></script>
</body>KO
</html>