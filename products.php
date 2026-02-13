<?php
require_once 'config.php';

$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$where = [];
if($category_filter > 0) $where[] = "p.category_id = $category_filter";
if($search) $where[] = "(p.nama_produk LIKE '%$search%' OR p.deskripsi LIKE '%$search%')";

$where_clause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

$products = $conn->query("SELECT p.*, c.nama_kategori FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    $where_clause
    ORDER BY p.created_at DESC");

$categories = $conn->query("SELECT * FROM categories ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - <?php echo SITE_NAME; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0a0a0a;
            color: #e0e0e0;
        }
        
        header {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.5);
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
            font-weight: 500;
            transition: color 0.3s;
        }
        
        nav a:hover {
            color: #c9a961;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 50px 20px;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .page-header h1 {
            font-size: 42px;
            color: #fff;
            margin-bottom: 15px;
        }
        
        .filter-section {
            background: #1a1a1a;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 40px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            border: 1px solid #2d2d2d;
        }
        
        .filter-section select,
        .filter-section input {
            padding: 12px 20px;
            border: 1px solid #2d2d2d;
            border-radius: 8px;
            background: #0d0d0d;
            color: #e0e0e0;
            font-size: 14px;
        }
        
        .filter-section button {
            padding: 12px 30px;
            background: linear-gradient(135deg, #c9a961 0%, #d4b574 100%);
            color: #1a1a1a;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }
        
        .product-card {
            background: #1a1a1a;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
            border: 1px solid #2d2d2d;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(201, 169, 97, 0.2);
            border-color: #c9a961;
        }
        
        .product-image {
            width: 100%;
            height: 280px;
            background: linear-gradient(135deg, #2d2d2d 0%, #1a1a1a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            position: relative;
        }
        
        .promo-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #c9a961;
            color: #1a1a1a;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-category {
            color: #c9a961;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        
        .product-name {
            font-size: 18px;
            color: #fff;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .product-price {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .price-current {
            font-size: 24px;
            color: #c9a961;
            font-weight: 700;
        }
        
        .price-original {
            font-size: 16px;
            color: #666;
            text-decoration: line-through;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #c9a961 0%, #d4b574 100%);
            color: #1a1a1a;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: block;
            text-align: center;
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
        <div class="page-header">
            <h1>Katalog Produk</h1>
            <p style="color: #999;">Koleksi batik premium dan berkualitas</p>
        </div>
        
        <form class="filter-section" method="GET">
            <select name="category">
                <option value="0">Semua Kategori</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                </option>
                <?php endwhile; ?>
            </select>
            
            <input type="text" name="search" placeholder="Cari produk..." value="<?php echo htmlspecialchars($search); ?>">
            
            <button type="submit">Filter</button>
            <a href="products.php" style="padding: 12px 20px; background: #2d2d2d; color: #e0e0e0; border-radius: 8px; text-decoration: none;">Reset</a>
        </form>
        
        <div class="product-grid">
            <?php while($product = $products->fetch_assoc()): ?>
            <div class="product-card">
                <div class="product-image">
                    <span>Foto Produk</span>
                    <?php if($product['is_promo']): ?>
                    <div class="promo-badge">PROMO</div>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <div class="product-category"><?php echo htmlspecialchars($product['nama_kategori']); ?></div>
                    <div class="product-name"><?php echo htmlspecialchars($product['nama_produk']); ?></div>
                    <div class="product-price">
                        <?php if($product['is_promo']): ?>
                        <span class="price-current">Rp <?php echo number_format($product['harga_promo'], 0, ',', '.'); ?></span>
                        <span class="price-original">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                        <?php else: ?>
                        <span class="price-current">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                        <?php endif; ?>
                    </div>
                    <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn">Lihat Detail</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>