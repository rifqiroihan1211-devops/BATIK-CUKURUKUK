# RINGKASAN PERUBAHAN - Login Tanpa Hash Password

## ✅ File yang Sudah Dimodifikasi

### 1. login.php (Customer Login)
**Baris yang diubah: 13-26**

**SEBELUM:**
```php
if($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if(password_verify($password, $user['password'])) {  // ← Menggunakan password_verify
        $_SESSION['customer_id'] = $user['id'];
        $_SESSION['customer_name'] = $user['nama'];
        $_SESSION['customer_username'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Password salah!';
    }
}
```

**SESUDAH:**
```php
if($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    // Login tanpa hash - perbandingan langsung
    if($password === $user['password']) {  // ← Sekarang perbandingan biasa
        $_SESSION['customer_id'] = $user['id'];
        $_SESSION['customer_name'] = $user['nama'];
        $_SESSION['customer_username'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Password salah!';
    }
}
```

---

### 2. admin/login.php (Admin Login)
**Baris yang diubah: 13-26**

**SEBELUM:**
```php
if($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    if(password_verify($password, $admin['password'])) {  // ← Menggunakan password_verify
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['nama'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Password salah!';
    }
}
```

**SESUDAH:**
```php
if($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    // Login tanpa hash - perbandingan langsung
    if($password === $admin['password']) {  // ← Sekarang perbandingan biasa
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['nama'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Password salah!';
    }
}
```

---

### 3. register.php (Customer Registration)
**Baris yang diubah: 7-13**

**SEBELUM:**
```php
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);  // ← Hash password
    $nama = $conn->real_escape_string($_POST['nama']);
    $email = $conn->real_escape_string($_POST['email']);
    $telepon = $conn->real_escape_string($_POST['telepon']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
```

**SESUDAH:**
```php
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    // Password tanpa hash - disimpan langsung
    $password = $conn->real_escape_string($_POST['password']);  // ← Simpan langsung
    $nama = $conn->real_escape_string($_POST['nama']);
    $email = $conn->real_escape_string($_POST['email']);
    $telepon = $conn->real_escape_string($_POST['telepon']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
```

---

## 📦 File Tambahan yang Dibuat

### update_passwords.sql
File SQL untuk mengupdate password admin yang sudah ada dari hash ke plain text.

**Isi:**
```sql
USE batik_cukurukuk;
UPDATE admin SET password = 'admin123' WHERE username = 'admin';
```

---

## 🔑 Login Credentials Setelah Update

**Admin:**
- Username: `admin`
- Password: `admin123`

**Customer Baru:**
- Password yang diinput = Password yang tersimpan (tanpa hash)

---

## ⚠️ PENTING!

1. **Jalankan update_passwords.sql** di database Anda setelah upload file
2. Password sekarang tersimpan dalam **plain text** di database
3. Ini **TIDAK AMAN** untuk website production/live
4. Gunakan hanya untuk development/testing

---

## 📋 Checklist Implementasi

- [ ] Upload `login.php` ke root folder
- [ ] Upload `register.php` ke root folder
- [ ] Upload folder `admin/` (termasuk `admin/login.php`)
- [ ] Jalankan `update_passwords.sql` di phpMyAdmin
- [ ] Test login admin dengan username: admin, password: admin123
- [ ] Test registrasi customer baru
- [ ] Test login customer yang baru didaftar

---

## 🆘 Jika Ada Masalah

1. **Tidak bisa login:** Pastikan SQL sudah dijalankan
2. **Error 500:** Cek file permission (chmod 644 untuk .php)
3. **Customer lama tidak bisa login:** Update password mereka manual di database

---

Semua file sudah siap digunakan! ✨
