<?php
session_start();
require '../db_connection.php';

// Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../signin.php");
    exit;
}

$result = $conn->query("SELECT * FROM categories ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories | Bell Mount Admin</title>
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
        .btn-custom { background: linear-gradient(45deg, #D4AF37, #C5A028); border: none; color: #000; }
        .text-gold { color: #D4AF37 !important; }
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
                    <h2 class="text-gold h3 mb-0">Manage Categories</h2>
                    <a href="add_category.php" class="btn btn-custom btn--glow px-4"><i class="bi bi-plus-lg me-2"></i>Add Category</a>
                </div>

                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($_GET['msg']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="alert alert-warning border-0 bg-opacity-10 bg-warning text-warning mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i> Warning: Deleting a category will definitely delete all products associated with it.
                </div>

                <div class="table-glass table-responsive">
                    <table class="table mb-0 text-white">
                        <thead>
                            <tr>
                                <th class="py-3 ps-4 bg-transparent text-gold border-bottom border-secondary border-opacity-25">ID</th>
                                <th class="py-3 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Name</th>
                                <th class="py-3 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Slug</th>
                                <th class="py-3 text-end pe-4 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td class="ps-4 py-3 bg-transparent text-white-50">#<?php echo $row['id']; ?></td>
                                <td class="py-3 bg-transparent fw-bold text-white"><?php echo htmlspecialchars($row['name']); ?></td>
                                <td class="py-3 bg-transparent text-white-50"><?php echo htmlspecialchars($row['slug']); ?></td>
                                <td class="py-3 text-end pe-4 bg-transparent">
                                    <a href="edit_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning border-opacity-25 hover-warning me-2"><i class="bi bi-pencil"></i></a>
                                    <a href="delete_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger border-opacity-25 hover-danger" onclick="return confirm('Deleting this category will delete ALL linked products immediately. Are you absolutely sure?');"><i class="bi bi-trash"></i></a>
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
