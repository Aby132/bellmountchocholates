<?php
session_start();
ob_start();
require 'db_connection.php';
ob_clean();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action === 'add' || $action === 'edit') {
    $recipient = trim($_POST['recipient_name']);
    $phone = trim($_POST['phone']);
    $line1 = trim($_POST['address_line1']);
    $line2 = trim($_POST['address_line2']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $zip = trim($_POST['zip_code']);
    $type = trim($_POST['type']);
    $is_default = isset($_POST['is_default']) ? 1 : 0;

    // Validation
    if (empty($recipient) || empty($phone) || empty($line1) || empty($city) || empty($state) || empty($zip)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        exit;
    }
    // Phone validation (simple check for digits)
    if (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        echo json_encode(['status' => 'error', 'message' => 'Please enter a valid phone number.']);
        exit;
    }
}

try {
    if ($action === 'add') {
        // If set as default, unset previous default
        if ($is_default) {
            $conn->query("UPDATE user_addresses SET is_default = 0 WHERE user_id = $user_id");
        } else {
            // If first address, force default
            $check = $conn->query("SELECT id FROM user_addresses WHERE user_id = $user_id");
            if ($check->num_rows == 0) $is_default = 1;
        }

        $stmt = $conn->prepare("INSERT INTO user_addresses (user_id, recipient_name, phone, address_line1, address_line2, city, state, zip_code, type, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssssssi", $user_id, $recipient, $phone, $line1, $line2, $city, $state, $zip, $type, $is_default);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Address added successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
        }
        $stmt->close();

    } elseif ($action === 'edit') {
        $addr_id = intval($_POST['address_id']);
        
        // Check ownership
        $check = $conn->query("SELECT id FROM user_addresses WHERE id = $addr_id AND user_id = $user_id");
        if ($check->num_rows == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Address not found.']);
            exit;
        }

        if ($is_default) {
            $conn->query("UPDATE user_addresses SET is_default = 0 WHERE user_id = $user_id");
        }

        $stmt = $conn->prepare("UPDATE user_addresses SET recipient_name=?, phone=?, address_line1=?, address_line2=?, city=?, state=?, zip_code=?, type=?, is_default=? WHERE id=? AND user_id=?");
        $stmt->bind_param("sssssssiiii", $recipient, $phone, $line1, $line2, $city, $state, $zip, $type, $is_default, $addr_id, $user_id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Address updated successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Update failed.']);
        }
        $stmt->close();

    } elseif ($action === 'delete') {
        $addr_id = intval($_POST['address_id']);
        
        $stmt = $conn->prepare("DELETE FROM user_addresses WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $addr_id, $user_id);
        
        if ($stmt->execute()) {
            // If deleted was default, make another one default
            $check = $conn->query("SELECT id FROM user_addresses WHERE user_id = $user_id AND is_default = 1");
            if ($check->num_rows == 0) {
                 $conn->query("UPDATE user_addresses SET is_default = 1 WHERE user_id = $user_id LIMIT 1");
            }
            echo json_encode(['status' => 'success', 'message' => 'Address deleted.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete.']);
        }
        $stmt->close();

    } elseif ($action === 'list_json') {
        $stmt = $conn->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $addresses = [];
        while($row = $res->fetch_assoc()) {
            $addresses[] = $row;
        }
        echo json_encode(['status' => 'success', 'addresses' => $addresses]);
        $stmt->close();
        exit;

    } elseif ($action === 'set_default') {
        $addr_id = intval($_POST['address_id']);
        
        $conn->query("UPDATE user_addresses SET is_default = 0 WHERE user_id = $user_id");
        $stmt = $conn->prepare("UPDATE user_addresses SET is_default = 1 WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $addr_id, $user_id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Default address set.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update.']);
        }
        $stmt->close();

    } elseif ($action === 'get_address') {
        $addr_id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM user_addresses WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $addr_id, $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            echo json_encode(['status' => 'success', 'data' => $row]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Not found']);
        }
        $stmt->close();
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
