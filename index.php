<?php
session_start();

$sumber = $_GET['sumber'] ?? '';
$errors = $_SESSION['flash_errors'] ?? [];
$data   = $_SESSION['flash_old'] ?? [];
unset($_SESSION['flash_errors'], $_SESSION['flash_old']);

// Kalau tiada data flash (bukan lepas submit), baca ikut button yang diklik
if (!$data) {
    if ($sumber === 'session') {
        $data = $_SESSION['permohonan'] ?? [];
    } elseif ($sumber === 'cookies') {
        if (isset($_COOKIE['permohonan'])) {
            $data = json_decode($_COOKIE['permohonan'], true) ?: [];
        }
    } elseif ($sumber === 'mysql') {
        try {
            $pdo = new PDO('mysql:host=localhost;dbname=dfp40443;charset=utf8mb4', 'root', '');
            $stmt = $pdo->query('SELECT nama, no_kp, emel, no_tel, kategori, nama_layang, catatan FROM permohonan WHERE id = 1');
            $data = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            $data = [];
        }
    }
}

$senaraiKategori = [
    'Peserta Pertandingan',
    'Pempamer / Peniaga',
    'Sukarelawan',
    'Pengunjung',
];

// Fungsi bantuan untuk view
function v($k) {
    global $data;
    return htmlspecialchars($data[$k] ?? '', ENT_QUOTES, 'UTF-8');
}
function cls($k) {
    global $errors;
    return isset($errors[$k]) ? ' is-invalid' : '';
}
function err($k) {
    global $errors;
    return isset($errors[$k])
        ? '<div class="invalid-feedback">' . htmlspecialchars($errors[$k]) . '</div>'
        : '';
}

// Paparkan interface borang
require 'borang.view.php';