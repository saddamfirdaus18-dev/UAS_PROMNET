<?php
require_once '../config.php';
requireAdmin();

// Handle delete
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([$_GET['delete']]);
    header("Location: users.php");
    exit();
}

// Get users
$stmt = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Users - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-speedometer2"></i> Admin Dashboard
            </a>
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
                    <a href="index.php" class="list-group-item list-group-item-action">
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
                    <a href="users.php" class="list-group-item list-group-item-action active">
                        <i class="bi bi-people"></i> Users
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 pt-3">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-people"></i> Kelola Users</h2>
                    <span class="badge bg-primary">Total: <?= count($users) ?> Users</span>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Nama Lengkap</th>
                                        <th>Phone</th>
                                        <th>Role</th>
                                        <th>Terdaftar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($users)): ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                                <p class="text-muted mt-2">Tidak ada data user</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><strong><?= $user['id'] ?></strong></td>
                                            <td>
                                                <i class="bi bi-person-circle"></i> 
                                                <strong><?= htmlspecialchars($user['username']) ?></strong>
                                            </td>
                                            <td><?= htmlspecialchars($user['email']) ?></td>
                                            <td><?= htmlspecialchars($user['full_name']) ?></td>
                                            <td>
                                                <?= $user['phone'] ? htmlspecialchars($user['phone']) : '<span class="text-muted">-</span>' ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $user['role'] == 'admin' ? 'danger' : 'primary' ?>">
                                                    <?= strtoupper($user['role']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <small>
                                                    <i class="bi bi-calendar-event"></i>
                                                    <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?php if ($user['role'] != 'admin'): ?>
                                                    <a href="users.php?delete=<?= $user['id'] ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Yakin hapus user <?= htmlspecialchars($user['username']) ?>?')">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </a>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-shield-lock"></i> Protected
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="alert alert-info mt-4">
                    <i class="bi bi-info-circle"></i>
                    <strong>Catatan:</strong> User dengan role "Admin" tidak dapat dihapus untuk keamanan sistem.
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>