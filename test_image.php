<?php
// Test file to verify image display
require_once 'config/database.php';

// Get the Iced Lychee Tea menu item
$query = "SELECT * FROM menus WHERE id = 1";
$result = mysqli_query($conn, $query);
$menu = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Gambar Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="mb-4">🧪 Test Gambar Menu</h1>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Data dari Database</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>ID:</th>
                        <td><?= $menu['id'] ?></td>
                    </tr>
                    <tr>
                        <th>Nama:</th>
                        <td><?= $menu['name'] ?></td>
                    </tr>
                    <tr>
                        <th>Kategori:</th>
                        <td><?= $menu['category'] ?></td>
                    </tr>
                    <tr>
                        <th>Path Gambar:</th>
                        <td><code><?= $menu['image'] ?></code></td>
                    </tr>
                    <tr>
                        <th>File Exists:</th>
                        <td>
                            <?php 
                            $file_path = __DIR__ . '/' . $menu['image'];
                            if (file_exists($file_path)) {
                                echo '<span class="badge bg-success">✅ File ditemukan</span>';
                                echo '<br><small class="text-muted">Full path: ' . $file_path . '</small>';
                            } else {
                                echo '<span class="badge bg-danger">❌ File tidak ditemukan</span>';
                                echo '<br><small class="text-muted">Looking for: ' . $file_path . '</small>';
                            }
                            ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Preview Gambar</h5>
            </div>
            <div class="card-body text-center">
                <?php if (!empty($menu['image']) && file_exists(__DIR__ . '/' . $menu['image'])): ?>
                    <img src="<?= $menu['image'] ?>" 
                         alt="<?= $menu['name'] ?>" 
                         class="img-fluid rounded shadow"
                         style="max-width: 400px;">
                    <p class="mt-3 text-success">✅ Gambar berhasil ditampilkan!</p>
                <?php else: ?>
                    <div class="alert alert-warning">
                        ⚠️ Gambar tidak dapat ditampilkan
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-4">
            <a href="index.php?page=menu" class="btn btn-primary">← Kembali ke Menu</a>
            <a href="index.php" class="btn btn-secondary">🏠 Home</a>
        </div>
    </div>
</body>
</html>
