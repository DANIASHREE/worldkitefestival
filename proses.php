<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$senaraiKategori = [
    'Peserta Pertandingan',
    'Pempamer / Peniaga',
    'Sukarelawan',
    'Pengunjung',
];

// 1. Ambil data dari borang
$data = [
    'nama'        => trim($_POST['nama']        ?? ''),
    'no_kp'       => trim($_POST['no_kp']       ?? ''),
    'emel'        => trim($_POST['emel']        ?? ''),
    'no_tel'      => trim($_POST['no_tel']      ?? ''),
    'kategori'    => trim($_POST['kategori']    ?? ''),
    'nama_layang' => trim($_POST['nama_layang'] ?? ''),
    'catatan'     => trim($_POST['catatan']     ?? ''),
];

// 2. Validasi (PHP sahaja, tiada JavaScript)
$errors = [];

if ($data['nama'] === '') {
    $errors['nama'] = 'Sila isi nama penuh anda.';
} elseif (mb_strlen($data['nama']) > 100) {
    $errors['nama'] = 'Nama penuh tidak boleh melebihi 100 aksara.';
}

if ($data['no_kp'] === '') {
    $errors['no_kp'] = 'Sila isi nombor kad pengenalan anda.';
} elseif (!ctype_digit($data['no_kp'])) {
    $errors['no_kp'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($data['no_kp']) !== 12) {
    $errors['no_kp'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($data['emel'] === '') {
    $errors['emel'] = 'Sila isi e-mel anda.';
} elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
    $errors['emel'] = 'E-mel anda tidak lengkap.';
}

if ($data['no_tel'] === '') {
    $errors['no_tel'] = 'Sila isi nombor telefon anda.';
} elseif (!ctype_digit($data['no_tel'])) {
    $errors['no_tel'] = 'Nombor telefon mestilah angka semata-mata.';
} elseif (strlen($data['no_tel']) < 10 || strlen($data['no_tel']) > 11) {
    $errors['no_tel'] = 'Nombor telefon mestilah 10 atau 11 digit.';
}

if ($data['kategori'] === '') {
    $errors['kategori'] = 'Sila pilih kategori penyertaan.';
} elseif (!in_array($data['kategori'], $senaraiKategori, true)) {
    $errors['kategori'] = 'Kategori penyertaan tidak sah.';
}

if ($data['nama_layang'] === '') {
    $errors['nama_layang'] = 'Sila isi nama layang-layang atau kumpulan anda.';
} elseif (mb_strlen($data['nama_layang']) > 100) {
    $errors['nama_layang'] = 'Nama layang-layang tidak boleh melebihi 100 aksara.';
}

if ($data['catatan'] === '') {
    $errors['catatan'] = 'Sila isi sebab menyertai atau catatan.';
} elseif (mb_strlen($data['catatan']) > 300) {
    $errors['catatan'] = 'Catatan tidak boleh melebihi 300 aksara.';
}

// 3. Kalau ada error, balik ke index.php bersama data lama + mesej error
if ($errors) {
    $_SESSION['flash_errors'] = $errors;
    $_SESSION['flash_old']    = $data;
    header('Location: index.php');
    exit;
}

// 4. Simpan dalam SESSION (hilang bila browser ditutup)
$_SESSION['permohonan'] = $data;

// 5. Simpan dalam COOKIES (tamat selepas 2 minit - tukar nilai ikut suka)
setcookie('permohonan', json_encode($data, JSON_UNESCAPED_UNICODE), [
    'expires'  => time() + 120,
    'path'     => '/',
    'samesite' => 'Lax',
]);

// 6. Simpan dalam MySQL: kali pertama INSERT, selepas itu UPDATE
try {
    $pdo = new PDO('mysql:host=localhost;dbname=dfp40443;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $ada = $pdo->query('SELECT COUNT(*) FROM permohonan WHERE id = 1')->fetchColumn();

    if ($ada == 0) {
        $sql = 'INSERT INTO permohonan (id, nama, no_kp, emel, no_tel, kategori, nama_layang, catatan)
                VALUES (1, :nama, :no_kp, :emel, :no_tel, :kategori, :nama_layang, :catatan)';
    } else {
        $sql = 'UPDATE permohonan
                SET nama = :nama, no_kp = :no_kp, emel = :emel, no_tel = :no_tel,
                    kategori = :kategori, nama_layang = :nama_layang, catatan = :catatan
                WHERE id = 1';
    }
    $pdo->prepare($sql)->execute($data);
} catch (PDOException $e) {
    die('Ralat pangkalan data: ' . $e->getMessage());
}

// 7. Balik ke index.php dan paparkan semula data yang diisi tadi
$_SESSION['flash_old'] = $data;
header('Location: index.php');
exit;