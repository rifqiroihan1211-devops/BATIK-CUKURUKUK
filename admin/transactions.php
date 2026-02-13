<?php
require_once 'auth.php';

if(isset($_GET['update_status'])) {
    $id = (int)$_GET['id'];
    $status = $conn->real_escape_string($_GET['status']);
    $conn->query("UPDATE transactions SET status = '$status' WHERE id = $id");
    header('Location: transactions.php');
    exit;
}

$transactions = $conn->query("SELECT t.*, c.nama as customer_nama FROM transactions t 
    LEFT JOIN customers c ON t.customer_id = c.id 
    ORDER BY t.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Transaksi - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main-content">
        <div class="top-bar">
            <h1>💰 Kelola Transaksi</h1>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($trans = $transactions->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $trans['id']; ?></td>
                        <td><?php echo htmlspecialchars($trans['customer_nama'] ?? 'Guest'); ?></td>
                        <td>Rp <?php echo number_format($trans['total_harga'], 0, ',', '.'); ?></td>
                        <td>
                            <select onchange="updateStatus(<?php echo $trans['id']; ?>, this.value)" style="padding: 8px; background: #0d0d0d; border: 1px solid #2d2d2d; color: #e0e0e0; border-radius: 5px;">
                                <option value="pending" <?php echo $trans['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="dikonfirmasi" <?php echo $trans['status'] == 'dikonfirmasi' ? 'selected' : ''; ?>>Dikonfirmasi</option>
                                <option value="diproses" <?php echo $trans['status'] == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                                <option value="dikirim" <?php echo $trans['status'] == 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                                <option value="selesai" <?php echo $trans['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                <option value="dibatalkan" <?php echo $trans['status'] == 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                            </select>
                        </td>
                        <td><?php echo date('d M Y H:i', strtotime($trans['created_at'])); ?></td>
                        <td>
                            <a href="transaction_detail.php?id=<?php echo $trans['id']; ?>" class="btn-small btn-primary">Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <script>
        function updateStatus(id, status) {
            if(confirm('Update status transaksi?')) {
                window.location.href = '?update_status=1&id=' + id + '&status=' + status;
            }
        }
    </script>
</body>
</html>
EOFTRANS

cat > admin/testimonials.php << 'EOFTESTI'
<?php
require_once 'auth.php';

if(isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $conn->query("UPDATE testimonials SET is_approved = 1 WHERE id = $id");
}

if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM testimonials WHERE id = $id");
}

$testimonials = $conn->query("SELECT t.*, c.nama as customer_nama FROM testimonials t 
    LEFT JOIN customers c ON t.customer_id = c.id 
    ORDER BY t.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Testimoni - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main-content">
        <div class="top-bar">
            <h1>💬 Kelola Testimoni</h1>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($testi = $testimonials->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($testi['nama']); ?></td>
                        <td><?php for($i=0; $i<$testi['rating']; $i++) echo '⭐'; ?></td>
                        <td><?php echo htmlspecialchars(substr($testi['komentar'], 0, 50)); ?>...</td>
                        <td>
                            <span class="badge <?php echo $testi['is_approved'] ? 'badge-success' : 'badge-danger'; ?>">
                                <?php echo $testi['is_approved'] ? 'Approved' : 'Pending'; ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($testi['created_at'])); ?></td>
                        <td>
                            <?php if(!$testi['is_approved']): ?>
                            <a href="?approve=<?php echo $testi['id']; ?>" class="btn-small btn-primary">Approve</a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $testi['id']; ?>" class="btn-small btn-danger" 
                               onclick="return confirm('Hapus testimoni ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>