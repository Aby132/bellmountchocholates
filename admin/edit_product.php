<?php
session_start();
require '../db_connection.php';

// Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../signin.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: products.php");
    exit;
}

$message = '';
$messageType = '';
$errors = [];

// Fetch existing product data
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    header("Location: products.php?err=Product not found");
    exit;
}

// Pre-fill vars
$name = $product['name'];
$price = $product['price'];
$description = $product['description'];
$ingredients = $product['ingredients'];
$cat_id = $product['category_id'];
$db_image_path = $product['image_url'];

$w_val = floatval($product['weight'] ?? 0);
$w_unit = str_replace((string)$w_val, '', (string)($product['weight'] ?? ''));
if(!$w_unit) $w_unit = 'g';

// Handle Post
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? '';
    $description = $_POST['description'] ?? '';
    $ingredients = $_POST['ingredients'] ?? '';
    $cat_id = $_POST['category_id'] ?? '';
    $weight_value = $_POST['weight_value'] ?? '';
    $weight_unit = $_POST['weight_unit'] ?? 'g';
    
    // Check validation (override DB vars with POST vars for display)
    if (empty($name)) $errors['name'] = 'Product name is required';
    if (empty($price) || !is_numeric($price) || $price <= 0) $errors['price'] = 'Price must be a positive number';
    if (empty($description)) $errors['description'] = 'Description is required';
    if (empty($cat_id)) $errors['category_id'] = 'Please select a category';
    if (empty($weight_value) || !is_numeric($weight_value) || $weight_value <= 0) $errors['weight'] = 'Valid weight is required';
    
    $w_val = $weight_value;
    $w_unit = $weight_unit;
    $weight = $weight_value . $weight_unit;
    
    // Fetch slug
    $cat_slug = 'dark';
    $cat_res = $conn->query("SELECT slug FROM categories WHERE id = $cat_id");
    if($cat_res->num_rows > 0) $cat_slug = $cat_res->fetch_assoc()['slug'];
    
    if (empty($errors)) {
        // Image Handling
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
            $target_dir = "../assets/";
            $filename = time() . '_' . basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $filename;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                 $db_image_path = "assets/" . $filename;
            } else {
                 $message = "Failed to upload new image.";
                 $messageType = "danger";
            }
        }
    
        if (empty($message)) {
            $update_stmt = $conn->prepare("UPDATE products SET name=?, price=?, image_url=?, description=?, ingredients=?, category=?, category_id=?, weight=? WHERE id=?");
            $update_stmt->bind_param("sdssssisi", $name, $price, $db_image_path, $description, $ingredients, $cat_slug, $cat_id, $weight, $id);
            
            if ($update_stmt->execute()) {
                $message = "Product updated successfully!";
                $messageType = "success";
                // Refresh data
                $product['name'] = $name;
                $product['price'] = $price;
                $product['image_url'] = $db_image_path;
                $product['description'] = $description;
                $product['ingredients'] = $ingredients;
                $product['category'] = $cat_slug;
                $product['category_id'] = $cat_id;
                $product['weight'] = $weight;
            } else {
                $message = "Database error: " . $conn->error;
                $messageType = "danger";
            }
            $update_stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Bell Mount Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css"> 
    <style>
        body { background-color: #0a0505; color: #fff; }
        .form-glass {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 12px;
            padding: 30px;
        }
        .form-control, .form-select {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .form-control:focus, .form-select:focus {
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
                    <h2 class="text-gold h3 mb-0">Edit Product</h2>
                    <a href="products.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-2"></i>Back</a>
                </div>

                <?php if($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?> mb-4"><?php echo $message; ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-8">
                        <form method="POST" enctype="multipart/form-data" class="form-glass needs-validation" novalidate>
                            <div class="mb-3">
                                <label class="form-label text-white-50">Product Name</label>
                                <input type="text" name="name" class="form-control text-white <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($name); ?>" required>
                                <?php if(isset($errors['name'])): ?><div class="invalid-feedback"><?php echo $errors['name']; ?></div><?php endif; ?>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white-50">Price (Rs.)</label>
                                    <input type="number" step="0.01" name="price" class="form-control text-white <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($price); ?>" required>
                                    <?php if(isset($errors['price'])): ?><div class="invalid-feedback"><?php echo $errors['price']; ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white-50">Category</label>
                                    <select name="category_id" class="form-select text-white <?php echo isset($errors['category_id']) ? 'is-invalid' : ''; ?>" required>
                                        <?php
                                        $cats = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                                        while($c = $cats->fetch_assoc()):
                                            $selected = ($cat_id == $c['id']) ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $c['id']; ?>" class="text-dark" <?php echo $selected; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                    <?php if(isset($errors['category_id'])): ?><div class="invalid-feedback"><?php echo $errors['category_id']; ?></div><?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white-50">Weight</label>
                                <div class="input-group has-validation">
                                    <input type="number" name="weight_value" class="form-control text-white <?php echo isset($errors['weight']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($w_val); ?>" step="0.1" required>
                                    <select name="weight_unit" class="form-select text-white" style="max-width: 100px;">
                                        <option value="g" <?php echo ($w_unit == 'g') ? 'selected' : ''; ?>>g</option>
                                        <option value="kg" <?php echo ($w_unit == 'kg') ? 'selected' : ''; ?>>kg</option>
                                    </select>
                                    <?php if(isset($errors['weight'])): ?><div class="invalid-feedback"><?php echo $errors['weight']; ?></div><?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white-50">Description</label>
                                <textarea name="description" class="form-control text-white <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>" rows="4" required><?php echo htmlspecialchars($description); ?></textarea>
                                <?php if(isset($errors['description'])): ?><div class="invalid-feedback"><?php echo $errors['description']; ?></div><?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white-50">Ingredients (comma separated)</label>
                                <textarea name="ingredients" class="form-control text-white" rows="2" placeholder="e.g. Cocoa Mass, Sugar"><?php echo htmlspecialchars($ingredients); ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-white-50">Current Image</label>
                                <div class="mb-2">
                                    <img src="../<?php echo htmlspecialchars($db_image_path); ?>" alt="Current" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                </div>
                                <label class="form-label text-white-50 small">Upload to replace (optional)</label>
                                <input type="file" name="image" class="form-control text-white" accept="image/*">
                            </div>

                            <button type="submit" class="btn btn-custom btn--glow w-100 py-3 rounded-pill fw-bold">Update Product</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (() => {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            const forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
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
