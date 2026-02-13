<?php
require_once 'config.php';

if(!isset($_SESSION['customer_id']) || !isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$transaction_id = (int)$_GET['id'];
$transaction = $conn->query("SELECT * FROM transactions WHERE id = $transaction_id AND customer_id = {$_SESSION['customer_id']}")->fetch_assoc();

if(!$transaction) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil - <?php echo SITE_NAME; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0a0a0a; color: #e0e0e0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .success-container { background: #1a1a1a; padding: 60px 50px; border-radius: 15px; border: 1px solid #2d2d2d; text-align: center; max-width: 600px; }
        .success-icon { font-size: 80px; margin-bottom: 30px; }
        h1 { font-size: 36px; color: #c9a961; margin-bottom: 20px; }
        p { color: #ccc; line-height: 1.8; margin-bottom: 15px; }
        .order-id { background: #0d0d0d; padding: 20px; border-radius: 10px; margin: 30px 0; }
        .order-id strong { color: #c9a961; font-size: 24px; }
        .btn { display: inline-block; padding: 15px 40px; background: linear-gradient(135deg, #c9a961 0%, #d4b574 100%); color: #1a1a1a; border-radius: 8px; text-decoration: none; font-weight: 700; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">✅</div>
        <h1>Pesanan Berhasil Dibuat!</h1>
        <p>Terima kasih telah berbelanja di <?php echo SITE_NAME; ?>.</p>
        <p>Pesanan Anda telah kami terima dan akan segera diproses.</p>
        
        <div class="order-id">
            <p style="color: #999; margin-bottom: 10px;">Nomor Pesanan:</p>
            <strong>#<?php echo $transaction_id; ?></strong>
        </div>
        
        <p style="font-size: 14px;">Kami akan menghubungi Anda untuk konfirmasi pembayaran.<br>
        Silakan cek email atau nomor telepon yang Anda daftarkan.</p>
        
        <a href="index.php" class="btn">Kembali ke Beranda</a>
    </div>
</body>
</html>