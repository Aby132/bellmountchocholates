<?php
session_start();
require '../db_connection.php';

// Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../signin.php");
    exit;
}

// Fetch all products with Category Name
$result = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | Bell Mount Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../styles.css"> 
    <style>
        body { background-color: #0a0505; color: #fff; }
        .table-glass {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 12px;
            overflow: hidden;
        }
        th { background-color: rgba(212, 175, 55, 0.1) !important; color: #D4AF37 !important; border-bottom: 1px solid rgba(212, 175, 55, 0.3); }
        td { background-color: transparent !important; color: rgba(255,255,255,0.8); border-bottom: 1px solid rgba(255,255,255,0.05); vertical-align: middle; }
        .product-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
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

                <div class="d-flex justify-content-between align-items-center mb-5 border-bottom border-secondary border-opacity-25 pb-3">
                    <h2 class="text-gold h3 mb-0">Manage Products</h2>
                    <a href="add_product.php" class="btn btn-custom btn--glow px-4"><i class="bi bi-plus-lg me-2"></i>Add New</a>
                </div>

                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($_GET['msg']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if(isset($_GET['err'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($_GET['err']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-glass table-responsive">
                    <table class="table mb-0 text-white">
                        <thead>
                            <tr>
                                <th class="py-3 ps-4 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Image</th>
                                <th class="py-3 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Name</th>
                                <th class="py-3 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Price</th>
                                <th class="py-3 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Category</th>
                                <th class="py-3 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Weight</th>
                                <th class="py-3 text-end pe-4 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td class="ps-4 py-3 bg-transparent text-white-50">
                                    <img src="../<?php echo htmlspecialchars($row['image_url']); ?>" class="product-thumb" alt="Product">
                                </td>
                                <td class="py-3 bg-transparent fw-bold text-white"><?php echo htmlspecialchars($row['name']); ?></td>
                                <td class="py-3 bg-transparent text-gold">Rs. <?php echo number_format($row['price'], 2); ?></td>
                                <td class="py-3 bg-transparent"><span class="badge border border-warning text-warning bg-transparent"><?php echo htmlspecialchars($row['category_name'] ? $row['category_name'] : $row['category']); ?></span></td>
                                <td class="py-3 bg-transparent text-white-50"><?php echo htmlspecialchars($row['weight']); ?></td>
                                <td class="py-3 text-end pe-4 bg-transparent">
                                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning border-opacity-25 hover-warning me-2"><i class="bi bi-pencil"></i></a>
                                    <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger border-opacity-25 hover-danger" onclick="return confirm('Are you sure you want to delete this product?');"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
