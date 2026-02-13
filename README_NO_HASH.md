# BATIK CUKURUKUK - Login Tanpa Hash Password

## ⚠️ PERINGATAN KEAMANAN

**PENTING:** Menyimpan password tanpa hash adalah **SANGAT TIDAK AMAN** dan **TIDAK DIREKOMENDASIKAN** untuk aplikasi production/live. 

Password akan tersimpan dalam bentuk plain text (teks biasa) di database, yang berarti:
- Siapa saja yang memiliki akses ke database bisa melihat password asli
- Jika database bocor/diretas, semua password akan terbuka
- Melanggar standar keamanan web modern

**Gunakan hanya untuk:**
- Keperluan development/testing lokal
- Pembelajaran/latihan
- Prototype

---

## 📋 Perubahan yang Dilakukan

### File yang Dimodifikasi:

1. **login.php** - Login customer tanpa hash
2. **admin/login.php** - Login admin tanpa hash
3. **register.php** - Registrasi customer tanpa hash

### Perubahan Detail:

#### Sebelum (Dengan Hash):
```php
// Saat registrasi
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Saat login
if(password_verify($password, $user['password']))
```

#### Sesudah (Tanpa Hash):
```php
// Saat registrasi
$password = $conn->real_escape_string($_POST['password']);

// Saat login
if($password === $user['password'])
```

---

## 🚀 Cara Implementasi

### Langkah 1: Upload File yang Sudah Dimodifikasi

Upload semua file ke server Anda, menggantikan file lama:
- `login.php`
- `admin/login.php`
- `register.php`

### Langkah 2: Update Password di Database

Jalankan file SQL `update_passwords.sql` di phpMyAdmin atau MySQL client Anda:

```sql
USE batik_cukurukuk;
UPDATE admin SET password = 'admin123' WHERE username = 'admin';
```

### Langkah 3: Testing

**Login Admin:**
- URL: `http://domain-anda.com/admin/login.php`
- Username: `admin`
- Password: `admin123`

**Registrasi Customer Baru:**
- Daftar customer baru akan langsung tersimpan tanpa hash
- Password yang diinput adalah password yang tersimpan

---

## 🔑 Default Login Credentials

### Admin:
- Username: `admin`
- Password: `admin123`

---

## 📊 Customer yang Sudah Terdaftar

Jika ada customer yang sudah terdaftar sebelumnya dengan password hash, mereka **TIDAK BISA LOGIN** sampai password mereka diupdate manual di database.

### Cara Update Password Customer Manual:

```sql
-- Ganti password customer tertentu
UPDATE customers 
SET password = 'password_baru' 
WHERE username = 'username_customer';

-- Atau update berdasarkan ID
UPDATE customers 
SET password = 'password123' 
WHERE id = 1;
```

---

## 🔄 Jika Ingin Kembali Menggunakan Hash Password

Jika suatu saat ingin kembali menggunakan sistem hash password yang lebih aman:

1. Kembalikan kode di `login.php`:
```php
if(password_verify($password, $user['password']))
```

2. Kembalikan kode di `admin/login.php`:
```php
if(password_verify($password, $admin['password']))
```

3. Kembalikan kode di `register.php`:
```php
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
```

4. Update semua password di database dengan hash:
```php
// Script PHP untuk generate password hash
$password = 'admin123';
$hashed = password_hash($password, PASSWORD_DEFAULT);
echo $hashed;
```

---

## 📝 Catatan Tambahan

- Password di database sekarang tersimpan dalam bentuk plain text
- Pastikan backup database Anda secara teratur
- Jangan share password admin ke orang lain
- Untuk production, **SANGAT DISARANKAN** menggunakan password hash

---

## 🆘 Troubleshooting

### Tidak bisa login setelah update?

1. Pastikan file `update_passwords.sql` sudah dijalankan
2. Cek password di database apakah sudah berubah menjadi plain text
3. Coba clear browser cache atau gunakan incognito mode

### Customer lama tidak bisa login?

Customer yang terdaftar sebelum perubahan masih memiliki password hash di database. Update password mereka manual atau minta mereka daftar ulang.

---

**Dibuat pada:** 12 Februari 2026
**Sistem:** BATIK CUKURUKUK POS System
