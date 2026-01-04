<?php
require_once '../config.php';
requireAdmin();

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$total_products = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_transactions = $conn->query("SELECT COUNT(*) FROM transactions")->fetchColumn();
$total_revenue = $conn->query("SELECT SUM(total_amount) FROM transactions WHERE status = 'completed'")->fetchColumn();

// Get recent transactions
$stmt = $conn->query("SELECT t.*, u.username FROM transactions t 
                      JOIN users u ON t.user_id = u.id 
                      ORDER BY t.created_at DESC LIMIT 10");
$recent_transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - saddam Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php"><i class="bi bi-speedometer2"></i> Admin Dashboard</a>
            <div>
                <a href="../index.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-house"></i> Website
                </a>
                <a href="../logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 bg-light vh-100 pt-3">
                <div class="list-group">
                    <a href="index.php" class="list-group-item list-group-item-action active">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="categories.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-folder"></i> Kategori
                    </a>
                    <a href="products.php" class="list-group-item list-group-item-action">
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

            <!-- Main Content -->
            <div class="col-md-10 pt-3">
                <h2 class="mb-4">Dashboard</h2>
                
                <!-- Statistics Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <h6 class="card-title">Total Users</h6>
                                <h2><?= $total_users ?></h2>
                                <small><i class="bi bi-people"></i> Registered Users</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <h6 class="card-title">Total Produk</h6>
                                <h2><?= $total_products ?></h2>
                                <small><i class="bi bi-box"></i> Active Products</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning">
                            <div class="card-body">
                                <h6 class="card-title">Total Transaksi</h6>
                                <h2><?= $total_transactions ?></h2>
                                <small><i class="bi bi-receipt"></i> All Orders</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info">
                            <div class="card-body">
                                <h6 class="card-title">Total Revenue</h6>
                                <h4><?= formatRupiah($total_revenue) ?></h4>
                                <small><i class="bi bi-currency-dollar"></i> Total Income</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="card">
                    <div class="card-header">
                        <h5>Transaksi Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_transactions as $trans): ?>
                                    <tr>
                                        <td>#<?= $trans['id'] ?></td>
                                        <td><?= htmlspecialchars($trans['username']) ?></td>
                                        <td><?= formatRupiah($trans['total_amount']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $trans['status'] == 'completed' ? 'success' : 'warning' ?>">
                                                <?= $trans['status'] ?>
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($trans['created_at'])) ?></td>
                                        <td>
                                            <a href="transactions.php?id=<?= $trans['id'] ?>" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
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