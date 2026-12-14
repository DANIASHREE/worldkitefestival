
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "worldkitefestival");

$dbConnected = !$conn->connect_error;

$info = $_GET['info'] ?? '';

$message = $_SESSION['message'] ?? '';

unset($_SESSION['message']);

require 'borang.view.php';

$conn->close();
?>
