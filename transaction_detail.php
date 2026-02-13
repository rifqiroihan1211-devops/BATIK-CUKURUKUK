<?php
require_once 'auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$transaction = $conn->query("SELECT t.*, c.nama as customer_nama, c.email, c.telepon 
    FROM transactions t
    LEFT JOIN customers c ON t.customer_id = c.id
    WHERE t.id = $id")->fetch_assoc();

if(!$transaction) {
    header('Location: transactions.php');
    exit;
}

$details = $conn->query("SELECT * FROM transaction_details WHERE transaction_id = $id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi #<?php echo $id; ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main-content">
        <div class="top-bar">
            <h1>📋 Detail Transaksi #<?php echo $id; ?></h1>
            <a href="transactions.php" class="btn btn-secondary">← Kembali</a>
        </div>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <div>
                <div style="background: #1a1a1a; padding: 30px; border-radius: 10px; border: 1px solid #2d2d2d; margin-bottom: 30px;">
                    <h3 style="color: #c9a961; margin-bottom: 20px;">Informasi Pelanggan</h3>
                    <table style="width: 100%;">
                        <tr>
                            <td style="padding: 10px 0; color: #999; border: none;">Nama</td>
                            <td style="padding: 10px 0; color: #fff; border: none;"><?php echo htmlspecialchars($transaction['customer_nama'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 0; color: #999; border: none;">Email</td>
                            <td style="padding: 10px 0; color: #fff; border: none;"><?php echo htmlspecialchars($transaction['email'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px 0; color: #999; border: none;">Telepon</td>
                            <td style="padding: 10px 0; color: #fff; border: none;"><?php echo htmlspecialchars($transaction['telepon'] ?? '-'); ?></td>
                        </tr>
                    </table>
                </div>
                
                <div style="background: #1a1a1a; padding: 30px; border-radius: 10px; border: 1px solid #2d2d2d;">
                    <h3 style="color: #c9a961; margin-bottom: 20px;">Detail Produk</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($item = $details->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['nama_produk']); ?></td>
                                <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $item['jumlah']; ?></td>
                                <td>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div>
                <div style="background: #1a1a1a; padding: 30px; border-radius: 10px; border: 1px solid #2d2d2d; margin-bottom: 30px;">
                    <h3 style="color: #c9a961; margin-bottom: 20px;">Ringkasan</h3>
                    <div style="padding: 15px 0; border-bottom: 1px solid #2d2d2d;">
                        <div style="color: #999; margin-bottom: 5px;">Total</div>
                        <div style="font-size: 28px; color: #c9a961; font-weight: 700;">Rp <?php echo number_format($transaction['total_harga'], 0, ',', '.'); ?></div>
                    </div>
                    <div style="padding: 15px 0; border-bottom: 1px solid #2d2d2d;">
                        <div style="color: #999; margin-bottom: 5px;">Status</div>
                        <div style="font-size: 18px; color: #fff; font-weight: 600;"><?php echo ucfirst($transaction['status']); ?></div>
                    </div>
                    <div style="padding: 15px 0;">
                        <div style="color: #999; margin-bottom: 5px;">Tanggal</div>
                        <div style="color: #fff;"><?php echo date('d M Y H:i', strtotime($transaction['created_at'])); ?></div>
                    </div>
                </div>
                
                <div style="background: #1a1a1a; padding: 30px; border-radius: 10px; border: 1px solid #2d2d2d;">
                    <h3 style="color: #c9a961; margin-bottom: 20px;">Pengiriman</h3>
                    <div style="margin-bottom: 15px;">
                        <div style="color: #999; margin-bottom: 5px;">Penerima</div>
                        <div style="color: #fff;"><?php echo htmlspecialchars($transaction['nama_penerima']); ?></div>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <div style="color: #999; margin-bottom: 5px;">Telepon</div>
                        <div style="color: #fff;"><?php echo htmlspecialchars($transaction['telepon_penerima']); ?></div>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <div style="color: #999; margin-bottom: 5px;">Alamat</div>
                        <div style="color: #fff;"><?php echo nl2br(htmlspecialchars($transaction['alamat_pengiriman'])); ?></div>
                    </div>
                    <?php if($transaction['catatan']): ?>
                    <div>
                        <div style="color: #999; margin-bottom: 5px;">Catatan</div>
                        <div style="color: #fff;"><?php echo nl2br(htmlspecialchars($transaction['catatan'])); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>