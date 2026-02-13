<?php
require_once 'config.php';

$promos = $conn->query("SELECT * FROM promos WHERE is_active = 1 AND (tanggal_selesai >= CURDATE() OR tanggal_selesai IS NULL) ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Promo - <?php echo SITE_NAME; ?></title>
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
        .page-title { font-size: 42px; color: #fff; margin-bottom: 50px; text-align: center; }
        .promo-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px; }
        .promo-card { background: #1a1a1a; border-radius: 10px; overflow: hidden; border: 1px solid #2d2d2d; transition: all 0.3s; }
        .promo-card:hover { transform: translateY(-5px); border-color: #c9a961; }
        .promo-image { width: 100%; height: 250px; background: linear-gradient(135deg, #2d2d2d 0%, #1a1a1a 100%); display: flex; align-items: center; justify-content: center; color: #666; }
        .promo-content { padding: 25px; }
        .promo-title { font-size: 24px; color: #fff; margin-bottom: 15px; }
        .promo-desc { color: #ccc; line-height: 1.6; margin-bottom: 20px; }
        .promo-badge { background: #c9a961; color: #1a1a1a; padding: 8px 20px; border-radius: 20px; font-weight: 700; display: inline-block; }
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
                    <li><a href="promo.php">Promo</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <h1 class="page-title">🎁 Promo Spesial</h1>
        
        <div class="promo-grid">
            <?php while($promo = $promos->fetch_assoc()): ?>
            <div class="promo-card">
                <div class="promo-image">Gambar Promo</div>
                <div class="promo-content">
                    <h2 class="promo-title"><?php echo htmlspecialchars($promo['judul']); ?></h2>
                    <p class="promo-desc"><?php echo htmlspecialchars($promo['deskripsi']); ?></p>
                    <?php if($promo['diskon_persen']): ?>
                    <span class="promo-badge">DISKON <?php echo $promo['diskon_persen']; ?>%</span>
                    <?php endif; ?>
                    <p style="color: #999; font-size: 14px; margin-top: 15px;">
                        Berlaku: <?php echo date('d M Y', strtotime($promo['tanggal_mulai'])); ?> - 
                        <?php echo date('d M Y', strtotime($promo['tanggal_selesai'])); ?>
                    </p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>