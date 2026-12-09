<?php

session_start();

mysqli_report(MYSQLI_REPORT_OFF);

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Database connection
$conn = @new mysqli("localhost", "root", "", "kite_festival");

if ($conn->connect_error) {
    die("Database connection failed. Please check MySQL.");
}

// Get form information
$nama = trim($_POST['nama'] ?? '');
$umur = (int)($_POST['umur'] ?? 0);
$email = trim($_POST['email'] ?? '');
$jantina = $_POST['jantina'] ?? '';
$alamat = trim($_POST['alamat'] ?? '');

// Validate information
if (
    $nama === '' ||
    $umur < 1 ||
    $umur > 120 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($jantina, ['Male', 'Female'], true) ||
    $alamat === ''
) {

    $_SESSION['message'] = "Please enter valid registration information.";
    $_SESSION['registered'] = false;

    header("Location: index.php");
    exit();

}

// Prepare SQL statement
$stmt = $conn->prepare(
    "INSERT INTO peserta
    (nama, umur, email, jantina, alamat)
    VALUES (?, ?, ?, ?, ?)"
);

if (!$stmt) {

    die("Database error: " . $conn->error);

}

// Bind parameters
$stmt->bind_param(
    "sisss",
    $nama,
    $umur,
    $email,
    $jantina,
    $alamat
);

// Execute registration
if ($stmt->execute()) {

    // Save SESSION
    $_SESSION['last_name'] = $nama;

    $_SESSION['message'] =
        "You have been successfully registered!";

    $_SESSION['registered'] = true;

    // Save COOKIE for one hour
    setcookie(
        "visitor",
        $nama,
        time() + 3600,
        "/"
    );

    // Redirect to index page
    $stmt->close();
    $conn->close();

    header("Location: index.php");
    exit();

} else {

    $_SESSION['message'] =
        "Registration failed. Please try again.";

    $_SESSION['registered'] = false;

    $stmt->close();
    $conn->close();

    header("Location: index.php");
    exit();

}

?>