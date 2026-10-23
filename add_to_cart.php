<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start();
require __DIR__ . '/db_connection.php';
ob_clean();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login first']);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = (int)$_SESSION['user_id'];
    $product_identifier = $_POST['product_id'] ?? null;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    if ($quantity < 1) $quantity = 1;

    if ($product_identifier === null || $product_identifier === '') {
        echo json_encode(['status' => 'error', 'message' => 'Product identifier required']);
        exit;
    }

    try {
        if (is_numeric($product_identifier)) {
            $stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_identifier);
        } else {
            $stmt = $conn->prepare("SELECT id FROM products WHERE category = ? LIMIT 1");
            $stmt->bind_param("s", $product_identifier);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $real_product_id = (int)$result->fetch_assoc()['id'];
            $stmt->close();
            
            $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
            $check->bind_param("ii", $user_id, $real_product_id);
            $check->execute();
            $checkRes = $check->get_result();

            if ($checkRes->num_rows > 0) {
                $cartRow = $checkRes->fetch_assoc();
                $newQty = (int)$cartRow['quantity'] + $quantity;
                $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                $update->bind_param("ii", $newQty, $cartRow['id']);
                $update->execute();
                $update->close();
            } else {
                $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $insert->bind_param("iii", $user_id, $real_product_id, $quantity);
                $insert->execute();
                $insert->close();
            }
            $check->close();
            
            echo json_encode(['status' => 'success', 'message' => 'Added to cart']);
        } else {
            $stmt->close();
            echo json_encode(['status' => 'error', 'message' => 'Product not found']);
        }
    } catch (mysqli_sql_exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}