<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $conn->query("SELECT p.*, c.nama_kategori FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = $id")->fetch_assoc();

if(!$product) {
    header('Location: products.php');
    exit;
}

$success = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(!isset($_SESSION['customer_id'])) {
        header('Location: login.php');
        exit;
    }
    
    $product_id = $id;
    $quantity = (int)$_POST['quantity'];
    
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    
    if(isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    $success = 'Produk berhasil ditambahkan ke keranjang!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['nama_produk']); ?> - <?php echo SITE_NAME; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #0a0a0a;
            color: #e0e0e0;
        }
        header {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            padding: 20px 0;
        }
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 30px;
        }
        nav a {
            color: #e0e0e0;
            text-decoration: none;
            transition: color 0.3s;
        }
        nav a:hover { color: #c9a961; }
        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }
        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            background: #1a1a1a;
            padding: 50px;
            border-radius: 15px;
            border: 1px solid #2d2d2d;
        }
        .product-image {
            width: 100%;
            height: 500px;
            background: linear-gradient(135deg, #2d2d2d 0%, #1a1a1a 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 18px;
        }
        .product-info h1 {
            font-size: 36px;
            color: #fff;
            margin-bottom: 15px;
        }
        .product-category {
            color: #c9a961;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .product-price {
            margin: 30px 0;
            padding: 20px 0;
            border-top: 1px solid #2d2d2d;
            border-bottom: 1px solid #2d2d2d;
        }
        .price-current {
            font-size: 42px;
            color: #c9a961;
            font-weight: 700;
        }
        .price-original {
            font-size: 24px;
            color: #666;
            text-decoration: line-through;
            margin-left: 15px;
        }
        .promo-badge {
            background: #c9a961;
            color: #1a1a1a;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
            margin-top: 10px;
        }
        .product-desc {
            color: #ccc;
            line-height: 1.8;
            margin: 30px 0;
        }
        .stock-info {
            background: #0d0d0d;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 30px 0;
        }
        .quantity-selector input {
            width: 80px;
            padding: 12px;
            background: #0d0d0d;
            border: 1px solid #2d2d2d;
            border-radius: 5px;
            color: #e0e0e0;
            text-align: center;
            font-size: 16px;
        }
        .btn {
            padding: 15px 40px;
            background: linear-gradient(135deg, #c9a961 0%, #d4b574 100%);
            color: #1a1a1a;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border: 1px solid #28a745;
            color: #5dff8a;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        @media (max-width: 768px) {
            .product-detail { grid-template-columns: 1fr; }
        }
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
        <?php if($success): ?>
        <div class="alert-success"><?php echo $success; ?> <a href="cart.php" style="color: #5dff8a; font-weight: 600;">Lihat Keranjang</a></div>
        <?php endif; ?>
        
        <div class="product-detail">
            <div class="product-image">Foto Produk</div>
            
            <div class="product-info">
                <div class="product-category"><?php echo htmlspecialchars($product['nama_kategori']); ?></div>
                <h1><?php echo htmlspecialchars($product['nama_produk']); ?></h1>
                
                <div class="product-price">
                    <?php if($product['is_promo']): ?>
                    <span class="price-current">Rp <?php echo number_format($product['harga_promo'], 0, ',', '.'); ?></span>
                    <span class="price-original">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                    <div class="promo-badge">HEMAT Rp <?php echo number_format($product['harga'] - $product['harga_promo'], 0, ',', '.'); ?></div>
                    <?php else: ?>
                    <span class="price-current">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="stock-info">
                    <strong>Stok Tersedia:</strong> <?php echo $product['stok']; ?> pcs
                </div>
                
                <div class="product-desc">
                    <h3 style="color: #fff; margin-bottom: 15px;">Deskripsi Produk</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['deskripsi'])); ?></p>
                </div>
                
                <form method="POST">
                    <div class="quantity-selector">
                        <label style="font-weight: 600;">Jumlah:</label>
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stok']; ?>" required>
                    </div>
                    
                    <button type="submit" class="btn" <?php echo $product['stok'] == 0 ? 'disabled' : ''; ?>>
                        <?php echo $product['stok'] > 0 ? '🛒 Tambah ke Keranjang' : 'Stok Habis'; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>