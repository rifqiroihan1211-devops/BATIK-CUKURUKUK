<?php
require_once 'auth.php';

$success = '';

// Handle actions
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM slideshow WHERE id = $id");
    $success = 'Slide berhasil dihapus!';
}

if(isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->query("UPDATE slideshow SET is_active = NOT is_active WHERE id = $id");
    $success = 'Status slide berhasil diubah!';
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $judul = $conn->real_escape_string($_POST['judul']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $link = $conn->real_escape_string($_POST['link']);
    $urutan = (int)$_POST['urutan'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if($id > 0) {
        $conn->query("UPDATE slideshow SET judul='$judul', deskripsi='$deskripsi', 
            link='$link', urutan=$urutan, is_active=$is_active WHERE id=$id");
        $success = 'Slide berhasil diupdate!';
    } else {
        $conn->query("INSERT INTO slideshow (judul, deskripsi, gambar, link, urutan, is_active) 
            VALUES ('$judul', '$deskripsi', 'default.jpg', '$link', $urutan, $is_active)");
        $success = 'Slide berhasil ditambahkan!';
    }
}

$slides = $conn->query("SELECT * FROM slideshow ORDER BY urutan ASC");
$edit_slide = null;
if(isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_slide = $conn->query("SELECT * FROM slideshow WHERE id = $edit_id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Slideshow - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="main-content">
        <div class="top-bar">
            <h1>🖼️ Kelola Slideshow</h1>
            <button onclick="showModal()" class="btn btn-primary">+ Tambah Slide</button>
        </div>
        
        <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Link</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($slide = $slides->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $slide['urutan']; ?></td>
                        <td><?php echo htmlspecialchars($slide['judul']); ?></td>
                        <td><?php echo htmlspecialchars(substr($slide['deskripsi'], 0, 50)); ?>...</td>
                        <td><?php echo htmlspecialchars($slide['link']); ?></td>
                        <td>
                            <span class="badge <?php echo $slide['is_active'] ? 'badge-success' : 'badge-danger'; ?>">
                                <?php echo $slide['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                            </span>
                        </td>
                        <td>
                            <a href="?edit=<?php echo $slide['id']; ?>" class="btn-small btn-primary">Edit</a>
                            <a href="?toggle=<?php echo $slide['id']; ?>" class="btn-small btn-secondary">Toggle</a>
                            <a href="?delete=<?php echo $slide['id']; ?>" class="btn-small btn-danger" 
                               onclick="return confirm('Yakin hapus slide ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <div id="slideModal" class="modal" style="display: <?php echo $edit_slide ? 'flex' : 'none'; ?>">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2><?php echo $edit_slide ? 'Edit' : 'Tambah'; ?> Slide</h2>
            
            <form method="POST">
                <?php if($edit_slide): ?>
                <input type="hidden" name="id" value="<?php echo $edit_slide['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Judul *</label>
                    <input type="text" name="judul" value="<?php echo $edit_slide['judul'] ?? ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi *</label>
                    <textarea name="deskripsi" rows="3" required><?php echo $edit_slide['deskripsi'] ?? ''; ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Link (opsional)</label>
                        <input type="text" name="link" value="<?php echo $edit_slide['link'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Urutan *</label>
                        <input type="number" name="urutan" value="<?php echo $edit_slide['urutan'] ?? '1'; ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_active" <?php echo ($edit_slide && $edit_slide['is_active']) ? 'checked' : ''; ?>>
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
        function showModal() { document.getElementById('slideModal').style.display = 'flex'; }
        function closeModal() { window.location.href = 'slideshow.php'; }
    </script>
</body>
</html>