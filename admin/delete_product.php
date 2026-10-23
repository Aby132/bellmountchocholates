<?php
session_start();
require '../db_connection.php';

// Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../signin.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Optional: Delete image file from server first?
    // For now, just deleting the record.
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: products.php?msg=Product deleted successfully");
    } else {
        header("Location: products.php?err=Error deleting product");
    }
    $stmt->close(); // Close statement
} else {
    header("Location: products.php");
}
$conn->close(); // Close connection
?>
