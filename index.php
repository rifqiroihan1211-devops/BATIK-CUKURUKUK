<?php
require_once 'config.php';

// Ambil data slideshow
$slides = $conn->query("SELECT * FROM slideshow WHERE is_active = 1 ORDER BY urutan ASC");

// Ambil produk promo
$promo_products = $conn->query("SELECT p.*, c.nama_kategori FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.is_promo = 1 
    ORDER BY p.created_at DESC LIMIT 8");

// Ambil produk terbaru
$new_products = $conn->query("SELECT p.*, c.nama_kategori FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC LIMIT 8");

// Ambil testimoni yang disetujui
$testimonials = $conn->query("SELECT * FROM testimonials WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Batik Premium Berkualitas</title>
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
        
        /* Header */
        header {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.5);
            position: sticky;
            top: 0;
            z-index: 1000;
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
            letter-spacing: 2px;
        }
        
        .logo span {
            color: #c9a961;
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
        
        .auth-buttons {
            display: flex;
            gap: 15px;
        }
        
        .btn {
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #c9a961 0%, #d4b574 100%);
            color: #1a1a1a;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(201, 169, 97, 0.4);
        }
        
        .btn-secondary {
            background: transparent;
            color: #c9a961;
            border: 2px solid #c9a961;
        }
        
        .btn-secondary:hover {
            background: #c9a961;
            color: #1a1a1a;
        }
        
        /* Slideshow */
        .slideshow-container {
            position: relative;
            max-width: 100%;
            height: 600px;
            overflow: hidden;
            background: #000;
        }
        
        .slide {
            display: none;
            width: 100%;
            height: 100%;
            position: relative;
        }
        
        .slide.active {
            display: block;
            animation: fadeIn 1s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.3) 100%);
            display: flex;
            align-items: center;
        }
        
        .slide-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 50px;
            color: #fff;
        }
        
        .slide-content h1 {
            font-size: 56px;
            margin-bottom: 20px;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }
        
        .slide-content p {
            font-size: 24px;
            margin-bottom: 30px;
            color: #e0e0e0;
        }
        
        .slide-bg {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .slide-nav {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }
        
        .slide-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .slide-dot.active {
            background: #c9a961;
            width: 40px;
            border-radius: 6px;
        }
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Section */
        section {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 42px;
            color: #fff;
            margin-bottom: 15px;
        }
        
        .section-title p {
            font-size: 18px;
            color: #999;
        }
        
        /* Product Grid */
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
            font-size: 14px;
            position: relative;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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
        
        .product-stock {
            font-size: 14px;
            color: #999;
            margin-bottom: 15px;
        }
        
        /* Testimonial */
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .testimonial-card {
            background: #1a1a1a;
            padding: 30px;
            border-radius: 10px;
            border: 1px solid #2d2d2d;
            transition: all 0.3s;
        }
        
        .testimonial-card:hover {
            border-color: #c9a961;
            transform: translateY(-5px);
        }
        
        .testimonial-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .testimonial-name {
            font-size: 18px;
            color: #fff;
            font-weight: 600;
        }
        
        .testimonial-rating {
            color: #c9a961;
            font-size: 18px;
        }
        
        .testimonial-text {
            color: #ccc;
            line-height: 1.6;
            font-style: italic;
        }
        
        /* Footer */
        footer {
            background: #0d0d0d;
            padding: 50px 0 30px;
            border-top: 1px solid #2d2d2d;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }
        
        .footer-section h3 {
            color: #c9a961;
            margin-bottom: 20px;
            font-size: 20px;
        }
        
        .footer-section p, .footer-section a {
            color: #999;
            line-height: 1.8;
            text-decoration: none;
            display: block;
        }
        
        .footer-section a:hover {
            color: #c9a961;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #2d2d2d;
            color: #666;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 20px;
            }
            
            nav ul {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .slide-content h1 {
                font-size: 36px;
            }
            
            .slide-content p {
                font-size: 18px;
            }
            
            .product-grid, .testimonial-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <a href="index.php" class="logo"><?php echo SITE_NAME; ?></a>
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="products.php">Produk</a></li>
                    <li><a href="promo.php">Promo</a></li>
                    <li><a href="#testimoni">Testimoni</a></li>
                    <li><a href="cart.php">Keranjang</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <?php if(isset($_SESSION['customer_id'])): ?>
                    <a href="customer/dashboard.php" class="btn btn-secondary">Dashboard</a>
                    <a href="logout.php" class="btn btn-primary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary">Login</a>
                    <a href="register.php" class="btn btn-primary">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Slideshow -->
    <div class="slideshow-container">
        <?php 
        $slide_count = 0;
        while($slide = $slides->fetch_assoc()): 
            $slide_count++;
        ?>
        <div class="slide <?php echo $slide_count == 1 ? 'active' : ''; ?>">
            <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #2d2d2d 0%, #1a1a1a 100%);"></div>
            <div class="slide-overlay">
                <div class="slide-content">
                    <h1><?php echo htmlspecialchars($slide['judul']); ?></h1>
                    <p><?php echo htmlspecialchars($slide['deskripsi']); ?></p>
                    <a href="products.php" class="btn btn-primary">Belanja Sekarang</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        
        <div class="slide-nav">
            <?php for($i = 1; $i <= $slide_count; $i++): ?>
            <div class="slide-dot <?php echo $i == 1 ? 'active' : ''; ?>" onclick="changeSlide(<?php echo $i; ?>)"></div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Promo Products -->
    <section style="background: #0d0d0d;">
        <div class="container">
            <div class="section-title">
                <h2>🔥 Promo Spesial</h2>
                <p>Dapatkan diskon menarik untuk produk pilihan</p>
            </div>
            <div class="product-grid">
                <?php while($product = $promo_products->fetch_assoc()): ?>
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
                            <span class="price-current">Rp <?php echo number_format($product['harga_promo'], 0, ',', '.'); ?></span>
                            <span class="price-original">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                        </div>
                        <div class="product-stock">Stok: <?php echo $product['stok']; ?> pcs</div>
                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center; display: block;">Lihat Detail</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- New Products -->
    <section>
        <div class="container">
            <div class="section-title">
                <h2>✨ Produk Terbaru</h2>
                <p>Koleksi batik terbaru dari BATIK CUKURUKUK</p>
            </div>
            <div class="product-grid">
                <?php 
                $new_products->data_seek(0);
                while($product = $new_products->fetch_assoc()): 
                ?>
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
                        <div class="product-stock">Stok: <?php echo $product['stok']; ?> pcs</div>
                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center; display: block;">Lihat Detail</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimoni" style="background: #0d0d0d;">
        <div class="container">
            <div class="section-title">
                <h2>💬 Testimoni Pelanggan</h2>
                <p>Apa kata mereka tentang BATIK CUKURUKUK</p>
            </div>
            <div class="testimonial-grid">
                <?php while($testi = $testimonials->fetch_assoc()): ?>
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-name"><?php echo htmlspecialchars($testi['nama']); ?></div>
                        <div class="testimonial-rating">
                            <?php for($i = 0; $i < $testi['rating']; $i++): ?>★<?php endfor; ?>
                        </div>
                    </div>
                    <div class="testimonial-text">
                        "<?php echo htmlspecialchars($testi['komentar']); ?>"
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php echo SITE_NAME; ?></h3>
                    <p>Menyediakan batik premium berkualitas tinggi dengan motif tradisional dan modern untuk kebutuhan Anda.</p>
                </div>
                <div class="footer-section">
                    <h3>Link Cepat</h3>
                    <a href="index.php">Beranda</a>
                    <a href="products.php">Produk</a>
                    <a href="promo.php">Promo</a>
                    <a href="#testimoni">Testimoni</a>
                </div>
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <p>Email: info@batikcukurukuk.com</p>
                    <p>Telepon: (021) 1234-5678</p>
                    <p>WhatsApp: 0812-3456-7890</p>
                </div>
                <div class="footer-section">
                    <h3>Jam Operasional</h3>
                    <p>Senin - Jumat: 09.00 - 17.00</p>
                    <p>Sabtu: 09.00 - 15.00</p>
                    <p>Minggu: Tutup</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        let currentSlide = 1;
        const totalSlides = <?php echo $slide_count; ?>;

        function changeSlide(n) {
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.slide-dot');
            
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            currentSlide = n;
            slides[n - 1].classList.add('active');
            dots[n - 1].classList.add('active');
        }

        function autoSlide() {
            currentSlide++;
            if (currentSlide > totalSlides) {
                currentSlide = 1;
            }
            changeSlide(currentSlide);
        }

        // Auto slide setiap 5 detik
        setInterval(autoSlide, 5000);
    </script>
</body>
</html>