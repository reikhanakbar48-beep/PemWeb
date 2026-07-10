<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

if (isset($_POST['update_status'])) {
    $id = (int)$_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE bookings SET status = '$status' WHERE id = $id");
    header('Location: booking_list.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM bookings WHERE id = $id");
    header('Location: booking_list.php');
    exit;
}

$bookings = mysqli_query($conn, "SELECT b.*, p.nama_paket FROM bookings b LEFT JOIN paket p ON b.paket_id = p.id ORDER BY b.booking_date DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Booking - Admin</title>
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
        .table-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #1a1a2e; color: white; }
        .status-pending { background: #f39c12; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .status-confirmed { background: #27ae60; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .status-done { background: #3498db; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .status-cancel { background: #e74c3c; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .btn-delete { background: #e74c3c; color: white; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px; }
        .btn-update { background: #27ae60; color: white; padding: 6px 12px; border: none; border-radius: 8px; cursor: pointer; font-size: 12px; }
        select { padding: 6px 10px; border-radius: 8px; border: 1px solid #ddd; }
        h1 { margin-bottom: 10px; color: #1a1a2e; }
        .subtitle { margin-bottom: 25px; color: #666; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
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
            <a href="price_crud.php">💰 Kelola Price List</a>
            <a href="booking_list.php" class="active">📋 Daftar Booking</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </div>
        
        <div class="content">
            <h1>📋 Daftar Booking</h1>
            <p class="subtitle">Kelola semua pemesanan jasa photo box</p>
            
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>WhatsApp</th>
                            <th>Tanggal Event</th>
                            <th>Paket</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Tgl Booking</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($bookings) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($bookings)): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><strong><?= htmlspecialchars($row['customer_name']) ?></strong><br><small><?= htmlspecialchars($row['customer_email']) ?></small></td>
                                <td><?= htmlspecialchars($row['customer_phone']) ?></td>
                                <td><?= date('d/m/Y', strtotime($row['event_date'])) ?></td>
                                <td><?= htmlspecialchars($row['nama_paket'] ?? '-') ?></td>
                                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                <td><span class="status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                                <td><?= date('d/m/Y H:i', strtotime($row['booking_date'])) ?></td>
                                <td>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <select name="status">
                                            <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="confirmed" <?= $row['status'] == 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                            <option value="done" <?= $row['status'] == 'done' ? 'selected' : '' ?>>Done</option>
                                            <option value="cancel" <?= $row['status'] == 'cancel' ? 'selected' : '' ?>>Cancel</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn-update">Update</button>
                                    </form>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus booking ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" style="text-align: center; padding: 40px;">📭 Belum ada booking</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>