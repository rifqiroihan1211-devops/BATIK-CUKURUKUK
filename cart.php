<?php
require_once 'config.php';

if(!isset($_SESSION['customer_id'])) {
    header('Location: login.php');
    exit;
}

// Handle cart actions
if(isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
}

if(isset($_POST['update_cart'])) {
    foreach($_POST['quantity'] as $product_id => $qty) {
        if($qty > 0) {
            $_SESSION['cart'][$product_id] = (int)$qty;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }
}

$cart_items = [];
$total = 0;

if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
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
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja - <?php echo SITE_NAME; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0a0a0a; color: #e0e0e0; }
        header { background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); padding: 20px 0; }
        .header-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 28px; font-weight: bold; color: #fff; text-decoration: none; }
        nav ul { list-style: none; display: flex; gap: 30px; }
        nav a { color: #e0e0e0; text-decoration: none; }
        nav a:hover { color: #c9a961; }
        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .page-title { font-size: 36px; color: #fff; margin-bottom: 40px; }
        .cart-container { background: #1a1a1a; border-radius: 10px; padding: 30px; border: 1px solid #2d2d2d; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0d0d0d; color: #c9a961; padding: 15px; text-align: left; }
        td { padding: 20px 15px; border-bottom: 1px solid #2d2d2d; }
        .product-name { color: #fff; font-weight: 600; }
        .product-price { color: #c9a961; font-weight: 700; }
        input[type="number"] { width: 80px; padding: 8px; background: #0d0d0d; border: 1px solid #2d2d2d; border-radius: 5px; color: #e0e0e0; text-align: center; }
        .btn { padding: 12px 30px; background: linear-gradient(135deg, #c9a961 0%, #d4b574 100%); color: #1a1a1a; border: none; border-radius: 5px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-danger { background: #dc3545; color: #fff; }
        .cart-summary { background: #0d0d0d; padding: 30px; border-radius: 10px; margin-top: 30px; }
        .total-row { display: flex; justify-content: space-between; font-size: 24px; font-weight: 700; color: #c9a961; margin: 20px 0; padding-top: 20px; border-top: 2px solid #2d2d2d; }
        .empty-cart { text-align: center; padding: 80px 20px; color: #666; }
        .empty-cart h2 { font-size: 48px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php" class="logo"><?php echo SITE_NAME; ?></a>
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="products.php">Produk</a></li>
                    <li><a href="cart.php">Keranjang</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <h1 class="page-title">🛒 Keranjang Belanja</h1>
        
        <?php if(count($cart_items) > 0): ?>
        <form method="POST">
            <div class="cart-container">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cart_items as $item): ?>
                        <tr>
                            <td class="product-name"><?php echo htmlspecialchars($item['product']['nama_produk']); ?></td>
                            <td class="product-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                            <td>
                                <input type="number" name="quantity[<?php echo $item['product']['id']; ?>]" 
                                       value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['product']['stok']; ?>">
                            </td>
                            <td class="product-price">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="?remove=<?php echo $item['product']['id']; ?>" class="btn btn-danger" 
                                   onclick="return confirm('Hapus produk dari keranjang?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="display: flex; gap: 15px; margin-top: 20px;">
                <button type="submit" name="update_cart" class="btn">Update Keranjang</button>
                <a href="products.php" class="btn" style="background: #2d2d2d;">Lanjut Belanja</a>
            </div>
        </form>
        
        <div class="cart-summary">
            <div class="total-row">
                <span>Total Belanja:</span>
                <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
            </div>
            <a href="checkout.php" class="btn" style="width: 100%; text-align: center; font-size: 18px; padding: 15px;">
                Lanjut ke Pembayaran →
            </a>
        </div>
        
        <?php else: ?>
        <div class="empty-cart">
            <h2>🛒</h2>
            <p style="font-size: 20px; margin-bottom: 30px;">Keranjang belanja Anda kosong</p>
            <a href="products.php" class="btn">Belanja Sekarang</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>