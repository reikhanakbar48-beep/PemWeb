<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

$total_booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings"))['total'];
$total_paket = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM paket"))['total'];
$total_portofolio = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM portofolio"))['total'];
$total_addons = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM add_ons"))['total'];
$pending_booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status='pending'"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PhotoBoxStudio</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* SIDEBAR */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 25px 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar h3 {
            text-align: center;
            margin-bottom: 35px;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .sidebar h3 span {
            color: #ff6b35;
        }
        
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
            font-weight: 500;
        }
        
        .sidebar a:hover {
            background: rgba(255,107,53,0.2);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar a.active {
            background: linear-gradient(135deg, #ff6b35, #f39c12);
            color: white;
            box-shadow: 0 5px 15px rgba(255,107,53,0.3);
        }
        
        .sidebar a.logout {
            margin-top: 50px;
            background: rgba(231,76,60,0.2);
            color: #e74c3c;
        }
        
        .sidebar a.logout:hover {
            background: #e74c3c;
            color: white;
        }
        
        /* CONTENT */
        .content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }
        
        .header-admin {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px 25px;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .header-admin h1 {
            font-size: 28px;
            color: #1a1a2e;
        }
        
        .header-admin .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-admin .user-info span {
            color: #ff6b35;
            font-weight: 600;
        }
        
        /* STATS */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.03);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .stat-card .stat-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .stat-card h2 {
            font-size: 42px;
            font-weight: 800;
            color: #ff6b35;
            margin-bottom: 10px;
        }
        
        .stat-card p {
            color: #666;
            font-weight: 500;
        }
        
        /* WELCOME CARD */
        .welcome-card {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 35px;
            border-radius: 24px;
            margin-top: 20px;
        }
        
        .welcome-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .welcome-card p {
            color: rgba(255,255,255,0.8);
            line-height: 1.7;
        }
        
        .welcome-card hr {
            margin: 20px 0;
            border: none;
            height: 1px;
            background: rgba(255,255,255,0.1);
        }
        
        .welcome-card ul {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 12px;
            margin-top: 15px;
        }
        
        .welcome-card ul li {
            padding: 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
                padding: 20px 10px;
            }
            .sidebar h3 {
                font-size: 12px;
            }
            .sidebar a span:not(.icon) {
                display: none;
            }
            .sidebar a {
                justify-content: center;
                padding: 12px;
            }
            .content {
                margin-left: 80px;
            }
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>📸 <span>PhotoBox</span></h3>
            <a href="index.php" class="active">
                <span class="icon">🏠</span>
                <span>Dashboard</span>
            </a>
            <a href="company.php">
                <span class="icon">🏢</span>
                <span>Company Profile</span>
            </a>
            <a href="catalog_crud.php">
                <span class="icon">📦</span>
                <span>Kelola Katalog</span>
            </a>
            <a href="portfolio_crud.php">
                <span class="icon">🖼️</span>
                <span>Kelola Portofolio</span>
            </a>
            <a href="price_crud.php">
                <span class="icon">💰</span>
                <span>Kelola Price List</span>
            </a>
            <a href="booking_list.php">
                <span class="icon">📋</span>
                <span>Daftar Booking</span>
            </a>
            <a href="logout.php" class="logout">
                <span class="icon">🚪</span>
                <span>Logout</span>
            </a>
        </div>
        
        <div class="content">
            <div class="header-admin">
                <h1>Dashboard Admin</h1>
                <div class="user-info">
                    <span>👋 Hello, <?= $_SESSION['admin_username'] ?></span>
                </div>
            </div>
            
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <h2><?= $total_booking ?></h2>
                    <p>Total Booking</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <h2><?= $pending_booking ?></h2>
                    <p>Pending</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <h2><?= $total_paket ?></h2>
                    <p>Paket</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🖼️</div>
                    <h2><?= $total_portofolio ?></h2>
                    <p>Portofolio</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">➕</div>
                    <h2><?= $total_addons ?></h2>
                    <p>Add-Ons</p>
                </div>
            </div>
            
            <div class="welcome-card">
                <h3>🎯 Selamat Datang di Panel Admin</h3>
                <p>Gunakan menu di samping untuk mengelola konten website PhotoBoxStudio.</p>
                <hr>
                
            </div>
        </div>
    </div>
</body>
</html>