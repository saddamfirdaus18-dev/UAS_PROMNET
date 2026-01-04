<?php
require_once 'config.php';
requireLogin();

// Get user orders
$stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - GameStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-controller"></i> Topup saddam Store</a>
            <div>
                <a href="profile.php" class="btn btn-outline-light btn-sm">Profile</a>
                <a href="index.php" class="btn btn-outline-light btn-sm ms-2">Home</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="mb-4"><i class="bi bi-receipt"></i> Pesanan Saya</h2>
        
        <?php if (empty($orders)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Anda belum memiliki pesanan. 
                <a href="products.php" class="alert-link">Belanja sekarang</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($orders as $order): ?>
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Order #<?= $order['id'] ?></strong>
                                <span class="ms-3 text-muted">
                                    <i class="bi bi-calendar"></i> 
                                    <?= date('d M Y, H:i', strtotime($order['created_at'])) ?>
                                </span>
                            </div>
                            <span class="badge bg-<?= $order['status'] == 'completed' ? 'success' : ($order['status'] == 'pending' ? 'warning' : 'danger') ?>">
                                <?= strtoupper($order['status']) ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <?php
                            $stmt = $conn->prepare("SELECT * FROM transaction_details WHERE transaction_id = ?");
                            $stmt->execute([$order['id']]);
                            $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            ?>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="text-muted mb-3">Item Pesanan:</h6>
                                    <?php foreach ($details as $detail): ?>
                                    <div class="mb-3 p-3 bg-light rounded">
                                        <strong><i class="bi bi-gem text-warning"></i> <?= htmlspecialchars($detail['product_name']) ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-person-badge"></i> Player ID: <strong><?= htmlspecialchars($detail['player_id']) ?></strong>
                                            <?php if ($detail['server_id']): ?>
                                                | <i class="bi bi-server"></i> Server: <strong><?= htmlspecialchars($detail['server_id']) ?></strong>
                                            <?php endif; ?>
                                        </small>
                                        <br>
                                        <small class="text-primary"><i class="bi bi-cash"></i> <?= formatRupiah($detail['price']) ?></small>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="col-md-4 text-end">
                                    <h6 class="text-muted">Informasi Pembayaran</h6>
                                    <p class="mb-2">
                                        <i class="bi bi-credit-card"></i> 
                                        <span class="badge bg-secondary"><?= $order['payment_method'] ?></span>
                                    </p>
                                    <hr>
                                    <h6 class="text-muted">Total Pembayaran</h6>
                                    <h3 class="text-primary mb-0">
                                        <?= formatRupiah($order['total_amount']) ?>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Saddam Store. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>