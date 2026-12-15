<?php
session_start();

date_default_timezone_set('Asia/Kuala_Lumpur');

// Database connection
$dbConnected = false;

try {
    $conn = new mysqli("localhost", "root", "", "worldkitefestival");

    if (!$conn->connect_error) {
        $dbConnected = true;
        $conn->set_charset("utf8mb4");
    }
} catch (mysqli_sql_exception $e) {
    $dbConnected = false;
}

// Get information button selection
$info = $_GET['info'] ?? '';

// Get success/error message
$message = $_SESSION['message'] ?? '';

unset($_SESSION['message']);

// Read session details
$sessionDetails = $_SESSION['permohonan'] ?? [];

// Read cookie details
$cookieDetails = [];

if (isset($_COOKIE['permohonan_details'])) {
    $decoded = json_decode($_COOKIE['permohonan_details'], true);

    if (is_array($decoded)) {
        $cookieDetails = $decoded;
    }
}

require __DIR__ . '/borang.view.php';

// Close database connection
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>