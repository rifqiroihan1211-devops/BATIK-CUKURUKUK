<?php
require_once 'auth.php';

$customers = $conn->query("SELECT c.*, COUNT(t.id) as total_orders, 
    COALESCE(SUM(t.total_harga), 0) as total_spent
    FROM customers c
    LEFT JOIN transactions t ON c.id = t.customer_id AND t.status != 'dibatalkan'
    GROUP BY c.id
    ORDER BY c.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pelanggan - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main-content">
        <div class="top-bar">
            <h1>👥 Kelola Pelanggan</h1>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Total Pesanan</th>
                        <th>Total Belanja</th>
                        <th>Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($customer = $customers->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $customer['id']; ?></td>
                        <td><?php echo htmlspecialchars($customer['nama']); ?></td>
                        <td><?php echo htmlspecialchars($customer['email']); ?></td>
                        <td><?php echo htmlspecialchars($customer['telepon']); ?></td>
                        <td><?php echo $customer['total_orders']; ?> pesanan</td>
                        <td>Rp <?php echo number_format($customer['total_spent'], 0, ',', '.'); ?></td>
                        <td><?php echo date('d M Y', strtotime($customer['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>