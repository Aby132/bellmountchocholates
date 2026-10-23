<?php
session_start();
require '../db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../signin.php");
    exit;
}

$id = $_GET['id'] ?? 0;
// Fetch
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();

if (!$category) {
    header("Location: categories.php");
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name) ?? ''));

    if (!empty($name)) {
        $update = $conn->prepare("UPDATE categories SET name = ?, slug = ? WHERE id = ?");
        $update->bind_param("ssi", $name, $slug, $id);
        
        if ($update->execute()) {
            $message = "Category updated successfully!";
            $messageType = "success";
            $category['name'] = $name; // Update view
        } else {
            $message = "Error: " . $conn->error;
            $messageType = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category | Bell Mount Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../styles.css"> 
    <style>
        body { background-color: #0a0505; color: #fff; }
        .form-glass {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 12px;
            padding: 30px;
        }
        .form-control {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.05);
            border-color: #D4AF37;
            color: #fff;
            box-shadow: none;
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

                <div class="d-flex justify-content-between align-items-center mb-5 border-bottom border-secondary border-opacity-25 pb-3">
                    <h2 class="text-gold h3 mb-0">Edit Category</h2>
                    <a href="categories.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-2"></i>Back</a>
                </div>

                <?php if($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?> mb-4"><?php echo $message; ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-6">
                        <form method="POST" class="form-glass needs-validation" novalidate>
                            <div class="mb-4">
                                <label class="form-label text-white-50">Category Name</label>
                                <input type="text" name="name" class="form-control text-white" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                            </div>

                            <button type="submit" class="btn btn-custom btn--glow w-100 py-3 rounded-pill fw-bold">Update Category</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</body>
</html>
