<?php
require_once 'config.php';
requireLogin();

if (!isset($_GET['order'])) {
    header("Location: index.php");
    exit();
}

$order_id = $_GET['order'];
$stmt = $conn->prepare("SELECT t.*, u.username FROM transactions t 
                        JOIN users u ON t.user_id = u.id 
                        WHERE t.id = ? AND t.user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: index.php");
    exit();
}

// Get order details
$stmt = $conn->prepare("SELECT * FROM transaction_details WHERE transaction_id = ?");
$stmt->execute([$order_id]);
$details = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Berhasil - GameStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .success-animation {
            animation: scaleIn 0.5s ease-in-out;
        }
        @keyframes scaleIn {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        .checkmark-circle {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-md-7">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <!-- Success Icon -->
                        <div class="text-center success-animation">
                            <div class="checkmark-circle d-inline-block">
                                <i class="bi bi-check-circle-fill text-success" style="font-size: 100px;"></i>
                            </div>
                            <h2 class="mt-4 mb-2 fw-bold">Pembayaran Berhasil!</h2>
                            <p class="text-muted mb-4">Terima kasih telah berbelanja di GameStore</p>
                        </div>
                        
                        <!-- Order Summary -->
                        <div class="alert alert-success border-0 shadow-sm">
                            <h5 class="alert-heading">
                                <i class="bi bi-receipt"></i> Ringkasan Order
                            </h5>
                            <hr>
                            <div class="row">
                                <div class="col-6">
                                    <p class="mb-2"><strong>Order ID:</strong></p>
                                    <p class="mb-2"><strong>Total Pembayaran:</strong></p>
                                    <p class="mb-2"><strong>Metode Bayar:</strong></p>
                                    <p class="mb-0"><strong>Status:</strong></p>
                                </div>
                                <div class="col-6 text-end">
                                    <p class="mb-2">#<?= $order['id'] ?></p>
                                    <p class="mb-2 text-primary fw-bold"><?= formatRupiah($order['total_amount']) ?></p>
                                    <p class="mb-2"><span class="badge bg-info"><?= $order['payment_method'] ?></span></p>
                                    <p class="mb-0"><span class="badge bg-success">Completed</span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Order Details -->
                        <div class="card bg-light border-0 mb-4">
                            <div class="card-body">
                                <h6 class="mb-3 fw-bold">
                                    <i class="bi bi-bag-check"></i> Item yang Dibeli:
                                </h6>
                                <?php foreach ($details as $detail): ?>
                                <div class="border-bottom pb-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong class="text-primary">
                                                <i class="bi bi-gem"></i> <?= htmlspecialchars($detail['product_name']) ?>
                                            </strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="bi bi-person-badge"></i> Player ID: 
                                                <strong><?= htmlspecialchars($detail['player_id']) ?></strong>
                                                <?php if ($detail['server_id']): ?>
                                                    <br>
                                                    <i class="bi bi-server"></i> Server ID: 
                                                    <strong><?= htmlspecialchars($detail['server_id']) ?></strong>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <strong class="text-success"><?= formatRupiah($detail['price']) ?></strong>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Info Box -->
                        <div class="alert alert-info border-0 shadow-sm mb-4">
                            <i class="bi bi-info-circle"></i>
                            <strong>Catatan:</strong> Item akan dikirim ke akun game Anda dalam 1-5 menit. 
                            Pastikan Player ID dan Server ID yang Anda masukkan sudah benar.
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <a href="my_orders.php" class="btn btn-primary btn-lg">
                                <i class="bi bi-receipt-cutoff"></i> Lihat Semua Pesanan Saya
                            </a>
                            <a href="products.php" class="btn btn-outline-success btn-lg">
                                <i class="bi bi-cart-plus"></i> Belanja Lagi
                            </a>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-house-door"></i> Kembali ke Home
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Thank You Message -->
                <div class="text-center mt-4 text-white">
                    <p class="mb-0">
                        <i class="bi bi-heart-fill text-danger"></i> 
                        Terima kasih telah mempercayai Saddam Store!
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>