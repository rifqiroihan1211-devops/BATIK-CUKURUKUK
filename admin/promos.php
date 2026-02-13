<?php
require_once 'auth.php';

$success = '';

if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM promos WHERE id = $id");
    $success = 'Promo berhasil dihapus!';
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $judul = $conn->real_escape_string($_POST['judul']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $diskon_persen = (int)$_POST['diskon_persen'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if($id > 0) {
        $conn->query("UPDATE promos SET judul='$judul', deskripsi='$deskripsi', 
            diskon_persen=$diskon_persen, tanggal_mulai='$tanggal_mulai', 
            tanggal_selesai='$tanggal_selesai', is_active=$is_active WHERE id=$id");
        $success = 'Promo berhasil diupdate!';
    } else {
        $conn->query("INSERT INTO promos (judul, deskripsi, diskon_persen, tanggal_mulai, tanggal_selesai, is_active, gambar) 
            VALUES ('$judul', '$deskripsi', $diskon_persen, '$tanggal_mulai', '$tanggal_selesai', $is_active, 'promo.jpg')");
        $success = 'Promo berhasil ditambahkan!';
    }
}

$promos = $conn->query("SELECT * FROM promos ORDER BY created_at DESC");
$edit_promo = null;
if(isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_promo = $conn->query("SELECT * FROM promos WHERE id = $edit_id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Promo - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main-content">
        <div class="top-bar">
            <h1>🎁 Kelola Promo</h1>
            <button onclick="showModal()" class="btn btn-primary">+ Tambah Promo</button>
        </div>
        
        <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Diskon</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($promo = $promos->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($promo['judul']); ?></td>
                        <td><?php echo $promo['diskon_persen']; ?>%</td>
                        <td><?php echo date('d M Y', strtotime($promo['tanggal_mulai'])); ?> - <?php echo date('d M Y', strtotime($promo['tanggal_selesai'])); ?></td>
                        <td>
                            <span class="badge <?php echo $promo['is_active'] ? 'badge-success' : 'badge-danger'; ?>">
                                <?php echo $promo['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                            </span>
                        </td>
                        <td>
                            <a href="?edit=<?php echo $promo['id']; ?>" class="btn-small btn-primary">Edit</a>
                            <a href="?delete=<?php echo $promo['id']; ?>" class="btn-small btn-danger" 
                               onclick="return confirm('Yakin hapus promo ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <div id="promoModal" class="modal" style="display: <?php echo $edit_promo ? 'flex' : 'none'; ?>">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2><?php echo $edit_promo ? 'Edit' : 'Tambah'; ?> Promo</h2>
            
            <form method="POST">
                <?php if($edit_promo): ?>
                <input type="hidden" name="id" value="<?php echo $edit_promo['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Judul Promo *</label>
                    <input type="text" name="judul" value="<?php echo $edit_promo['judul'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="3"><?php echo $edit_promo['deskripsi'] ?? ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Diskon Persen *</label>
                    <input type="number" name="diskon_persen" value="<?php echo $edit_promo['diskon_persen'] ?? ''; ?>" min="0" max="100" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Mulai *</label>
                        <input type="date" name="tanggal_mulai" value="<?php echo $edit_promo['tanggal_mulai'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Tanggal Selesai *</label>
                        <input type="date" name="tanggal_selesai" value="<?php echo $edit_promo['tanggal_selesai'] ?? ''; ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_active" <?php echo ($edit_promo && $edit_promo['is_active']) ? 'checked' : ''; ?>>
                        Aktif
                    </label>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function showModal() { document.getElementById('promoModal').style.display = 'flex'; }
        function closeModal() { window.location.href = 'promos.php'; }
    </script>
</body>
</html>