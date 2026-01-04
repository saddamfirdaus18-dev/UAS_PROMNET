<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang - saddam Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
<?php
require_once 'config.php';
requireLogin();

// Handle delete cart item
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['delete'], $_SESSION['user_id']]);
    header("Location: cart.php");
    exit();
}

// Get cart items
$stmt = $conn->prepare("SELECT c.*, p.name, p.price, p.image 
                        FROM cart c 
                        JOIN products p ON c.product_id = p.id 
                        WHERE c.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-controller"></i> topup saddam Store</a>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="mb-4"><i class="bi bi-cart3"></i> Keranjang Belanja</h2>
        
        <?php if (empty($cart_items)): ?>
            <div class="alert alert-info">
                Keranjang Anda kosong. <a href="products.php">Belanja sekarang</a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="row border-bottom py-3">
                                <div class="col-md-8">
                                    <h5><?= htmlspecialchars($item['name']) ?></h5>
                                    <p class="text-muted mb-1">Player ID: <?= htmlspecialchars($item['player_id']) ?></p>
                                    <?php if ($item['server_id']): ?>
                                        <p class="text-muted mb-1">Server: <?= htmlspecialchars($item['server_id']) ?></p>
                                    <?php endif; ?>
                                    <p class="text-primary fw-bold"><?= formatRupiah($item['price']) ?></p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <a href="cart.php?delete=<?= $item['id'] ?>" class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Hapus item ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Ringkasan Belanja</h5>
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span><?= formatRupiah($total) ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong class="text-primary"><?= formatRupiah($total) ?></strong>
                            </div>
                            <a href="checkout.php" class="btn btn-success w-100">
                                <i class="bi bi-credit-card"></i> Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>