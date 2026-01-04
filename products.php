<?php
require_once 'config.php';

$category_id = isset($_GET['category']) ? $_GET['category'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT p.*, c.name as category_name FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 'active' AND p.stock > 0";

if ($category_id) {
    $sql .= " AND p.category_id = :category_id";
}
if ($search) {
    $sql .= " AND (p.name LIKE :search OR c.name LIKE :search)";
}

$stmt = $conn->prepare($sql);
if ($category_id) $stmt->bindValue(':category_id', $category_id);
if ($search) $stmt->bindValue(':search', "%$search%");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for filter
$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    requireLogin();
    
    $product_id = $_POST['product_id'];
    $player_id = $_POST['player_id'];
    $server_id = $_POST['server_id'];
    
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, player_id, server_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $product_id, $player_id, $server_id]);
    
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - GameStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-controller"></i> topup saddam Store</a>
            <div class="ms-auto">
                <a href="cart.php" class="btn btn-outline-light"><i class="bi bi-cart3"></i> Keranjang</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="mb-4">Semua Produk</h2>
        
        <!-- Filter -->
        <div class="row mb-4">
            <div class="col-md-8">
                <form method="GET" class="d-flex">
                    <input type="text" class="form-control" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-primary ms-2" type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="col-md-4">
                <select class="form-select" onchange="location.href='products.php?category='+this.value">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
            <div class="col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="badge bg-info mb-2"><?= htmlspecialchars($product['category_name']) ?></span>
                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="text-muted small"><?= htmlspecialchars($product['description']) ?></p>
                        <h4 class="text-primary"><?= formatRupiah($product['price']) ?></h4>
                        <small class="text-success">Stok: <?= $product['stock'] ?></small>
                    </div>
                    <div class="card-footer bg-white">
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#buyModal<?= $product['id'] ?>">
                            <i class="bi bi-cart-plus"></i> Beli
                        </button>
                    </div>
                </div>
            </div>

            <!-- Buy Modal -->
            <div class="modal fade" id="buyModal<?= $product['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title"><?= htmlspecialchars($product['name']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label">Player ID / User ID *</label>
                                    <input type="text" class="form-control" name="player_id" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Server ID (jika ada)</label>
                                    <input type="text" class="form-control" name="server_id">
                                </div>
                                <div class="alert alert-info">
                                    <strong>Harga:</strong> <?= formatRupiah($product['price']) ?>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="add_to_cart" class="btn btn-primary">Tambah ke Keranjang</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>