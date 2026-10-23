<?php
session_start();
require '../db_connection.php';

// Check Admin Role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../signin.php");
    exit;
}

// Stats
$uRes = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'");
$userCount = $uRes ? (int)($uRes->fetch_assoc()['c'] ?? 0) : 0;
$pRes = $conn->query("SELECT COUNT(*) as c FROM products");
$productCount = $pRes ? (int)($pRes->fetch_assoc()['c'] ?? 0) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Bell Mount</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Reuse main styles but override specifics -->
    <link rel="stylesheet" href="../styles.css"> 
    <style>
        body { background-color: #0a0505; }
        .sidebar {
            background: rgba(26, 15, 13, 0.95);
            border-right: 1px solid rgba(212, 175, 55, 0.2);
            min-height: 100vh;
        }
        .nav-link { color: rgba(255,255,255,0.7); display: flex; align-items: center; gap: 10px; padding: 12px 20px; }
        .nav-link:hover, .nav-link.active {
            background: rgba(212, 175, 55, 0.1);
            color: #D4AF37;
            border-right: 3px solid #D4AF37;
        }
        .stat-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 24px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include 'components/sidebar.php'; ?>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <!-- Mobile Header -->
                <div class="d-md-none d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary border-opacity-25 pb-3">
                    <a href="dashboard.php" class="text-gold fw-bold h5 mb-0 text-decoration-none">Admin Panel</a>
                    <button class="btn btn-outline-light btn-sm rounded" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                </div>

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom border-secondary border-opacity-25">
                    <h1 class="h2 text-white">Dashboard Overview</h1>
                    <div class="btn-toolbar mb-2 mb-md-0 d-none d-md-flex">
                         <span class="text-white-50">Welcome, Admin</span>
                    </div>
                </div>

                <!-- Stats -->
                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h6 class="text-white-50 text-uppercase small">Total Products</h6>
                            <h2 class="text-gold display-6 fw-bold mb-0"><?php echo $productCount; ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h6 class="text-white-50 text-uppercase small">Registered Users</h6>
                            <h2 class="text-white display-6 fw-bold mb-0"><?php echo $userCount; ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                         <div class="stat-card" style="border-color: rgba(25, 135, 84, 0.3);">
                            <h6 class="text-white-50 text-uppercase small">System Status</h6>
                            <h2 class="text-success display-6 fw-bold mb-0">Active</h2>
                        </div>
                    </div>
                </div>
                
                <h4 class="text-white mb-3">Quick Actions</h4>
                <div class="d-flex gap-3">
                    <a href="add_product.php" class="btn btn-custom btn--glow px-4"><i class="bi bi-plus-lg me-2"></i>Add New Product</a>
                    <a href="users.php" class="btn btn-outline-light px-4"><i class="bi bi-person-gear me-2"></i>Manage Users</a>
                </div>

            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
