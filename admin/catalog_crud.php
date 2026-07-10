<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

function uploadGambarPaket() {
    $target_dir = "../uploads/catalog/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    if ($_FILES['gambar']['error'] === 4) return null;
    
    $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '', basename($_FILES["gambar"]["name"]));
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    $check = getimagesize($_FILES["gambar"]["tmp_name"]);
    if ($check === false) return false;
    if ($_FILES["gambar"]["size"] > 5000000) return false;
    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) return false;
    
    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) return $file_name;
    return false;
}

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("SELECT gambar FROM paket WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    
    if ($data['gambar'] && file_exists("../uploads/catalog/" . $data['gambar'])) {
        unlink("../uploads/catalog/" . $data['gambar']);
    }
    
    $stmt = $conn->prepare("DELETE FROM paket WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    header('Location: catalog_crud.php');
    exit;
}

// INSERT & UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_paket = $_POST['nama_paket'];
    $deskripsi = $_POST['deskripsi'];
    $durasi = $_POST['durasi'];
    $cetak = $_POST['cetak'];
    $aksesoris = $_POST['aksesoris'];
    $harga = (int)$_POST['harga'];
    
    if (isset($_POST['id']) && $_POST['id'] > 0) {
        // UPDATE
        $id = (int)$_POST['id'];
        $gambar_baru = uploadGambarPaket();
        
        if ($gambar_baru) {
            $stmt = $conn->prepare("SELECT gambar FROM paket WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $old = $result->fetch_assoc();
            $stmt->close();
            
            if ($old['gambar'] && file_exists("../uploads/catalog/" . $old['gambar'])) {
                unlink("../uploads/catalog/" . $old['gambar']);
            }
            
            $stmt = $conn->prepare("UPDATE paket SET nama_paket=?, deskripsi=?, durasi=?, cetak=?, aksesoris=?, harga=?, gambar=? WHERE id=?");
            $stmt->bind_param("sssssisi", $nama_paket, $deskripsi, $durasi, $cetak, $aksesoris, $harga, $gambar_baru, $id);
        } else {
            $stmt = $conn->prepare("UPDATE paket SET nama_paket=?, deskripsi=?, durasi=?, cetak=?, aksesoris=?, harga=? WHERE id=?");
            $stmt->bind_param("sssssii", $nama_paket, $deskripsi, $durasi, $cetak, $aksesoris, $harga, $id);
        }
        $stmt->execute();
        $stmt->close();
        
    } else {
        // INSERT
        $gambar = uploadGambarPaket();
        
        if ($gambar) {
            $stmt = $conn->prepare("INSERT INTO paket (nama_paket, deskripsi, durasi, cetak, aksesoris, harga, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssis", $nama_paket, $deskripsi, $durasi, $cetak, $aksesoris, $harga, $gambar);
        } else {
            $stmt = $conn->prepare("INSERT INTO paket (nama_paket, deskripsi, durasi, cetak, aksesoris, harga) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssi", $nama_paket, $deskripsi, $durasi, $cetak, $aksesoris, $harga);
        }
        $stmt->execute();
        $stmt->close();
    }
    
    header('Location: catalog_crud.php');
    exit;
}

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM paket WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_data = $result->fetch_assoc();
    $stmt->close();
}

