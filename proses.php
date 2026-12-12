
<?php
session_start();
require_once 'Mahasiswa.php';

// Memastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Mengambil data dari form
$nama = trim($_POST['nama'] ?? '');
$nim = trim($_POST['nim'] ?? '');
$tugas = $_POST['tugas'] ?? '';
$uts = $_POST['uts'] ?? '';
$uas = $_POST['uas'] ?? '';

// Validasi data
if ($nama === '' || $nim === '') {
    $_SESSION['pesan'] = "Nama dan NIM wajib diisi!";
} elseif (!is_numeric($tugas) || !is_numeric($uts) || !is_numeric($uas)) {
    $_SESSION['pesan'] = "Nilai harus berupa angka!";
} elseif (
    $tugas < 0 || $tugas > 100 ||
    $uts < 0 || $uts > 100 ||
    $uas < 0 || $uas > 100
) {
    $_SESSION['pesan'] = "Nilai harus antara 0 sampai 100!";
} else {
    // Membuat object mahasiswa
    $mahasiswa = new Mahasiswa($nama, $nim, $tugas, $uts, $uas);

    // Menyimpan hasil pengolahan
    $_SESSION['mahasiswa'][] = $mahasiswa->getData();

    $_SESSION['pesan'] = "Data mahasiswa berhasil ditambahkan!";
}

// Kembali ke halaman utama
header("Location: index.php");
exit;
