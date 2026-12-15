<?php
// Database configuration (loaded from env.php if present, otherwise defaults to local XAMPP)
$envFile = __DIR__ . '/env.php';
$env = file_exists($envFile) ? require $envFile : [];

$db_host = $env['DB_HOST'] ?? 'localhost';
$db_user = $env['DB_USER'] ?? 'root';
$db_pass = $env['DB_PASS'] ?? '';
$db_name = $env['DB_NAME'] ?? 'blood_donation';

// Create connection with error handling
try {
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

    // Check connection
    if (!$conn) {
        throw new Exception("Connection failed: " . mysqli_connect_error());
    }

    // Set charset to utf8mb4 for proper encoding
    mysqli_set_charset($conn, "utf8mb4");

} catch (Exception $e) {
    // Log the error (in a production environment, log to a file)
    error_log($e->getMessage());

    // Display user-friendly error message
    die("We're experiencing technical difficulties. Please try again later. If the problem persists, contact the administrator.");
}
?>
