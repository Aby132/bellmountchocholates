<?php
session_start();
require_once 'db_connection.php'; // DB connection

// Get Product ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = null;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }
    $stmt->close();
}

// Address fetching logic removed - now handled by order_address_modals.php via Ajax

// Redirect or show default if not found (or handle error gracefully)
if (!$product) {
    header("Location: products.php");
    exit;
}

// Parse Ingredients
$ingredients_list = [];
if (!empty($product['ingredients'])) {
    $ingredients_list = array_map('trim', explode(',', (string)($product['ingredients'] ?? '')));
}

// Determine Badge
$badge = '';
if ($product['category'] == 'dark') $badge = 'Best Seller';
if ($product['category'] == 'white') $badge = 'New';
if ($product['category'] == 'spicy') $badge = 'Exotic';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars((string)($product['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?> | Bell Mount Chocolates</title>
    <link rel="canonical" href="http://bellmountchocolates.in/product.php?id=<?php echo $product['id']; ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" href="assets/new_logo.png">
    <link rel="shortcut icon" type="image/png" href="assets/new_logo.png">
    <meta property="og:image" content="assets/new_logo.png">
</head>

<body>
    <?php include 'components/header.php'; ?>

    <main class="py-5" style="margin-top: 80px; min-height: 80vh;">
        <div class="container py-5">
            <!-- Back Button -->
            <a href="products.php" class="btn btn-sm btn-outline-warning border-opacity-25 rounded-pill mb-4"><i class="bi bi-arrow-left me-2"></i>Back to Collection</a>

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-5">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-gold text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="products.php" class="text-gold text-decoration-none">Collection</a></li>
                    <li class="breadcrumb-item active text-white mx-2" aria-current="page"><?php echo $product['name']; ?></li>
                </ol>
            </nav>

            <div class="row align-items-center gy-5 gx-lg-5">
                <!-- Product Image -->
                <div class="col-lg-6">
                    <div class="product-detail-img-wrapper position-relative text-center p-5 card-glass">
                        <?php if($badge): ?>
                            <span class="product-badge top-0 start-0 m-4"><?php echo $badge; ?></span>
                        <?php endif; ?>
                        <div class="floating-particle p1"></div>
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid product-detail-img" style="max-height: 400px; filter: drop-shadow(0 20px 30px rgba(0,0,0,0.5));">
                    </div>
                </div>

                <!-- Product Details -->
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-gold mb-2"><?php echo htmlspecialchars($product['name']); ?></h1>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="h2 text-white mb-0">Rs. <?php echo number_format((float)($product['price'] ?? 0), 2); ?></span>
                        <span class="text-white-50">/ <?php echo htmlspecialchars((string)($product['weight'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <p class="lead text-white-50 mb-5" style="font-weight: 300;"><?php echo $product['description']; ?></p>

                    <!-- Add to Cart -->
                    <!-- Add to Cart -->
                    <!-- Add to Cart -->
                    <div class="mb-5">
                        <!-- Quantity Row -->
                        <div class="d-flex align-items-center mb-4">
                            <label class="text-white-50 me-3">Qty:</label>
                            <div class="quantity-controller d-flex align-items-center border border-warning border-opacity-50 rounded-pill px-3 py-1">
                                <button class="btn btn-sm text-gold p-0 fw-bold" onclick="updateQuantity(-1)" style="font-size: 1.2rem; line-height: 1;">-</button>
                                <input type="number" id="qty" value="1" min="1" class="form-control bg-transparent text-white border-0 text-center shadow-none p-0 mx-2" style="width: 30px; -moz-appearance: textfield;">
                                <button class="btn btn-sm text-gold p-0 fw-bold" onclick="updateQuantity(1)" style="font-size: 1.2rem; line-height: 1;">+</button>
                            </div>
                        </div>

                        <!-- Buttons Row -->
                        <div class="d-flex gap-3 flex-wrap product-buttons-row">
                            <button class="btn btn-custom btn--glow flex-grow-1 py-3 rounded-pill" id="addToCartBtn">
                                <i class="bi bi-cart-plus me-2"></i>Add to Cart
                            </button>
                            <button class="btn btn-custom btn--glow flex-grow-1 py-3 rounded-pill" onclick="buyNowWhatsApp()">
                                <i class="bi bi-whatsapp me-2"></i>Buy Now
                            </button>
                        </div>
                        
                        
                        <!-- Custom Weight Notice -->
                        <div class="mt-2 text-white-50 small">
                            <i class="bi bi-box-seam text-gold me-2"></i>Looking for a specific quantity? <span class="text-gold">Custom weight orders available.</span>
                        </div>
                    </div>



                <!-- Ingredients -->
                <?php if(!empty($ingredients_list)): ?>
                <div class="mb-5">
                    <h5 class="text-white mb-3 text-uppercase small letter-spacing-2">Premium Ingredients</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach($ingredients_list as $ingredient): ?>
                            <div class="ingredient-pill">
                                <i class="bi bi-check2-circle"></i> <?php echo htmlspecialchars($ingredient); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php include 'components/order_address_modals.php'; ?>
    <script>
        function buyNowWhatsApp() {
            <?php if(!isset($_SESSION['user_id'])): ?>
                const currentUrl = encodeURIComponent(window.location.href);
                window.location.href = `signin.php?redirect=${currentUrl}`;
                return;
            <?php endif; ?>

            initiateOrderFlow((addressDetails) => {
                const name = "<?php echo htmlspecialchars($product['name']); ?>";
                const weight = "<?php echo htmlspecialchars($product['weight']); ?>";
                const price = <?php echo $product['price']; ?>;
                const qty = parseInt(document.getElementById('qty').value);
                
                const itemTotal = price * qty;
                let shipping = 100;
                const finalTotal = (itemTotal + shipping).toFixed(2);
                
                let message = `Hello Bell Mount, I would like to buy:%0a%0a• ${name} [${weight}] (x${qty}) - Rs. ${itemTotal.toFixed(2)}`;
                message += `%0a%0aItem Total: Rs. ${itemTotal.toFixed(2)}`;
                message += `%0aShipping: Rs. ${shipping}`;
                message += `%0a*Grand Total: Rs. ${finalTotal}*`;
                
                message += `%0a%0a*Delivery Details:*%0a${addressDetails}`;
                message += `%0a%0aPlease confirm availability.`;
                
                window.open(`https://wa.me/917025393910?text=${message}`, '_blank');
            });
        }

        function updateQuantity(change) {
            const input = document.getElementById('qty');
            let val = parseInt(input.value) + change;
            if (val < 1) val = 1;
            input.value = val;
        }

        document.getElementById('addToCartBtn').addEventListener('click', function() {
            const btn = this;
            const originalText = btn.innerHTML;
            const qty = document.getElementById('qty').value;
            const productId = <?php echo $product['id']; ?>;

            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
            btn.disabled = true;

            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', qty);

            fetch('add_to_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    btn.innerHTML = '<i class="bi bi-check2"></i> Added!';
                    btn.classList.remove('btn--glow');
                    btn.classList.add('btn-success');
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.classList.remove('btn-success');
                        btn.classList.add('btn--glow');
                        btn.disabled = false;
                    }, 2000);
                } else {
                    if(data.message === 'Please login first') {
                            window.location.href = 'signin.php';
                    } else {
                        alert(data.message);
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        });
    </script>
</body>
</html>
