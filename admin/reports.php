<?php
require_once 'auth.php';

// Get date range
$start_date = isset($_GET['start']) ? $_GET['start'] : date('Y-m-01');
$end_date = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d');

// Sales stats
$sales_stats = $conn->query("SELECT 
    COUNT(*) as total_orders,
    SUM(total_harga) as total_revenue,
    AVG(total_harga) as avg_order_value
    FROM transactions 
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    AND status != 'dibatalkan'")->fetch_assoc();

// Top products
$top_products = $conn->query("SELECT 
    p.nama_produk,
    SUM(td.jumlah) as total_sold,
    SUM(td.subtotal) as total_revenue
    FROM transaction_details td
    JOIN products p ON td.product_id = p.id
    JOIN transactions t ON td.transaction_id = t.id
    WHERE DATE(t.created_at) BETWEEN '$start_date' AND '$end_date'
    AND t.status != 'dibatalkan'
    GROUP BY td.product_id
    ORDER BY total_sold DESC
    LIMIT 10");

// Daily sales
$daily_sales = $conn->query("SELECT 
    DATE(created_at) as date,
    COUNT(*) as orders,
    SUM(total_harga) as revenue
    FROM transactions
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    AND status != 'dibatalkan'
    GROUP BY DATE(created_at)
    ORDER BY date ASC");

$chart_data = [];
while($row = $daily_sales->fetch_assoc()) {
    $chart_data[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="admin-style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main-content">
        <div class="top-bar">
            <h1>📈 Laporan Penjualan</h1>
        </div>
        
        <div style="background: #1a1a1a; padding: 30px; border-radius: 10px; border: 1px solid #2d2d2d; margin-bottom: 30px;">
            <h3 style="color: #fff; margin-bottom: 20px;">Filter Periode</h3>
            <form method="GET" style="display: flex; gap: 15px; align-items: end;">
                <div>
                    <label style="display: block; margin-bottom: 8px; color: #ccc;">Tanggal Mulai</label>
                    <input type="date" name="start" value="<?php echo $start_date; ?>" style="padding: 10px; background: #0d0d0d; border: 1px solid #2d2d2d; border-radius: 5px; color: #e0e0e0;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; color: #ccc;">Tanggal Akhir</label>
                    <input type="date" name="end" value="<?php echo $end_date; ?>" style="padding: 10px; background: #0d0d0d; border: 1px solid #2d2d2d; border-radius: 5px; color: #e0e0e0;">
                </div>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: #1a1a1a; padding: 25px; border-radius: 10px; border: 1px solid #2d2d2d;">
                <div style="font-size: 14px; color: #999; margin-bottom: 10px;">Total Pesanan</div>
                <div style="font-size: 36px; color: #c9a961; font-weight: 700;"><?php echo $sales_stats['total_orders']; ?></div>
            </div>
            <div style="background: #1a1a1a; padding: 25px; border-radius: 10px; border: 1px solid #2d2d2d;">
                <div style="font-size: 14px; color: #999; margin-bottom: 10px;">Total Pendapatan</div>
                <div style="font-size: 36px; color: #c9a961; font-weight: 700;">Rp <?php echo number_format($sales_stats['total_revenue'] ?? 0, 0, ',', '.'); ?></div>
            </div>
            <div style="background: #1a1a1a; padding: 25px; border-radius: 10px; border: 1px solid #2d2d2d;">
                <div style="font-size: 14px; color: #999; margin-bottom: 10px;">Rata-rata Nilai Pesanan</div>
                <div style="font-size: 36px; color: #c9a961; font-weight: 700;">Rp <?php echo number_format($sales_stats['avg_order_value'] ?? 0, 0, ',', '.'); ?></div>
            </div>
        </div>
        
        <div style="background: #1a1a1a; padding: 30px; border-radius: 10px; border: 1px solid #2d2d2d; margin-bottom: 30px;">
            <h3 style="color: #fff; margin-bottom: 20px;">Grafik Penjualan Harian</h3>
            <canvas id="salesChart"></canvas>
        </div>
        
        <div class="table-container">
            <div style="padding: 20px 30px; border-bottom: 1px solid #2d2d2d;">
                <h3 style="color: #fff;">Produk Terlaris</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Terjual</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($product = $top_products->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['nama_produk']); ?></td>
                        <td><?php echo $product['total_sold']; ?> pcs</td>
                        <td>Rp <?php echo number_format($product['total_revenue'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <script>
        const chartData = <?php echo json_encode($chart_data); ?>;
        
        new Chart(document.getElementById('salesChart'), {
            type: 'bar',
            data: {
                labels: chartData.map(d => d.date),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: chartData.map(d => d.revenue),
                    backgroundColor: 'rgba(201, 169, 97, 0.5)',
                    borderColor: '#c9a961',
                    borderWidth: 2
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
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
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