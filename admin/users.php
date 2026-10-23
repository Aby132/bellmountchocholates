<?php
session_start();
require '../db_connection.php';

// Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../signin.php");
    exit;
}

// Fetch Users
$result = $conn->query("SELECT id, full_name, email, role, created_at FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Bell Mount Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        td { background-color: transparent !important; color: rgba(255,255,255,0.8); border-bottom: 1px solid rgba(255,255,255,0.05); }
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
                    <h2 class="text-gold h3 mb-0">Manage Users</h2>
                </div>

                <div class="table-glass table-responsive">
                    <table class="table mb-0 text-white">
                        <thead>
                            <tr>
                                <th class="py-3 ps-4 bg-transparent text-gold border-bottom border-secondary border-opacity-25">ID</th>
                                <th class="py-3 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Name</th>
                                <th class="py-3 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Email</th>
                                <th class="py-3 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Role</th>
                                <th class="py-3 bg-transparent text-gold border-bottom border-secondary border-opacity-25">Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td class="ps-4 py-3 bg-transparent text-white-50">#<?php echo $row['id']; ?></td>
                                <td class="py-3 bg-transparent fw-bold text-white"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td class="py-3 bg-transparent text-white-50"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td class="py-3 bg-transparent">
                                    <?php if($row['role'] == 'admin'): ?>
                                        <span class="badge bg-warning text-dark">Admin</span>
                                    <?php else: ?>
                                        <span class="badge border border-secondary text-secondary bg-transparent">User</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 bg-transparent text-white-50"><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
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
