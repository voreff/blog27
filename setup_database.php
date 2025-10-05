<?php
/**
 * Database Setup Script
 * Run this to create the database and tables if they don't exist
 */

try {
    // Try to connect without specifying database first
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS stacknro_blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // Select the database
    $pdo->exec("USE stacknro_blog");

    // Read and execute the schema file
    $schema = file_get_contents(__DIR__ . '/database/all.sql');
    $statements = array_filter(array_map('trim', explode(';', $schema)));

    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            $pdo->exec($statement);
        }
    }

    echo "Database and tables created successfully!";

    // Create default admin user if it doesn't exist
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['admin@blog.com']);
    if (!$stmt->fetch()) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, is_admin, is_verified) VALUES (?, ?, ?, 1, 1)");
        $stmt->execute(['admin', 'admin@blog.com', $hashedPassword]);
        echo "<br>Default admin user created: admin@blog.com / admin123";
    }

} catch (PDOException $e) {
    echo "Database setup failed: " . $e->getMessage();
}
?>
