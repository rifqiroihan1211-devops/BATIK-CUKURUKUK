-- ========================================
-- UPDATE PASSWORD MENJADI PLAIN TEXT
-- ========================================
-- PENTING: Jalankan script ini setelah mengubah file PHP
-- untuk mengupdate password yang sudah ada di database

USE batik_cukurukuk;

-- Update password admin dari hash menjadi plain text
-- Password admin akan menjadi: admin123
UPDATE admin SET password = 'admin123' WHERE username = 'admin';

-- Jika ada customer yang sudah terdaftar, Anda perlu update password mereka secara manual
-- Contoh:
-- UPDATE customers SET password = 'password_baru' WHERE username = 'username_customer';

-- Catatan: 
-- Untuk customer yang sudah terdaftar dengan password hash, 
-- mereka tidak akan bisa login sampai password mereka diupdate manual
-- atau mereka mendaftar ulang dengan sistem baru
