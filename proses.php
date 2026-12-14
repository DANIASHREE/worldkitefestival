
<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "worldkitefestival");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get form data
$nama = $_POST['nama'] ?? '';
$umur = $_POST['umur'] ?? '';
$email = $_POST['email'] ?? '';
$jantina = $_POST['jantina'] ?? '';
$alamat = $_POST['alamat'] ?? '';

// Insert data into database
$sql = "INSERT INTO peserta (nama, umur, email, jantina, alamat)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL error: " . $conn->error);
}

$stmt->bind_param("sisss", $nama, $umur, $email, $jantina, $alamat);

if ($stmt->execute()) {

    $_SESSION['message'] = "Registration successful!";

    // Save last registered name
    $_SESSION['last_name'] = $nama;

    // Create visitor cookie
    setcookie("visitor", $nama, time() + 86400, "/");

} else {

    $_SESSION['message'] = "Registration failed!";

}

$stmt->close();
$conn->close();

// Return to index.php
header("Location: index.php");
exit();
?>
