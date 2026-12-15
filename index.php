
<?php
session_start();

mysqli_report(MYSQLI_REPORT_OFF);

// Database connection
$conn = new mysqli("localhost", "root", "", "worldkitefestival");
$dbConnected = !$conn->connect_error;

if ($dbConnected) {
    $conn->set_charset("utf8mb4");
}

// Get session information
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$message = $_SESSION['message'] ?? '';

// Get cookie information
$cookieName = $_COOKIE['nama'] ?? '';
$cookieEmail = $_COOKIE['email'] ?? '';

// Get selected information
$info = $_GET['info'] ?? '';

// Retrieve existing MySQL record using email
$dbData = [];

if ($dbConnected && $cookieEmail !== '') {
    $stmt = $conn->prepare(
        "SELECT nama, umur, email, jantina, alamat
         FROM permohonan
         WHERE email = ?
         LIMIT 1"
    );

    if ($stmt) {
        $stmt->bind_param("s", $cookieEmail);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $dbData = $result->fetch_assoc();
        }

        $stmt->close();
    }
}

// Priority: old input > MySQL data > empty
$formData = array_merge($dbData, $old);

// Clear temporary session data
unset(
    $_SESSION['errors'],
    $_SESSION['old'],
    $_SESSION['message']
);

// Load form
require __DIR__ . '/borang.view.php';

if ($dbConnected) {
    $conn->close();
}
?>
