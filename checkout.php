<?php
require_once 'config.php';
requireLogin();

// Get cart items
$stmt = $conn->prepare("SELECT c.*, p.name, p.price, p.stock 
                        FROM cart c 
                        JOIN products p ON c.product_id = p.id 
                        WHERE c.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_method = $_POST['payment_method'];
    
    try {
        $conn->beginTransaction();
        
        // Create transaction
        $stmt = $conn->prepare("INSERT INTO transactions (user_id, total_amount, payment_method, status) VALUES (?, ?, ?, 'completed')");
        $stmt->execute([$_SESSION['user_id'], $total, $payment_method]);
        $transaction_id = $conn->lastInsertId();
        
        // Add transaction details and update stock
        foreach ($cart_items as $item) {
            // Add detail
            $stmt = $conn->prepare("INSERT INTO transaction_details (transaction_id, product_id, product_name, quantity, price, player_id, server_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$transaction_id, $item['product_id'], $item['name'], $item['quantity'], $item['price'], $item['player_id'], $item['server_id']]);
            
            // Update stock
            $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        // Clear cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        
        $conn->commit();
        
        header("Location: order_success.php?order=$transaction_id");
        exit();
    } catch (Exception $e) {
        $conn->rollBack();
        $error = "Checkout gagal: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout - saddam Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-controller"></i> saddam Store</a>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="mb-4"><i class="bi bi-credit-card"></i> Checkout</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Detail Pesanan</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="row border-bottom py-2">
                                <div class="col-8">
                                    <strong><?= htmlspecialchars($item['name']) ?></strong>
                                    <br><small>Player ID: <?= htmlspecialchars($item['player_id']) ?></small>
                                </div>
                                <div class="col-4 text-end">
                                    <?= formatRupiah($item['price']) ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h5>Metode Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" value="QRIS" id="qris" required>
                                <label class="form-check-label" for="qris">
                                    <i class="bi bi-qr-code"></i> QRIS
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" value="Transfer Bank" id="bank">
                                <label class="form-check-label" for="bank">
                                    <i class="bi bi-bank"></i> Transfer Bank
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" value="E-Wallet" id="ewallet">
                                <label class="form-check-label" for="ewallet">
                                    <i class="bi bi-wallet2"></i> E-Wallet (OVO, DANA, GoPay)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5>Ringkasan Pembayaran</h5>
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span><?= formatRupiah($total) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Biaya Admin:</span>
                                <span>Rp 0</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong class="text-primary fs-4"><?= formatRupiah($total) ?></strong>
                            </div>
                            <button type="submit" class="btn btn-success w-100 py-2">
                                <i class="bi bi-check-circle"></i> Bayar Sekarang
                            </button>
                            <a href="cart.php" class="btn btn-outline-secondary w-100 mt-2">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>