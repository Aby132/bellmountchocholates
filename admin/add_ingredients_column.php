<?php
require '../db_connection.php';

// Check if column exists
$check = $conn->query("SHOW COLUMNS FROM products LIKE 'ingredients'");
if($check->num_rows == 0) {
    if ($conn->query("ALTER TABLE products ADD COLUMN ingredients TEXT DEFAULT NULL AFTER description")) {
        echo "Successfully added 'ingredients' column to products table.";
    } else {
        echo "Error adding column: " . $conn->error;
    }
} else {
    echo "'ingredients' column already exists.";
}
?>
