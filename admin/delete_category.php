<?php
session_start();
require '../db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../signin.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Deleting category triggers ON DELETE CASCADE in products table (FK constraint)
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: categories.php?msg=Category (and linked products) deleted successfully");
    } else {
        header("Location: categories.php?msg=Error deleting category");
    }
} else {
    header("Location: categories.php");
}
?>
