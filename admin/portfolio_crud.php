<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

function uploadGambarPortofolio() {
    $target_dir = "../uploads/portfolio/";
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

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $result = mysqli_query($conn, "SELECT gambar FROM portofolio WHERE id = $id");
    $data = mysqli_fetch_assoc($result);
    if ($data['gambar'] && file_exists("../uploads/portfolio/" . $data['gambar'])) unlink("../uploads/portfolio/" . $data['gambar']);
    mysqli_query($conn, "DELETE FROM portofolio WHERE id = $id");
    header('Location: portfolio_crud.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $event_date = mysqli_real_escape_string($conn, $_POST['event_date']);
    
    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $id = (int)$_POST['id'];
        $gambar_baru = uploadGambarPortofolio();
        if ($gambar_baru !== null) {
            $result = mysqli_query($conn, "SELECT gambar FROM portofolio WHERE id = $id");
            $old = mysqli_fetch_assoc($result);
            if ($old['gambar'] && file_exists("../uploads/portfolio/" . $old['gambar'])) unlink("../uploads/portfolio/" . $old['gambar']);
            $query = "UPDATE portofolio SET judul='$judul', event_date='$event_date', gambar='$gambar_baru' WHERE id=$id";
        } else {
            $query = "UPDATE portofolio SET judul='$judul', event_date='$event_date' WHERE id=$id";
        }
        mysqli_query($conn, $query);
    } else {
        $gambar = uploadGambarPortofolio();
        if ($gambar) {
            $query = "INSERT INTO portofolio (judul, event_date, gambar) VALUES ('$judul', '$event_date', '$gambar')";
            mysqli_query($conn, $query);
        } else {
            echo "<script>alert('Gambar wajib diisi untuk portofolio baru!');</script>";
        }
    }
    header('Location: portfolio_crud.php');
    exit;
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM portofolio WHERE id = $id"));
}
$portofolio_list = mysqli_query($conn, "SELECT * FROM portofolio ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Portofolio - Admin</title>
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
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>📸 <span>PhotoBox</span></h3>
            <a href="index.php">🏠 Dashboard</a>
            <a href="company.php">🏢 Company Profile</a>
            <a href="catalog_crud.php">📦 Kelola Katalog</a>
            <a href="portfolio_crud.php" class="active">🖼️ Kelola Portofolio</a>
            <a href="price_crud.php">💰 Kelola Price List</a>
            <a href="booking_list.php">📋 Daftar Booking</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </div>
        
        <div class="content">
            <h1>🖼️ Kelola Portofolio</h1>
            <p class="subtitle">Tambah, edit, atau hapus galeri foto event</p>
            
            <div class="form-card">
                <h3 style="margin-bottom: 20px;"><?= $edit_data ? '✏️ Edit Portofolio' : '➕ Tambah Portofolio Baru' ?></h3>
                <form method="POST" enctype="multipart/form-data">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label>Judul Event</label>
                        <input type="text" name="judul" value="<?= $edit_data['judul'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Event</label>
                        <input type="date" name="event_date" value="<?= $edit_data['event_date'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <?php if ($edit_data && $edit_data['gambar']): ?>
                            <div><img src="../uploads/portfolio/<?= $edit_data['gambar'] ?>" class="preview-img"><br><small style="color:#888;">Kosongkan jika tidak ingin mengganti</small></div>
                        <?php endif; ?>
                        <input type="file" name="gambar" accept="image/*" <?= !$edit_data ? 'required' : '' ?>>
                        <small>Format: JPG, PNG, GIF, WebP. Maksimal 5MB</small>
                    </div>
                    <button type="submit" class="btn-submit"><?= $edit_data ? '💾 Update' : '💾 Simpan' ?></button>
                    <?php if ($edit_data): ?>
                        <a href="portfolio_crud.php" style="margin-left: 15px; color: #666;">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="table-card">
                <h3 style="margin-bottom: 20px;">📋 Daftar Portofolio</h3>
                <table>
                    <thead>
                        <tr><th>ID</th><th>Gambar</th><th>Judul</th><th>Tanggal Event</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($portofolio_list)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?php if ($row['gambar'] && file_exists("../uploads/portfolio/" . $row['gambar'])): ?><img src="../uploads/portfolio/<?= $row['gambar'] ?>" class="preview-img"><?php else: ?>-<?php endif; ?></td>
                            <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                            <td><?= date('d/m/Y', strtotime($row['event_date'])) ?></td>
                            <td>
                                <a href="?edit=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                                <a href="?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus portofolio ini?')">Hapus</a>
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