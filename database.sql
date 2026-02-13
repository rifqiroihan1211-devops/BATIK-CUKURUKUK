-- Database untuk BATIK CUKURUKUK POS System
-- Domain: shop.apacoba.xyz

CREATE DATABASE IF NOT EXISTS batik_cukurukuk;
USE batik_cukurukuk;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Customer/Member
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telepon VARCHAR(20),
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kategori Produk
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Produk
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    nama_produk VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    stok INT DEFAULT 0,
    gambar VARCHAR(255),
    is_promo TINYINT(1) DEFAULT 0,
    harga_promo DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Tabel Slideshow
CREATE TABLE IF NOT EXISTS slideshow (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200),
    deskripsi TEXT,
    gambar VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    urutan INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Promo
CREATE TABLE IF NOT EXISTS promos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    diskon_persen INT,
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Testimoni
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    nama VARCHAR(100) NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    komentar TEXT NOT NULL,
    is_approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

-- Tabel Transaksi
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'dikonfirmasi', 'diproses', 'dikirim', 'selesai', 'dibatalkan') DEFAULT 'pending',
    nama_penerima VARCHAR(100) NOT NULL,
    telepon_penerima VARCHAR(20) NOT NULL,
    alamat_pengiriman TEXT NOT NULL,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

-- Tabel Detail Transaksi
CREATE TABLE IF NOT EXISTS transaction_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT NOT NULL,
    product_id INT,
    nama_produk VARCHAR(200) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    jumlah INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Insert default admin (username: admin, password: admin123)
INSERT INTO admin (username, password, nama, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@batikcukurukuk.com');

-- Insert default categories
INSERT INTO categories (nama_kategori, deskripsi) VALUES 
('Batik Pria', 'Koleksi batik untuk pria'),
('Batik Wanita', 'Koleksi batik untuk wanita'),
('Batik Couple', 'Koleksi batik couple'),
('Batik Anak', 'Koleksi batik untuk anak-anak');

-- Insert sample products
INSERT INTO products (category_id, nama_produk, deskripsi, harga, stok, is_promo, harga_promo) VALUES 
(1, 'Batik Pria Motif Parang', 'Batik premium dengan motif parang klasik', 250000, 15, 1, 200000),
(1, 'Batik Pria Motif Mega Mendung', 'Batik dengan motif mega mendung yang elegan', 275000, 20, 0, NULL),
(2, 'Batik Wanita Motif Bunga', 'Batik wanita dengan motif bunga cantik', 225000, 25, 1, 180000),
(2, 'Batik Wanita Modern', 'Batik modern dengan desain kontemporer', 300000, 10, 0, NULL),
(3, 'Batik Couple Sarimbit', 'Batik couple untuk pasangan', 450000, 8, 1, 400000);

-- Insert sample slideshow
INSERT INTO slideshow (judul, deskripsi, gambar, urutan, is_active) VALUES 
('Selamat Datang di BATIK CUKURUKUK', 'Koleksi Batik Premium dan Berkualitas', 'slide1.jpg', 1, 1),
('Promo Spesial Hari Ini', 'Diskon hingga 30% untuk produk pilihan', 'slide2.jpg', 2, 1),
('Batik Couple Terbaru', 'Tampil serasi bersama pasangan', 'slide3.jpg', 3, 1);

-- Insert sample testimonials
INSERT INTO testimonials (nama, rating, komentar, is_approved) VALUES 
('Budi Santoso', 5, 'Batiknya bagus sekali, kualitas premium dan nyaman dipakai!', 1),
('Siti Nurhaliza', 5, 'Pelayanan ramah, pengiriman cepat. Sangat puas!', 1),
('Ahmad Wijaya', 4, 'Motif batiknya unik dan harga terjangkau', 1);