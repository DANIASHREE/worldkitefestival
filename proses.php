
<?php

session_start();
mysql_report(MYSQLI_REPORT_OFF);

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Get form data
$nama = trim($_POST['nama'] ?? '');
$umur = trim($_POST['umur'] ?? '');
$email = trim($_POST['email'] ?? '');
$jantina = trim($_POST['jantina'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

// Save old values
$old = [
    'nama' => $nama,
    'umur' => $umur,
    'email' => $email,
    'jantina' => $jantina,
    'alamat' => $alamat
];

// Validation
$errors = [];

if ($nama === '') {
    $errors[] = "Name is required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email.";
}

if (
    $umur === '' ||
    !filter_var($umur, FILTER_VALIDATE_INT) ||
    (int)$umur < 1 ||
    (int)$umur > 120
) {
    $errors[] = "Age must be between 1 and 120.";
}

if (!in_array($jantina, ['Male', 'Female'], true)) {
    $errors[] = "Please select a valid gender.";
}

if ($alamat === '') {
    $errors[] = "Address is required.";
}

if (strlen($nama) > 100) {
    $errors[] = "Name must not exceed 100 characters.";
}

if (strlen($email) > 150) {
    $errors[] = "Email must not exceed 150 characters.";
}

if (strlen($alamat) > 500) {
    $errors[] = "Address must not exceed 500 characters.";
}

// Return errors to form
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;

    header("Location: index.php");
    exit;
}

// Database connection
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "worldkitefestival"
);

if ($conn->connect_error) {

    $_SESSION['errors'] = [
        "Database connection failed."
    ];

    $_SESSION['old'] = $old;

    header("Location: index.php");
    exit;
}

$conn->set_charset("utf8mb4");

// Check whether email already exists
$check = $conn->prepare(
    "SELECT email FROM peserta WHERE email = ? LIMIT 1"
);

$check->bind_param("s", $email);
$check->execute();

$result = $check->get_result();

if ($result->num_rows > 0) {

    // Update existing record
    $stmt = $conn->prepare(
        "UPDATE peserta
         SET nama = ?, umur = ?, jantina = ?, alamat = ?
         WHERE email = ?"
    );

    $stmt->bind_param(
        "sisss",
        $nama,
        $umur,
        $jantina,
        $alamat,
        $email
    );

} else {

    // Insert new record
    $stmt = $conn->prepare(
        "INSERT INTO peserta
         (nama, umur, email, jantina, alamat)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sisss",
        $nama,
        $umur,
        $email,
        $jantina,
        $alamat
    );

}

$check->close();

// Execute query
if ($stmt && $stmt->execute()) {

    $_SESSION['message'] = "Registration successful!";

    $_SESSION['last_name'] = $nama;

    // Cookies: 1 hour
    setcookie("nama", $nama, time() + 3600, "/");
    setcookie("email", $email, time() + 3600, "/");

} else {

    $_SESSION['errors'] = [
        "Registration failed. Please try again."
    ];

    $_SESSION['old'] = $old;

}

if ($stmt) {
    $stmt->close();
}

$conn->close();

header("Location: index.php");
exit;

?>
