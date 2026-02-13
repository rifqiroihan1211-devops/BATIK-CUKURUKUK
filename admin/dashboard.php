<?php
require_once 'auth.php';

// Statistik
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_customers = $conn->query("SELECT COUNT(*) as total FROM customers")->fetch_assoc()['total'];
$total_transactions = $conn->query("SELECT COUNT(*) as total FROM transactions")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(total_harga) as total FROM transactions WHERE status != 'dibatalkan'")->fetch_assoc()['total'] ?? 0;

// Transaksi terbaru
$recent_transactions = $conn->query("SELECT t.*, c.nama as customer_nama FROM transactions t 
    LEFT JOIN customers c ON t.customer_id = c.id 
    ORDER BY t.created_at DESC LIMIT 10");

// Data untuk grafik penjualan (7 hari terakhir)
$sales_data = [];
for($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $sales = $conn->query("SELECT COUNT(*) as count, COALESCE(SUM(total_harga), 0) as total 
        FROM transactions 
        WHERE DATE(created_at) = '$date' AND status != 'dibatalkan'")->fetch_assoc();
    $sales_data[] = [
        'date' => date('d M', strtotime($date)),
        'count' => $sales['count'],
        'total' => $sales['total']
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - <?php echo SITE_NAME; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a0a0a;
            color: #e0e0e0;
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #1a1a1a;
            border-right: 1px solid #2d2d2d;
            padding: 30px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 0 30px 30px;
            border-bottom: 1px solid #2d2d2d;
        }
        
        .sidebar-header h2 {
            color: #c9a961;
            font-size: 24px;
        }
        
        .sidebar-header p {
            color: #666;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .sidebar-menu {
            padding: 30px 0;
        }
        
        .menu-item {
            padding: 15px 30px;
            color: #999;
            text-decoration: none;
            display: block;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover,
        .menu-item.active {
            background: #0d0d0d;
            color: #c9a961;
            border-left-color: #c9a961;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
        }
        
        .top-bar {
            background: #1a1a1a;
            padding: 20px 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #2d2d2d;
        }
        
        .top-bar h1 {
            color: #fff;
            font-size: 28px;
        }
        
        .user-info {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .user-info span {
            color: #999;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #c9a961 0%, #d4b574 100%);
            color: #1a1a1a;
        }
        
        .btn-danger {
            background: #dc3545;
            color: #fff;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: #1a1a1a;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #2d2d2d;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            border-color: #c9a961;
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 36px;
            margin-bottom: 15px;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #c9a961;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #999;
            font-size: 14px;
        }
        
        /* Chart */
        .chart-container {
            background: #1a1a1a;
            padding: 30px;
            border-radius: 10px;
            border: 1px solid #2d2d2d;
            margin-bottom: 30px;
        }
        
        .chart-container h3 {
            color: #fff;
            margin-bottom: 20px;
        }
        
        canvas {
            max-width: 100%;
        }
        
        /* Table */
        .table-container {
            background: #1a1a1a;
            border-radius: 10px;
            border: 1px solid #2d2d2d;
            overflow: hidden;
        }
        
        .table-header {
            padding: 20px 30px;
            border-bottom: 1px solid #2d2d2d;
        }
        
        .table-header h3 {
            color: #fff;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #0d0d0d;
            color: #c9a961;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #2d2d2d;
            color: #ccc;
        }
        
        tr:hover {
            background: #0d0d0d;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-pending { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
        .badge-confirmed { background: rgba(0, 123, 255, 0.2); color: #007bff; }
        .badge-success { background: rgba(40, 167, 69, 0.2); color: #28a745; }
        .badge-danger { background: rgba(220, 53, 69, 0.2); color: #dc3545; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><?php echo SITE_NAME; ?></h2>
                <p>Admin Panel</p>
            </div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="menu-item active">📊 Dashboard</a>
                <a href="products.php" class="menu-item">📦 Produk</a>
                <a href="categories.php" class="menu-item">🏷️ Kategori</a>
                <a href="slideshow.php" class="menu-item">🖼️ Slideshow</a>
                <a href="promos.php" class="menu-item">🎁 Promo</a>
                <a href="testimonials.php" class="menu-item">💬 Testimoni</a>
                <a href="transactions.php" class="menu-item">💰 Transaksi</a>
                <a href="customers.php" class="menu-item">👥 Pelanggan</a>
                <a href="reports.php" class="menu-item">📈 Laporan</a>
                <a href="logout.php" class="menu-item">🚪 Logout</a>
            </nav>
        </aside>
        
        <main class="main-content">
            <div class="top-bar">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>Halo, <strong><?php echo $_SESSION['admin_name']; ?></strong></span>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-value"><?php echo $total_products; ?></div>
                    <div class="stat-label">Total Produk</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-value"><?php echo $total_customers; ?></div>
                    <div class="stat-label">Total Pelanggan</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-value"><?php echo $total_transactions; ?></div>
                    <div class="stat-label">Total Transaksi</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">💵</div>
                    <div class="stat-value">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></div>
                    <div class="stat-label">Total Pendapatan</div>
                </div>
            </div>
            
            <div class="chart-container">
                <h3>Grafik Penjualan 7 Hari Terakhir</h3>
                <canvas id="salesChart"></canvas>
            </div>
            
            <div class="table-container">
                <div class="table-header">
                    <h3>Transaksi Terbaru</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($trans = $recent_transactions->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $trans['id']; ?></td>
                            <td><?php echo htmlspecialchars($trans['customer_nama'] ?? 'Guest'); ?></td>
                            <td>Rp <?php echo number_format($trans['total_harga'], 0, ',', '.'); ?></td>
                            <td>
                                <?php
                                $badge_class = 'badge-pending';
                                if($trans['status'] == 'selesai') $badge_class = 'badge-success';
                                elseif($trans['status'] == 'dibatalkan') $badge_class = 'badge-danger';
                                elseif($trans['status'] == 'dikonfirmasi') $badge_class = 'badge-confirmed';
                                ?>
                                <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($trans['status']); ?></span>
                            </td>
                            <td><?php echo date('d M Y H:i', strtotime($trans['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesData = <?php echo json_encode($sales_data); ?>;
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: salesData.map(d => d.date),
                datasets: [{
                    label: 'Jumlah Transaksi',
                    data: salesData.map(d => d.count),
                    borderColor: '#c9a961',
                    backgroundColor: 'rgba(201, 169, 97, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            color: '#e0e0e0'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#999',
                            stepSize: 1
                        },
                        grid: {
                            color: '#2d2d2d'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#999'
                        },
                        grid: {
                            color: '#2d2d2d'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>