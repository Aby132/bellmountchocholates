<?php
session_start();
require 'db_connection.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch Cart Items
$sql = "SELECT c.id as cart_id, p.id as product_id, p.name, p.price, p.image_url, p.weight, c.quantity 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cartItems = [];
$subtotal = 0;
while ($row = $result->fetch_assoc()) {
    $cartItems[] = $row;
    $subtotal += ($row['price'] * $row['quantity']);
}
$shipping = ($subtotal > 500) ? 0 : 100;
$total = $subtotal + $shipping;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | Bell Mount Chocolates</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .cart-glass {
            background: rgba(26, 15, 13, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.1);
            border-radius: 16px;
        }
        .qty-btn {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }
        .qty-btn:hover {
            background: var(--color-gold);
            color: #000;
        }
    </style>

    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="shortcut icon" type="image/png" href="assets/favicon.png">
    <meta property="og:image" content="assets/favicon.png">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="py-5" style="min-height: 80vh; padding-top: 100px !important;">
        <div class="container">
            <h1 class="font-heading text-gold mb-5">Shopping Cart</h1>

            <?php if (empty($cartItems)): ?>
                <div class="text-center py-5 cart-glass">
                    <i class="bi bi-cart-x display-1 text-white-50 mb-3"></i>
                    <h3 class="text-white mb-3">Your cart is empty</h3>
                    <p class="text-white-50 mb-4">It looks like you haven't added any chocolates yet.</p>
                    <a href="products.php" class="btn btn-custom btn--glow px-5 rounded-pill">Shop Now</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <!-- Cart List -->
                    <div class="col-lg-8">
                        <div class="cart-glass p-4">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="row align-items-center mb-4 pb-4 border-bottom border-secondary border-opacity-25 cart-item" data-id="<?php echo $item['cart_id']; ?>">
                                    <div class="col-3 col-md-2">
                                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="img-fluid rounded">
                                    </div>
                                    <div class="col-9 col-md-4">
                                        <h5 class="text-white mb-1"><?php echo htmlspecialchars($item['name']); ?></h5>
                                        <small class="text-white-50 d-block mb-1 weight-val"><?php echo htmlspecialchars($item['weight']); ?></small>
                                        <p class="text-gold mb-0">Rs. <?php echo number_format($item['price'], 2); ?></p>
                                    </div>
                                    <div class="col-6 col-md-3 mt-3 mt-md-0 d-flex align-items-center gap-3">
                                        <button class="qty-btn" onclick="updateQty(<?php echo $item['cart_id']; ?>, -1)">-</button>
                                        <span class="text-white fw-bold qty-val"><?php echo $item['quantity']; ?></span>
                                        <button class="qty-btn" onclick="updateQty(<?php echo $item['cart_id']; ?>, 1)">+</button>
                                    </div>
                                    <div class="col-6 col-md-3 mt-3 mt-md-0 text-end">
                                        <p class="text-white fw-bold mb-2 item-total">Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                                        <button class="btn btn-link text-danger text-decoration-none p-0 small" onclick="removeItem(<?php echo $item['cart_id']; ?>)">Remove</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="col-lg-4">
                        <div class="cart-glass p-4 sticky-top" style="top: 100px;">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="text-white font-heading mb-0">Order Summary</h4>
                                <button class="btn btn-outline-danger btn-sm" onclick="clearCart()">Clear Cart</button>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-white-50">Subtotal</span>
                                <span class="text-white" id="subtotal">Rs. <?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="text-white-50">Shipping</span>
                                <span class="text-gold" id="shipping-cost"><?php echo ($shipping == 0) ? 'Free' : 'Rs. ' . $shipping; ?></span>
                            </div>
                            
                            <!-- Truck Icon Notice -->
                            <div class="alert bg-success bg-opacity-10 border-0 text-white-50 small mb-4 d-flex align-items-center">
                                <i class="bi bi-truck text-gold me-2 fs-5"></i>
                                <span>Free shipping on orders above Rs. 500</span>
                            </div>

                            <hr class="border-secondary border-opacity-50">
                            <div class="d-flex justify-content-between mb-4">
                                <span class="text-white h5">Total</span>
                                <span class="text-gold h4" id="total">Rs. <?php echo number_format($total, 2); ?></span>
                            </div>
                            <button onclick="checkoutWhatsApp()" class="btn btn-custom btn--glow w-100 py-3 rounded-pill fw-bold"><i class="bi bi-whatsapp me-2"></i>Place Order on WhatsApp</button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php include 'components/order_address_modals.php'; ?>
    <script>
        function checkoutWhatsApp() {
            // Trigger the address selection flow
            initiateOrderFlow((addressDetails) => {
                let message = "Hello Bell Mount, I would like to place an order:%0a%0a";
                const items = document.querySelectorAll('.cart-item');
                
                items.forEach(item => {
                    const name = item.querySelector('h5').innerText;
                    const weight = item.querySelector('.weight-val').innerText;
                    const qty = item.querySelector('.qty-val').innerText;
                    const price = item.querySelector('.item-total').innerText;
                    message += `• ${name} [${weight}] (x${qty}) - ${price}%0a`;
                });

                const subtotal = document.getElementById('subtotal').innerText;
                const shipping = document.getElementById('shipping-cost').innerText;
                const total = document.getElementById('total').innerText;
                
                message += `%0aItem Total: ${subtotal}%0aShipping: ${shipping}%0a*Grand Total: ${total}*%0a%0a*Delivery Details:*%0a${addressDetails}`;

                window.open(`https://wa.me/917025393910?text=${message}`, '_blank');
            });
        }

        function updateQty(cartId, change) {
            const formData = new FormData();
            formData.append('action', 'update_quantity');
            formData.append('cart_id', cartId);
            formData.append('change', change);

            fetch('update_cart_action.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    const row = document.querySelector(`.cart-item[data-id="${cartId}"]`);
                    row.querySelector('.qty-val').innerText = data.new_quantity;
                    
                    document.getElementById('subtotal').innerText = 'Rs. ' + data.subtotal;
                    document.getElementById('shipping-cost').innerText = (data.shipping == 0 || data.shipping == 'Free') ? 'Free' : 'Rs. ' + data.shipping;
                    document.getElementById('total').innerText = 'Rs. ' + data.total;
                    
                    const priceEl = row.querySelector('.col-9 p');
                    const price = parseFloat(priceEl.innerText.replace('Rs. ', '').replace(',', ''));
                    const newItemTotal = price * data.new_quantity;
                    row.querySelector('.item-total').innerText = 'Rs. ' + newItemTotal.toFixed(2);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: data.message || 'Error updating cart',
                        background: '#1a0f0d',
                        color: '#fff',
                        confirmButtonColor: '#D4AF37'
                    });
                }
            });
        }

        function removeItem(cartId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to remove this item?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!',
                background: '#1a0f0d',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('action', 'remove_item');
                    formData.append('cart_id', cartId);

                    fetch('update_cart_action.php', { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            document.querySelector(`.cart-item[data-id="${cartId}"]`).remove();
                            document.getElementById('subtotal').innerText = 'Rs. ' + data.subtotal;
                            document.getElementById('shipping-cost').innerText = (data.shipping == 0 || data.shipping == 'Free') ? 'Free' : 'Rs. ' + data.shipping;
                            document.getElementById('total').innerText = 'Rs. ' + data.total;
                            
                            Swal.fire({
                                title: 'Removed!',
                                text: 'Item has been removed.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false,
                                background: '#1a0f0d',
                                color: '#fff'
                            });

                            if(document.querySelectorAll('.cart-item').length === 0) setTimeout(() => location.reload(), 1500);
                        }
                    });
                }
            })
        }

        function clearCart() {
            Swal.fire({
                title: 'Clear Cart?',
                text: "This will remove all items from your cart!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, clear it!',
                background: '#1a0f0d',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('action', 'clear_cart');

                    fetch('update_cart_action.php', { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire({
                                title: 'Cleared!',
                                text: 'Your cart is now empty.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false,
                                background: '#1a0f0d',
                                color: '#fff'
                            }).then(() => {
                                location.reload();
                            });
                        }
                    });
                }
            })
        }
    </script>
</body>
</html>
