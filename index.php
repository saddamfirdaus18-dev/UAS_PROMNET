<?php
require_once 'config.php';

// Get categories
$stmt = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get featured products
$stmt = $conn->query("SELECT p.*, c.name as category_name FROM products p 
                      JOIN categories c ON p.category_id = c.id 
                      WHERE p.status = 'active' AND p.stock > 0 
                      ORDER BY p.created_at DESC LIMIT 8");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>saddam Store - Top Up Game Termurah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #68ea66ff 0%, #a2744bff 100%);
            color: white;
            padding: 80px 0;
        }
        .category-card {
            transition: transform 0.3s;
            cursor: pointer;
        }
        .category-card:hover {
            transform: translateY(-10px);
        }
        .product-card {
            transition: all 0.3s;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .product-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transform: translateY(-5px);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }
        .btn-gradient:hover {
            opacity: 0.9;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-controller"></i> topup saddam Store
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Produk</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">
                                <i class="bi bi-cart3"></i> Keranjang
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my_orders.php">Pesanan Saya</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> <?= $_SESSION['username'] ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <?php if (isAdmin()): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="admin/index.php">Dashboard Admin</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary text-white ms-2" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Top Up Game Termurah & Tercepat</h1>
            <p class="lead mb-4">Proses otomatis 24/7, Harga terjangkau, Aman & Terpercaya</p>
            <a href="products.php" class="btn btn-light btn-lg">Mulai Top Up <i class="bi bi-arrow-right"></i></a>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Pilih Game Favorit</h2>
            <div class="row g-4">
                <?php foreach ($categories as $category): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card category-card h-100" onclick="location.href='products.php?category=<?= $category['id'] ?>'">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="bi bi-controller display-4 text-primary"></i>
                            </div>
                            <h5 class="card-title"><?= htmlspecialchars($category['name']) ?></h5>
                            <p class="card-text text-muted small"><?= htmlspecialchars($category['description']) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Produk Terpopuler</h2>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card product-card h-100">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-gem display-5 text-warning"></i>
                            </div>
                            <span class="badge bg-info mb-2"><?= htmlspecialchars($product['category_name']) ?></span>
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="text-muted small"><?= htmlspecialchars($product['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <h4 class="text-primary mb-0"><?= formatRupiah($product['price']) ?></h4>
                            </div>
                            <small class="text-success"><i class="bi bi-check-circle"></i> Stok: <?= $product['stock'] ?></small>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <a href="products.php?id=<?= $product['id'] ?>" class="btn btn-gradient w-100">
                                <i class="bi bi-cart-plus"></i> Beli Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3">
                    <i class="bi bi-lightning-charge display-4 text-warning"></i>
                    <h5 class="mt-3">Proses Cepat</h5>
                    <p class="text-muted">Otomatis dalam hitungan detik</p>
                </div>
                <div class="col-md-3">
                    <i class="bi bi-shield-check display-4 text-success"></i>
                    <h5 class="mt-3">100% Aman</h5>
                    <p class="text-muted">Terpercaya & bergaransi</p>
                </div>
                <div class="col-md-3">
                    <i class="bi bi-wallet2 display-4 text-info"></i>
                    <h5 class="mt-3">Harga Terjangkau</h5>
                    <p class="text-muted">Harga termurah se-Indonesia</p>
                </div>
                <div class="col-md-3">
                    <i class="bi bi-headset display-4 text-danger"></i>
                    <h5 class="mt-3">CS 24/7</h5>
                    <p class="text-muted">Siap membantu kapan saja</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 Saddam Store. All rights reserved.</p>
            <p class="mb-0 small">Top Up Game Termurah & Tercepat</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>