<?php
//=======================================================
// db_config.php
// Secure PDO Database Connection
//=======================================================

// Database Configuration
$host = "localhost";
$dbname = "medic_vault_db";
$username = "root";
$password = "";     // Default XAMPP password is empty

try {

    // Create PDO Connection
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Enable Exceptions
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Fetch results as associative arrays
    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

    // Disable emulated prepared statements
    $pdo->setAttribute(
        PDO::ATTR_EMULATE_PREPARES,
        false
    );

}
catch(PDOException $e){

    die("Database Connection Failed: " . $e->getMessage());

}
?>