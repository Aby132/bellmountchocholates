<?php
session_start();
ob_start();
require 'db_connection.php';
ob_clean();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action === 'update_quantity') {
    $cart_id = intval($_POST['cart_id']);
    $change = intval($_POST['change']); // +1 or -1

    // Get current quantity
    $stmt = $conn->prepare("SELECT quantity FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $new_qty = $row['quantity'] + $change;
        if ($new_qty < 1) $new_qty = 1;

        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $new_qty, $cart_id);
        
        if ($update->execute()) {
            // Recalculate Totals
            $subtotal = calculateTotals($conn, $user_id);
            $shipping = ($subtotal > 500) ? 0 : 100;
            $total = $subtotal + $shipping;
            
            echo json_encode([
                'success' => true, 
                'new_quantity' => $new_qty,
                'subtotal' => number_format($subtotal, 2),
                'shipping' => $shipping,
                'total' => number_format($total, 2)
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Update failed']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Item not found']);
    }
} elseif ($action === 'remove_item') {
    $cart_id = intval($_POST['cart_id']);
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    
    if ($stmt->execute()) {
        $subtotal = calculateTotals($conn, $user_id);
        $shipping = ($subtotal > 500) ? 0 : 100;
        $total = $subtotal + $shipping;
        echo json_encode([
            'success' => true, 
            'subtotal' => number_format($subtotal, 2), 
            'shipping' => $shipping,
            'total' => number_format($total, 2)
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Delete failed']);
    }

} elseif ($action === 'clear_cart') {
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Clear failed']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function calculateTotals($conn, $user_id) {
    $sql = "SELECT SUM(p.price * c.quantity) as total 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    return $res['total'] ?? 0;
}
?>