$paket_list = mysqli_query($conn, "SELECT * FROM paket ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Katalog - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fb; }
        .admin-container { display: flex; min-height: 100vh; }
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 25px 20px;
            position: fixed;
            height: 100vh;
        }
        .sidebar h3 { text-align: center; margin-bottom: 35px; }
        .sidebar h3 span { color: #ff6b35; }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 18px;
            margin: 8px 0;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,107,53,0.2); color: white; }
        .sidebar a.active { background: linear-gradient(135deg, #ff6b35, #f39c12); }
        .sidebar a.logout { margin-top: 50px; background: rgba(231,76,60,0.2); color: #e74c3c; }
        .content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }
        .form-card, .table-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #1a1a2e; color: white; border-radius: 10px 10px 0 0; }
        .btn-edit, .btn-delete { padding: 6px 12px; border-radius: 8px; text-decoration: none; margin: 0 3px; font-size: 12px; }
        .btn-edit { background: #f39c12; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-submit { background: linear-gradient(135deg, #ff6b35, #f39c12); color: white; padding: 10px 25px; border: none; border-radius: 50px; cursor: pointer; font-weight: 600; }
        .preview-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
        h1 { margin-bottom: 10px; color: #1a1a2e; }
        .subtitle { margin-bottom: 25px; color: #666; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>📸 <span>PhotoBox</span></h3>
            <a href="index.php">🏠 Dashboard</a>
            <a href="company.php">🏢 Company Profile</a>
            <a href="catalog_crud.php" class="active">📦 Kelola Katalog</a>
            <a href="portfolio_crud.php">🖼️ Kelola Portofolio</a>
            <a href="price_crud.php">💰 Kelola Price List</a>
            <a href="booking_list.php">📋 Daftar Booking</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </div>
        
        <div class="content">
            <h1>📦 Kelola Katalog Paket</h1>
            <p class="subtitle">Tambah, edit, atau hapus paket photo box</p>
            
            <div class="form-card">
                <h3 style="margin-bottom: 20px;"><?= $edit_data ? '✏️ Edit Paket' : '➕ Tambah Paket Baru' ?></h3>
                <form method="POST" enctype="multipart/form-data">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label>Nama Paket</label>
                        <input type="text" name="nama_paket" value="<?= htmlspecialchars($edit_data['nama_paket'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="2" required><?= htmlspecialchars($edit_data['deskripsi'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Durasi</label>
                        <input type="text" name="durasi" value="<?= htmlspecialchars($edit_data['durasi'] ?? '') ?>" required placeholder="Contoh: 2 jam">
                    </div>
                    <div class="form-group">
                        <label>Cetak</label>
                        <input type="text" name="cetak" value="<?= htmlspecialchars($edit_data['cetak'] ?? '') ?>" required placeholder="Contoh: 2 lembar foto + soft file">
                    </div>
                    <div class="form-group">
                        <label>Aksesoris</label>
                        <input type="text" name="aksesoris" value="<?= htmlspecialchars($edit_data['aksesoris'] ?? '') ?>" required placeholder="Contoh: Standar / Lengkap">
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" value="<?= $edit_data['harga'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Gambar Paket</label>
                        <?php if ($edit_data && $edit_data['gambar']): ?>
                            <div><img src="../uploads/catalog/<?= $edit_data['gambar'] ?>" class="preview-img"><br><small style="color:#888;">Kosongkan jika tidak ingin mengganti</small></div>
                        <?php endif; ?>
                        <input type="file" name="gambar" accept="image/*">
                        <small>Format: JPG, PNG, GIF, WebP. Maksimal 5MB</small>
                    </div>
                    <button type="submit" class="btn-submit"><?= $edit_data ? '💾 Update' : '💾 Simpan' ?></button>
                    <?php if ($edit_data): ?>
                        <a href="catalog_crud.php" style="margin-left: 15px; color: #666;">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="table-card">
                <h3 style="margin-bottom: 20px;">📋 Daftar Paket</h3>
                <table>
                    <thead>
                        <tr><th>ID</th><th>Gambar</th><th>Nama Paket</th><th>Durasi</th><th>Harga</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($paket_list)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?php if ($row['gambar'] && file_exists("../uploads/catalog/" . $row['gambar'])): ?><img src="../uploads/catalog/<?= $row['gambar'] ?>" class="preview-img"><?php else: ?>-<?php endif; ?></td>
                            <td><strong><?= htmlspecialchars($row['nama_paket']) ?></strong></td>
                            <td><?= htmlspecialchars($row['durasi']) ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td>
                                <a href="?edit=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                                <a href="?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus paket ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>