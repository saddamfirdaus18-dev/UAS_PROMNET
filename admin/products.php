<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
<?php
require_once '../config.php';
requireAdmin();

// Handle actions
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: products.php");
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $status = $_POST['status'];
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, description=?, price=?, stock=?, status=? WHERE id=?");
        $stmt->execute([$name, $category_id, $description, $price, $stock, $status, $_POST['id']]);
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO products (name, category_id, description, price, stock, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $category_id, $description, $price, $stock, $status]);
    }
    header("Location: products.php");
    exit();
}

// Get products
$stmt = $conn->query("SELECT p.*, c.name as category_name FROM products p 
                      JOIN categories c ON p.category_id = c.id 
                      ORDER BY p.id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for dropdown
$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

// buat edit data
$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php"><i class="bi bi-speedometer2"></i> Admin Dashboard</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 bg-light vh-100 pt-3">
                <div class="list-group">
                    <a href="index.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="categories.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-folder"></i> Kategori
                    </a>
                    <a href="products.php" class="list-group-item list-group-item-action active">
                        <i class="bi bi-box"></i> Produk
                    </a>
                    <a href="transactions.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-receipt"></i> Transaksi
                    </a>
                    <a href="users.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-people"></i> Users
                    </a>
                </div>
            </div>

            <div class="col-md-10 pt-3">
                <h2 class="mb-4">Kelola Produk</h2>
                
                <!-- Add/ngedit Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><?= $edit_data ? 'Edit' : 'Tambah' ?> Produk</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <?php if ($edit_data): ?>
                                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Produk *</label>
                                    <input type="text" class="form-control" name="name" value="<?= $edit_data['name'] ?? '' ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kategori *</label>
                                    <select class="form-select" name="category_id" required>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat['id'] ?>" <?= ($edit_data && $edit_data['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($cat['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="description" rows="2"><?= $edit_data['description'] ?? '' ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Harga *</label>
                                    <input type="number" class="form-control" name="price" value="<?= $edit_data['price'] ?? '' ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Stok *</label>
                                    <input type="number" class="form-control" name="stock" value="<?= $edit_data['stock'] ?? '' ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Status *</label>
                                    <select class="form-select" name="status">
                                        <option value="active" <?= ($edit_data && $edit_data['status'] == 'active') ? 'selected' : '' ?>>Active</option>
                                        <option value="inactive" <?= ($edit_data && $edit_data['status'] == 'inactive') ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> <?= $edit_data ? 'Update' : 'Tambah' ?> Produk
                            </button>
                            <?php if ($edit_data): ?>
                                <a href="products.php" class="btn btn-secondary">Batal</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Kategori</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?= $product['id'] ?></td>
                                        <td><?= htmlspecialchars($product['name']) ?></td>
                                        <td><span class="badge bg-info"><?= htmlspecialchars($product['category_name']) ?></span></td>
                                        <td><?= formatRupiah($product['price']) ?></td>
                                        <td><?= $product['stock'] ?></td>
                                        <td>
                                            <span class="badge bg-<?= $product['status'] == 'active' ? 'success' : 'secondary' ?>">
                                                <?= $product['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="products.php?edit=<?= $product['id'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="products.php?delete=<?= $product['id'] ?>" class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Hapus produk ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>