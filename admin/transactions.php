<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Transaksi - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
<?php
require_once '../config.php';
requireAdmin();

// Handle status update
if (isset($_GET['update_status'])) {
    $stmt = $conn->prepare("UPDATE transactions SET status = ? WHERE id = ?");
    $stmt->execute([$_GET['status'], $_GET['update_status']]);
    header("Location: transactions.php");
    exit();
}

// Get search parameter
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Get transactions
$sql = "SELECT t.*, u.username FROM transactions t 
        JOIN users u ON t.user_id = u.id";
if ($search) {
    $sql .= " WHERE t.id LIKE :search OR u.username LIKE :search";
}
$sql .= " ORDER BY t.created_at DESC";

$stmt = $conn->prepare($sql);
if ($search) {
    $stmt->bindValue(':search', "%$search%");
}
$stmt->execute();
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get transaction details if viewing
$view_details = null;
if (isset($_GET['view'])) {
    $stmt = $conn->prepare("SELECT td.*, p.name as product_name 
                            FROM transaction_details td 
                            LEFT JOIN products p ON td.product_id = p.id 
                            WHERE td.transaction_id = ?");
    $stmt->execute([$_GET['view']]);
    $view_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                    <a href="products.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-box"></i> Produk
                    </a>
                    <a href="transactions.php" class="list-group-item list-group-item-action active">
                        <i class="bi bi-receipt"></i> Transaksi
                    </a>
                    <a href="users.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-people"></i> Users
                    </a>
                </div>
            </div>

            <div class="col-md-10 pt-3">
                <h2 class="mb-4">Kelola Transaksi</h2>
                
                <!-- Search -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-10">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Cari transaksi (ID atau username)..." 
                                       value="<?= htmlspecialchars($search) ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search"></i> Cari
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Transactions Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Username</th>
                                        <th>Total</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transactions as $trans): ?>
                                    <tr>
                                        <td><strong>#<?= $trans['id'] ?></strong></td>
                                        <td><?= htmlspecialchars($trans['username']) ?></td>
                                        <td><?= formatRupiah($trans['total_amount']) ?></td>
                                        <td><span class="badge bg-secondary"><?= $trans['payment_method'] ?></span></td>
                                        <td>
                                            <select class="form-select form-select-sm" 
                                                    onchange="location.href='transactions.php?update_status=<?= $trans['id'] ?>&status='+this.value">
                                                <option value="pending" <?= $trans['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                <option value="completed" <?= $trans['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                                <option value="cancelled" <?= $trans['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                            </select>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($trans['created_at'])) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                                    data-bs-target="#detailModal<?= $trans['id'] ?>">
                                                <i class="bi bi-eye"></i> Detail
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Detail Modal -->
                                    <div class="modal fade" id="detailModal<?= $trans['id'] ?>">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail Transaksi #<?= $trans['id'] ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <?php
                                                    $stmt = $conn->prepare("SELECT * FROM transaction_details WHERE transaction_id = ?");
                                                    $stmt->execute([$trans['id']]);
                                                    $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                                    ?>
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>Produk</th>
                                                                <th>Player ID</th>
                                                                <th>Server</th>
                                                                <th>Harga</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($details as $detail): ?>
                                                            <tr>
                                                                <td><?= htmlspecialchars($detail['product_name']) ?></td>
                                                                <td><?= htmlspecialchars($detail['player_id']) ?></td>
                                                                <td><?= htmlspecialchars($detail['server_id']) ?></td>
                                                                <td><?= formatRupiah($detail['price']) ?></td>
                                                            </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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