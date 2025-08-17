<?php
session_start();
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - SIAKAD Universitas X</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f7fa;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .dashboard {
            display: flex;
            max-width: 1600px;
            margin: 0 auto;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: #003087;
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100%;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            padding: 12px 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
        }
        .sidebar ul li:hover {
            background: #0047ab;
        }
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
        }
        .sidebar ul li i {
            margin-right: 10px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            width: 100%;
            transition: margin-left 0.3s ease;
        }
        .header {
            background: #fff;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #003087;
            font-weight: 600;
        }
        .header .user-info {
            font-size: 14px;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.2s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card h3 {
            margin: 0 0 5px;
            color: #003087;
            font-size: 16px;
        }
        .card .value {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        .card.ipk { background: #6c757d; color: white; }
        .card.tagihan { background: #17a2b8; color: white; }
        .card.semester { background: #dc3545; color: white; }
        .card.sks { background: #28a745; color: white; }
        .charts {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }
        .chart-placeholder {
            background: #f8f9fa;
            height: 200px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-style: italic;
        }
        .logout-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            transition: background 0.3s ease;
        }
        .logout-btn:hover {
            background: #c82333;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-250px);
            }
            .main-content {
                margin-left: 0;
            }
            .cards, .charts {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <ul>
                <li><a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="#"><i class="fas fa-user"></i> Biodata</a></li>
                <li><a href="#"><i class="fas fa-book"></i> KRS Kuliah</a></li>
                <li><a href="#"><i class="fas fa-clipboard"></i> Bayar Kuliah</a></li>
                <li><a href="#"><i class="fas fa-chalkboard"></i> Bahan & Tugas</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Sistem Informasi Akademik 4.0</h1>
                <div class="user-info">Selamat datang, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Pengguna'); ?> | NIM: 1234567890 | <?php echo date('h:i A, l, d F Y', strtotime('12:49 PM WIB')); ?></div>
            </div>
            <div class="cards">
                <div class="card ipk">
                    <h3>IPK</h3>
                    <div class="value">3.45 ★★★</div>
                </div>
                <div class="card tagihan">
                    <h3>Tagihan</h3>
                    <div class="value">Rp 4.600.000</div>
                </div>
                <div class="card semester">
                    <h3>Semester</h3>
                    <div class="value">3</div>
                </div>
                <div class="card sks">
                    <h3>Jumlah SKS</h3>
                    <div class="value">57</div>
                </div>
            </div>
            <div class="charts">
                <div class="chart-placeholder">Grafik Masa Studi (Bar Chart)</div>
                <div class="chart-placeholder">Grafik IPK vs IPS (Bar Chart)</div>
                <div class="chart-placeholder">Resume Nilai (Pie Chart)</div>
                <div class="chart-placeholder">Semester Perkiraan (Bar Chart)</div>
            </div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</body>
</html>