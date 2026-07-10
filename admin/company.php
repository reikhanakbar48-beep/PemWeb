<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

// Fungsi upload logo
function uploadLogo() {
    $target_dir = "../assets/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    if ($_FILES['logo']['error'] === 4) {
        return null;
    }
    
    $file_name = 'logo_' . time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '', basename($_FILES["logo"]["name"]));
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    $check = getimagesize($_FILES["logo"]["tmp_name"]);
    if ($check === false) return false;
    if ($_FILES["logo"]["size"] > 2000000) return false;
    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) return false;
    
    if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
        return $file_name;
    }
    return false;
}

$company = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM company_profile WHERE id = 1"));
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $operational_hours = mysqli_real_escape_string($conn, $_POST['operational_hours']);
    
    $logo_baru = uploadLogo();
    
    if ($logo_baru !== null) {
        if ($company['logo_url'] && file_exists("../assets/" . $company['logo_url'])) {
            unlink("../assets/" . $company['logo_url']);
        }
        $update = "UPDATE company_profile SET 
                    company_name = '$company_name',
                    description = '$description',
                    address = '$address',
                    phone = '$phone',
                    email = '$email',
                    operational_hours = '$operational_hours',
                    logo_url = '$logo_baru'
                    WHERE id = 1";
    } else {
        $update = "UPDATE company_profile SET 
                    company_name = '$company_name',
                    description = '$description',
                    address = '$address',
                    phone = '$phone',
                    email = '$email',
                    operational_hours = '$operational_hours'
                    WHERE id = 1";
    }
    
    if (mysqli_query($conn, $update)) {
        $success = "✅ Data company profile berhasil diupdate!";
        $company = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM company_profile WHERE id = 1"));
    } else {
        $error = "❌ Gagal mengupdate data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile - Admin</title>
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
        .sidebar h3 { text-align: center; margin-bottom: 35px; font-size: 22px; }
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
        .form-card {
            background: white;
            padding: 35px;
            border-radius: 24px;
            max-width: 800px;
            margin: 0 auto;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        }
        .success { background: #d4edda; color: #155724; padding: 12px; border-radius: 12px; margin-bottom: 20px; }
        .error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 12px; margin-bottom: 20px; }
        .btn-save { background: linear-gradient(135deg, #ff6b35, #f39c12); color: white; padding: 12px 30px; border: none; border-radius: 50px; cursor: pointer; font-weight: 600; }
        .logo-preview { width: 100px; margin-top: 10px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { margin-bottom: 20px; color: #1a1a2e; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>📸 <span>PhotoBox</span></h3>
            <a href="index.php">🏠 Dashboard</a>
            <a href="company.php" class="active">🏢 Company Profile</a>
            <a href="catalog_crud.php">📦 Kelola Katalog</a>
            <a href="portfolio_crud.php">🖼️ Kelola Portofolio</a>
            <a href="price_crud.php">💰 Kelola Price List</a>
            <a href="booking_list.php">📋 Daftar Booking</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </div>
        
        <div class="content">
            <h1>🏢 Company Profile</h1>
            <p style="margin-bottom: 25px; color: #666;">Edit informasi perusahaan yang akan ditampilkan di website</p>
            
            <div class="form-card">
                <?php if ($success): ?>
                    <div class="success"><?= $success ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="error"><?= $error ?></div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama Perusahaan</label>
                        <input type="text" name="company_name" value="<?= htmlspecialchars($company['company_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Perusahaan</label>
                        <textarea name="description" rows="5" required><?= htmlspecialchars($company['description']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="address" rows="3" required><?= htmlspecialchars($company['address']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>No. Telepon/WhatsApp</label>
                        <input type="text" name="phone" value="<?= htmlspecialchars($company['phone']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($company['email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jam Operasional</label>
                        <input type="text" name="operational_hours" value="<?= htmlspecialchars($company['operational_hours']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Logo Perusahaan</label>
                        <?php if ($company['logo_url'] && file_exists("../assets/" . $company['logo_url'])): ?>
                            <div><img src="../assets/<?= $company['logo_url'] ?>" class="logo-preview"><br><small style="color:#888;">Kosongkan jika tidak ingin mengganti logo</small></div>
                        <?php endif; ?>
                        <input type="file" name="logo" accept="image/*">
                        <small style="color:#888;">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                    </div>
                    <button type="submit" class="btn-save">💾 Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>