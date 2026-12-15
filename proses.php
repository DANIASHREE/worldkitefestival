<?php
session_start();

date_default_timezone_set('Asia/Kuala_Lumpur');

// Only allow POST submission
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Get form details
$nama = trim($_POST['nama'] ?? '');
$umur = filter_input(INPUT_POST, 'umur', FILTER_VALIDATE_INT);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$jantina = trim($_POST['jantina'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

// Validate form details
if (
    $nama === '' ||
    $umur === false ||
    $umur === null ||
    $umur < 1 ||
    $umur > 120 ||
    $email === false ||
    $email === null ||
    !in_array($jantina, ['Male', 'Female'], true) ||
    $alamat === ''
) {
    $_SESSION['message'] = "Please enter valid registration details.";
    header("Location: index.php");
    exit;
}

// Store details in an array
$details = [
    'nama' => $nama,
    'umur' => $umur,
    'email' => $email,
    'jantina' => $jantina,
    'alamat' => $alamat
];

try {

    // Connect to database
    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "worldkitefestival"
    );

    $conn->set_charset("utf8mb4");

    // Insert details into permohonan table
    $sql = "INSERT INTO permohonan
            (nama, umur, email, jantina, alamat)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sisss",
        $details['nama'],
        $details['umur'],
        $details['email'],
        $details['jantina'],
        $details['alamat']
    );

    // Execute query
    if ($stmt->execute()) {

        // Store all details in SESSION
        $_SESSION['permohonan'] = $details;

        // Store all details in COOKIE
        $cookieValue = json_encode($details);

        setcookie(
            "permohonan_details",
            $cookieValue,
            [
                'expires' => time() + (86400 * 7),
                'path' => '/worldkitefestival/',
                'secure' => !empty($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );

        $_SESSION['message'] = "Registration submitted successfully!";

    } else {

        $_SESSION['message'] = "Registration failed.";

    }

    $stmt->close();
    $conn->close();

} catch (Throwable $e) {

    error_log($e->getMessage());

    $_SESSION['message'] = "Error: Unable to save registration. Please check your database and table.";

}

// Return to index.php
header("Location: index.php");
exit;
?>