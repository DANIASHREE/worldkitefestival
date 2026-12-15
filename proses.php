
<?php

session_start();

// Check POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "worldkitefestival");

if ($conn->connect_error) {
    $_SESSION['message'] = "Database connection failed!";
    header("Location: index.php");
    exit();
}

// Get form data
$nama = trim($_POST['nama'] ?? '');
$umur = trim($_POST['umur'] ?? '');
$email = trim($_POST['email'] ?? '');
$jantina = trim($_POST['jantina'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

// Store old input
$_SESSION['old'] = [
    'nama' => $nama,
    'umur' => $umur,
    'email' => $email,
    'jantina' => $jantina,
    'alamat' => $alamat
];

// PHP VALIDATION
$errors = [];

// Validate name
if ($nama == '') {
    $errors['nama'] = "Name is required.";
}

// Validate age
if ($umur == '') {
    $errors['umur'] = "Age is required.";
} elseif (!filter_var($umur, FILTER_VALIDATE_INT) ||
          $umur < 1 || $umur > 120) {
    $errors['umur'] = "Please enter a valid age between 1 and 120.";
}

// Validate email
if ($email == '') {
    $errors['email'] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Please enter a valid email address.";
}

// Validate gender
if (!in_array($jantina, ['Male', 'Female'], true)) {
    $errors['jantina'] = "Please select your gender.";
}

// Validate address
if ($alamat == '') {
    $errors['alamat'] = "Address is required.";
}

// If validation fails
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    $conn->close();

    header("Location: index.php");
    exit();
}


// MYSQL UPDATE OR INSERT
// Check whether email already exists

$check = $conn->prepare(
    "SELECT email FROM peserta WHERE email = ? LIMIT 1"
);

$check->bind_param("s", $email);
$check->execute();

$result = $check->get_result();

if ($result->num_rows > 0) {

    // Update existing participant
    $sql = "UPDATE peserta
            SET nama = ?,
                umur = ?,
                jantina = ?,
                alamat = ?
            WHERE email = ?";

    $stmt = $conn->prepare($sql);

    $age = (int)$umur;

    $stmt->bind_param(
        "sisss",
        $nama,
        $age,
        $jantina,
        $alamat,
        $email
    );

} else {

    // Insert new participant
    $sql = "INSERT INTO peserta
            (nama, umur, email, jantina, alamat)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $age = (int)$umur;

    $stmt->bind_param(
        "sisss",
        $nama,
        $age,
        $email,
        $jantina,
        $alamat
    );

}


// Execute SQL
if ($stmt && $stmt->execute()) {

    // Save all registration information in SESSION
    $_SESSION['registration'] = [
        'nama' => $nama,
        'umur' => $umur,
        'email' => $email,
        'jantina' => $jantina,
        'alamat' => $alamat
    ];

    // Save name and email in COOKIE for 1 hour
    $cookieData = json_encode([
        'nama' => $nama,
        'email' => $email
    ]);

    setcookie(
        "visitor",
        $cookieData,
        [
            'expires' => time() + 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );

    $_SESSION['message'] = "Registration successful!";

    unset($_SESSION['old']);
    unset($_SESSION['errors']);

} else {

    $_SESSION['message'] = "Registration failed! Please try again.";

    $_SESSION['errors'] = [];
}

// Close database
if ($stmt) {
    $stmt->close();
}

$check->close();
$conn->close();

// Redirect to index
header("Location: index.php");
exit();

?>

