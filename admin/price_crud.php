<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM add_ons WHERE id = $id");
    header('Location: price_crud.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_item = mysqli_real_escape_string($conn, $_POST['nama_item']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $harga = (int)$_POST['harga'];
    
    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $id = (int)$_POST['id'];
        $query = "UPDATE add_ons SET nama_item='$nama_item', keterangan='$keterangan', harga=$harga WHERE id=$id";
        mysqli_query($conn, $query);
    } else {
        $query = "INSERT INTO add_ons (nama_item, keterangan, harga) VALUES ('$nama_item', '$keterangan', $harga)";
        mysqli_query($conn, $query);
    }
    header('Location: price_crud.php');
    exit;
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM add_ons WHERE id = $id"));
}
$addons_list = mysqli_query($conn, "SELECT * FROM add_ons ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Price List - Admin</title>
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
        h1 { margin-bottom: 10px; color: #1a1a2e; }
        .subtitle { margin-bottom: 25px; color: #666; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>📸 <span>PhotoBox</span></h3>
            <a href="index.php">🏠 Dashboard</a>
            <a href="company.php">🏢 Company Profile</a>
            <a href="catalog_crud.php">📦 Kelola Katalog</a>
            <a href="portfolio_crud.php">🖼️ Kelola Portofolio</a>
            <a href="price_crud.php" class="active">💰 Kelola Price List</a>
            <a href="booking_list.php">📋 Daftar Booking</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </div>
        
        <div class="content">
            <h1>💰 Kelola Price List (Add-Ons)</h1>
            <p class="subtitle">Tambah, edit, atau hapus item add-ons</p>
            
            <div class="form-card">
                <h3 style="margin-bottom: 20px;"><?= $edit_data ? '✏️ Edit Add-On' : '➕ Tambah Add-On Baru' ?></h3>
                <form method="POST">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label>Nama Item</label>
                        <input type="text" name="nama_item" value="<?= $edit_data['nama_item'] ?? '' ?>" required placeholder="Contoh: Cetak 4R">
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" value="<?= $edit_data['keterangan'] ?? '' ?>" placeholder="Contoh: Per lembar tambahan">
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" value="<?= $edit_data['harga'] ?? '' ?>" required>
                    </div>
                    <button type="submit" class="btn-submit"><?= $edit_data ? '💾 Update' : '💾 Simpan' ?></button>
                    <?php if ($edit_data): ?>
                        <a href="price_crud.php" style="margin-left: 15px; color: #666;">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="table-card">
                <h3 style="margin-bottom: 20px;">📋 Daftar Add-Ons</h3>
                <table>
                    <thead>
                        <tr><th>ID</th><th>Nama Item</th><th>Keterangan</th><th>Harga</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($addons_list)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['nama_item']) ?></strong></td>
                            <td><?= htmlspecialchars($row['keterangan']) ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td>
                                <a href="?edit=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                                <a href="?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus add-on ini?')">Hapus</a>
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