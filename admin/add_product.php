<?php
session_start();
require '../db_connection.php';

// Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../signin.php");
    exit;
}

$message = '';
$messageType = '';
$errors = [];

// Initialize variables to retain values
$name = '';
$price = '';
$description = '';
$ingredients = '';
$weight_value = '';
$weight_unit = 'g';
$cat_id = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? '';
    $description = $_POST['description'] ?? '';
    $ingredients = $_POST['ingredients'] ?? '';
    $cat_id = $_POST['category_id'] ?? '';
    $weight_value = $_POST['weight_value'] ?? '';
    $weight_unit = $_POST['weight_unit'] ?? 'g';
    
    // Validation
    if (empty($name)) $errors['name'] = 'Product name is required';
    if (empty($price) || !is_numeric($price) || $price <= 0) $errors['price'] = 'Price must be a positive number';
    if (empty($description)) $errors['description'] = 'Description is required';
    if (empty($cat_id)) $errors['category_id'] = 'Please select a category';
    if (empty($weight_value) || !is_numeric($weight_value) || $weight_value <= 0) $errors['weight'] = 'Valid weight is required';
    
    $weight = $weight_value . $weight_unit;
    
    // Image Validation
    if (!isset($_FILES['image']) || $_FILES['image']['error'] == UPLOAD_ERR_NO_FILE) {
        $errors['image'] = 'Product image is required';
    }

    if (empty($errors)) {
        // Image Upload
        $target_dir = "../assets/";
        // Use timestamp to prevent overwrite/caching issues
        $filename = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        $db_image_path = "assets/" . $filename;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        
    // Fetch slug for legacy support
    $cat_id = intval($_POST['category_id']);
    $cat_slug = 'dark'; // default
    $cat_res = $conn->query("SELECT slug FROM categories WHERE id = $cat_id");
    if($cat_res->num_rows > 0) {
        $cat_slug = $cat_res->fetch_assoc()['slug'];
    }

    if (empty($message)) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, image_url, description, ingredients, category, category_id, weight) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdssssis", $name, $price, $db_image_path, $description, $ingredients, $cat_slug, $cat_id, $weight);
        
        if ($stmt->execute()) {
            $message = "Product added successfully!";
            $messageType = "success";
        } else {
            $message = "Database error: " . $stmt->error;
            $messageType = "danger";
        }
        $stmt->close();
    }
        } else {
            $message = "Failed to upload image.";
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
    <title>Add Product | Bell Mount Admin</title>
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
                    <h2 class="text-gold h3 mb-0">Add New Product</h2>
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
                                        <option value="" class="text-dark">Select Category</option>
                                        <?php
                                        $cats = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                                        while($c = $cats->fetch_assoc()):
                                            $selected = ($cat_id == $c['id']) ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $c['id']; ?>" data-slug="<?php echo $c['slug']; ?>" class="text-dark" <?php echo $selected; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                    <?php if(isset($errors['category_id'])): ?><div class="invalid-feedback"><?php echo $errors['category_id']; ?></div><?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-white-50">Weight</label>
                                <div class="input-group has-validation">
                                    <input type="number" name="weight_value" class="form-control text-white <?php echo isset($errors['weight']) ? 'is-invalid' : ''; ?>" placeholder="80" step="0.1" value="<?php echo htmlspecialchars($weight_value); ?>" required>
                                    <select name="weight_unit" class="form-select text-white" style="max-width: 100px;">
                                        <option value="g" <?php echo ($weight_unit == 'g') ? 'selected' : ''; ?>>g</option>
                                        <option value="kg" <?php echo ($weight_unit == 'kg') ? 'selected' : ''; ?>>kg</option>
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
                                <textarea name="ingredients" class="form-control text-white" rows="2" placeholder="e.g. Cocoa Mass, Sugar, Cocoa Butter"><?php echo htmlspecialchars($ingredients); ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-white-50">Product Image</label>
                                <input type="file" name="image" class="form-control text-white <?php echo isset($errors['image']) ? 'is-invalid' : ''; ?>" accept="image/*" required>
                                <?php if(isset($errors['image'])): ?><div class="invalid-feedback"><?php echo $errors['image']; ?></div><?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-custom btn--glow w-100 py-3 rounded-pill fw-bold">Add Product</button>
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
