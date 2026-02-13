<?php
require_once 'config.php';

if(!isset($_SESSION['customer_id']) || !isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header('Location: cart.php');
    exit;
}

$customer = $conn->query("SELECT * FROM customers WHERE id = {$_SESSION['customer_id']}")->fetch_assoc();

$cart_items = [];
$total = 0;

$ids = implode(',', array_keys($_SESSION['cart']));
$products = $conn->query("SELECT * FROM products WHERE id IN ($ids)");

while($product = $products->fetch_assoc()) {
    $qty = $_SESSION['cart'][$product['id']];
    $price = $product['is_promo'] ? $product['harga_promo'] : $product['harga'];
    $subtotal = $price * $qty;
    $total += $subtotal;
    
    $cart_items[] = [
        'product' => $product,
        'quantity' => $qty,
        'price' => $price,
        'subtotal' => $subtotal
    ];
}

$success = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_penerima = $conn->real_escape_string($_POST['nama_penerima']);
    $telepon_penerima = $conn->real_escape_string($_POST['telepon_penerima']);
    $alamat_pengiriman = $conn->real_escape_string($_POST['alamat_pengiriman']);
    $catatan = $conn->real_escape_string($_POST['catatan']);
    
    // Insert transaction
    $query = "INSERT INTO transactions (customer_id, total_harga, nama_penerima, telepon_penerima, alamat_pengiriman, catatan) 
              VALUES ({$_SESSION['customer_id']}, $total, '$nama_penerima', '$telepon_penerima', '$alamat_pengiriman', '$catatan')";
    
    if($conn->query($query)) {
        $transaction_id = $conn->insert_id;
        
        // Insert transaction details
        foreach($cart_items as $item) {
            $product_id = $item['product']['id'];
            $nama_produk = $conn->real_escape_string($item['product']['nama_produk']);
            $harga = $item['price'];
            $jumlah = $item['quantity'];
            $subtotal = $item['subtotal'];
            
            $conn->query("INSERT INTO transaction_details (transaction_id, product_id, nama_produk, harga, jumlah, subtotal) 
                         VALUES ($transaction_id, $product_id, '$nama_produk', $harga, $jumlah, $subtotal)");
            
            // Update stock
            $conn->query("UPDATE products SET stok = stok - $jumlah WHERE id = $product_id");
        }
        
        // Clear cart
        unset($_SESSION['cart']);
        
        header('Location: order_success.php?id=' . $transaction_id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0a0a0a; color: #e0e0e0; }
        header { background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); padding: 20px 0; }
        .header-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .logo { font-size: 28px; font-weight: bold; color: #fff; text-decoration: none; }
        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .checkout-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; }
        .checkout-section { background: #1a1a1a; padding: 30px; border-radius: 10px; border: 1px solid #2d2d2d; }
        .section-title { font-size: 24px; color: #fff; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #2d2d2d; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #ccc; font-weight: 500; }
        input, textarea { width: 100%; padding: 12px; background: #0d0d0d; border: 1px solid #2d2d2d; border-radius: 5px; color: #e0e0e0; font-family: inherit; }
        textarea { resize: vertical; min-height: 80px; }
        .order-item { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #2d2d2d; }
        .item-name { color: #fff; }
        .item-price { color: #c9a961; font-weight: 600; }
        .total-row { display: flex; justify-content: space-between; font-size: 24px; font-weight: 700; color: #c9a961; margin: 20px 0; padding-top: 20px; border-top: 2px solid #2d2d2d; }
        .btn { width: 100%; padding: 15px; background: linear-gradient(135deg, #c9a961 0%, #d4b574 100%); color: #1a1a1a; border: none; border-radius: 8px; font-weight: 700; font-size: 16px; cursor: pointer; margin-top: 20px; }
        @media (max-width: 768px) { .checkout-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php" class="logo"><?php echo SITE_NAME; ?></a>
        </div>
    </header>
    
    <div class="container">
        <h1 style="font-size: 36px; color: #fff; margin-bottom: 40px;">💳 Checkout</h1>
        
        <form method="POST">
            <div class="checkout-grid">
                <div class="checkout-section">
                    <h2 class="section-title">Informasi Pengiriman</h2>
                    
                    <div class="form-group">
                        <label>Nama Penerima *</label>
                        <input type="text" name="nama_penerima" value="<?php echo htmlspecialchars($customer['nama']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Nomor Telepon *</label>
                        <input type="text" name="telepon_penerima" value="<?php echo htmlspecialchars($customer['telepon']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Alamat Pengiriman *</label>
                        <textarea name="alamat_pengiriman" required><?php echo htmlspecialchars($customer['alamat']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Catatan (Opsional)</label>
                        <textarea name="catatan" placeholder="Catatan untuk penjual..."></textarea>
                    </div>
                </div>
                
                <div class="checkout-section">
                    <h2 class="section-title">Ringkasan Pesanan</h2>
                    
                    <?php foreach($cart_items as $item): ?>
                    <div class="order-item">
                        <div>
                            <div class="item-name"><?php echo htmlspecialchars($item['product']['nama_produk']); ?></div>
                            <div style="color: #999; font-size: 14px;"><?php echo $item['quantity']; ?> × Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                        </div>
                        <div class="item-price">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></div>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="total-row">
                        <span>Total:</span>
                        <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                    </div>
                    
                    <div style="background: #0d0d0d; padding: 20px; border-radius: 8px; margin: 20px 0;">
                        <p style="color: #999; font-size: 14px; margin-bottom: 10px;">⚠️ Metode Pembayaran:</p>
                        <p style="color: #ccc;">Transaksi akan dicatat oleh admin. Anda akan dihubungi untuk konfirmasi pembayaran.</p>
                    </div>
                    
                    <button type="submit" class="btn">Buat Pesanan</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>