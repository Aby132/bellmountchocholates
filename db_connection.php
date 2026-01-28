<?php
$servername = "localhost";
require_once 'env_loader.php';
$username = "root";
$password = "";
$dbname = "bellmount_db"; // Replace with your actual database name if different

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    $conn->select_db($dbname);
} else {
    echo "Error creating database: " . $conn->error;
}

// Create Users Table if not exists (Legacy)
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$conn->query($sql_users);

// MIGRATION: Ensure 'role' column exists for existing tables
$column_check = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if ($column_check->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN role ENUM('user', 'admin') DEFAULT 'user' AFTER password_hash");
}

// MIGRATION: Ensure 'is_active' column exists
$active_check = $conn->query("SHOW COLUMNS FROM users LIKE 'is_active'");
if ($active_check->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN is_active TINYINT(1) DEFAULT 1 AFTER role");
}

// Create Products Table
$sql_products = "CREATE TABLE IF NOT EXISTS products (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    category VARCHAR(50),
    category_id INT(6) UNSIGNED,
    weight VARCHAR(50) DEFAULT '80g',
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
)";
// Note: Created before products to avoid FK error if fresh install, but if table exists, we alter.

// Check if weight column exists (Migration)
$weight_check = $conn->query("SHOW COLUMNS FROM products LIKE 'weight'");
if ($weight_check->num_rows == 0) {
    $conn->query("ALTER TABLE products ADD COLUMN weight VARCHAR(50) DEFAULT '80g' AFTER category_id");
}

// 1. Create Categories Table
$sql_categories = "CREATE TABLE IF NOT EXISTS categories (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
)";
$conn->query($sql_categories);

// 2. Seed Categories & Migrate
$cats = [
    ['Dark Chocolate', 'dark'],
    ['Milk Chocolate', 'milk'],
    ['White Chocolate', 'white'],
    ['Spicy Chocolate', 'spicy']
];

foreach ($cats as $cat) {
    // Check if exists
    $check = $conn->query("SELECT id FROM categories WHERE slug = '".$cat[1]."'");
    if ($check->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        $stmt->bind_param("ss", $cat[0], $cat[1]);
        $stmt->execute();
        $stmt->close();
    }
}

// 3. Update Products Table Structure
$conn->query($sql_products); // Creates if not exists

// Check if category_id exists
$col_check = $conn->query("SHOW COLUMNS FROM products LIKE 'category_id'");
if ($col_check->num_rows == 0) {
    // Add Column
    $conn->query("ALTER TABLE products ADD COLUMN category_id INT(6) UNSIGNED");
    // Add FK
    $conn->query("ALTER TABLE products ADD CONSTRAINT fk_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE");
    
    // Migrate Data (Map string 'category' to 'category_id')
    $conn->query("UPDATE products p JOIN categories c ON p.category = c.slug SET p.category_id = c.id");
}

// Seed Products if Empty
$result = $conn->query("SELECT COUNT(*) as count FROM products");
$row = $result->fetch_assoc();
if ($row['count'] == 0) {
    // Get Category IDs
    $dark_id = $conn->query("SELECT id FROM categories WHERE slug='dark'")->fetch_assoc()['id'];
    $milk_id = $conn->query("SELECT id FROM categories WHERE slug='milk'")->fetch_assoc()['id'];
    $white_id = $conn->query("SELECT id FROM categories WHERE slug='white'")->fetch_assoc()['id'];
    $spicy_id = $conn->query("SELECT id FROM categories WHERE slug='spicy'")->fetch_assoc()['id'];

    $stmt = $conn->prepare("INSERT INTO products (name, price, image_url, description, category, category_id) VALUES (?, ?, ?, ?, ?, ?)");
    $products = [
        ['Dark Chocolate', 15.00, 'assets/dark.jpeg', '85% Cocoa. Deep, earthy notes with a smooth finish.', 'dark', $dark_id],
        ['Milk Chocolate', 12.00, 'assets/milk.jpeg', 'Velvety smooth, rich creaminess that melts away.', 'milk', $milk_id],
        ['White Chocolate', 12.00, 'assets/white.jpeg', 'Delicate vanilla notes with pure cocoa butter.', 'white', $white_id],
        ['Spicy Chocolate', 14.00, 'assets/chilli.jpeg', 'Premium dark chocolate with a warming chili kick.', 'spicy', $spicy_id]
    ];
    foreach ($products as $product) {
        $stmt->bind_param("sdsssi", $product[0], $product[1], $product[2], $product[3], $product[4], $product[5]);
        $stmt->execute();
    }
    $stmt->close();
}

// Create User Addresses Table
$sql_addresses = "CREATE TABLE IF NOT EXISTS user_addresses (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6) UNSIGNED NOT NULL,
    recipient_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address_line1 VARCHAR(255) NOT NULL,
    address_line2 VARCHAR(255),
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    zip_code VARCHAR(10) NOT NULL,
    type VARCHAR(20) DEFAULT 'Home',
    is_default TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
$conn->query($sql_addresses);

// Seed Admin User
$admin_email = 'admin@bellmount.com';
$check_admin = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check_admin->bind_param("s", $admin_email);
$check_admin->execute();
$check_admin->store_result();

if ($check_admin->num_rows == 0) {
    $admin_pass = password_hash('Bellmountadmin@3211', PASSWORD_BCRYPT);
    $admin_name = 'Bellmount Admin';
    $role = 'admin';
    
    $insert_admin = $conn->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)");
    $insert_admin->bind_param("ssss", $admin_name, $admin_email, $admin_pass, $role);
    $insert_admin->execute();
    $insert_admin->close();
}
$check_admin->close();
?>
